<?php

namespace Electricos\Store\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Webkul\Product\Repositories\ProductImageRepository;
use Webkul\Product\Repositories\ProductRepository;

/**
 * Agrega una imagen a un producto existente sin tocar las que ya tiene.
 * Lo usa el bot de Telegram (n8n), autenticado con BOT_API_TOKEN.
 */
class BotProductImageController extends Controller
{
    private const MAX_BYTES = 5 * 1024 * 1024;

    public function __construct(
        protected ProductRepository $productRepository,
        protected ProductImageRepository $productImageRepository,
    ) {}

    public function store(Request $request, int $id): JsonResponse
    {
        $expected = (string) config('services.bot.token');
        $given = (string) $request->bearerToken();

        if ($expected === '') {
            return response()->json(['message' => 'Endpoint no configurado.'], 503);
        }

        if (! hash_equals($expected, $given)) {
            return response()->json(['message' => 'No autorizado.'], 401);
        }

        $request->validate([
            'image_url' => ['required_without:image', 'nullable', 'url:https', 'max:1000'],
            'image' => ['required_without:image_url', 'nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $product = $this->productRepository->find($id);

        if (! $product) {
            return response()->json(['message' => 'Producto no encontrado.'], 404);
        }

        try {
            $binary = $request->hasFile('image')
                ? file_get_contents($request->file('image')->getRealPath())
                : $this->download((string) $request->input('image_url'));

            $webp = (string) (new ImageManager)->make($binary)->encode('webp');
        } catch (\Throwable $e) {
            return response()->json(['message' => 'No se pudo procesar la imagen: '.$e->getMessage()], 422);
        }

        $path = $this->productImageRepository->getProductDirectory($product).'/'.Str::random(40).'.webp';

        Storage::put($path, $webp);

        $position = (int) $this->productImageRepository->where('product_id', $product->id)->max('position');

        $image = $this->productImageRepository->create([
            'type' => 'images',
            'path' => $path,
            'product_id' => $product->id,
            'position' => $position + 1,
        ]);

        if (class_exists(\Spatie\ResponseCache\Facades\ResponseCache::class)) {
            \Spatie\ResponseCache\Facades\ResponseCache::clear();
        }

        return response()->json([
            'added' => true,
            'product_id' => $product->id,
            'image_id' => $image->id,
            'images_total' => $this->productImageRepository->where('product_id', $product->id)->count(),
        ]);
    }

    /** Descarga una imagen https pública, rechazando destinos internos. */
    private function download(string $url): string
    {
        $host = parse_url($url, PHP_URL_HOST);

        abort_if(! $host, 422, 'URL inválida.');

        $ips = gethostbynamel($host) ?: [];

        abort_if(! $ips, 422, 'No se pudo resolver el dominio de la imagen.');

        foreach ($ips as $ip) {
            abort_if(
                ! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE),
                422,
                'La URL apunta a una dirección no permitida.'
            );
        }

        $response = Http::timeout(15)->withoutRedirecting()->withHeaders(['User-Agent' => 'Mozilla/5.0'])->get($url);

        abort_if(! $response->successful(), 422, 'No se pudo descargar la imagen (HTTP '.$response->status().').');
        abort_if(! str_starts_with((string) $response->header('Content-Type'), 'image/'), 422, 'La URL no es una imagen.');

        $body = $response->body();

        abort_if(strlen($body) > self::MAX_BYTES, 422, 'La imagen pesa más de 5 MB.');

        return $body;
    }
}
