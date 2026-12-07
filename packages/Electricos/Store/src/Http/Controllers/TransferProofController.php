<?php

namespace Electricos\Store\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;
use Webkul\Checkout\Facades\Cart;

class TransferProofController extends Controller
{
    public const SESSION_KEY = 'electricos.transfer_proof';

    /** Estado del comprobante del carrito actual. */
    public function show(): JsonResponse
    {
        $proof = self::current();

        return response()->json([
            'saved' => (bool) $proof,
            'url' => $proof ? route('shop.checkout.transfer_proof.image') : null,
        ]);
    }

    /** Guarda la imagen del comprobante (solo tras marcar la confirmación). */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'confirm' => ['accepted'],
        ], [
            'proof.required' => 'Adjunta la imagen de tu transferencia.',
            'proof.mimes' => 'El comprobante debe ser una imagen JPG, PNG o WEBP.',
            'proof.max' => 'La imagen no puede pesar más de 5 MB.',
            'confirm.accepted' => 'Confirma que la imagen es la correcta.',
        ]);

        $cart = Cart::getCart();

        abort_if(! $cart, 422, 'No hay un carrito activo.');

        $old = self::current();

        $path = $data['proof']->store('transfer-proofs', 'public');

        if ($old) {
            Storage::disk('public')->delete($old['path']);
        }

        session([self::SESSION_KEY => ['cart_id' => $cart->id, 'path' => $path]]);

        return response()->json(['saved' => true, 'url' => route('shop.checkout.transfer_proof.image').'?v='.time()]);
    }

    /** Imagen del comprobante del carrito actual (vista previa para el cliente). */
    public function image()
    {
        $proof = self::current();

        abort_if(! $proof || ! Storage::disk('public')->exists($proof['path']), 404);

        return Storage::disk('public')->response($proof['path']);
    }

    /** Comprobante de un pedido, solo para el admin con sesión iniciada. */
    public function adminShow(string $file)
    {
        $path = 'transfer-proofs/'.basename($file);

        abort_if(! Storage::disk('public')->exists($path), 404);

        return Storage::disk('public')->response($path);
    }

    /** Comprobante guardado para el carrito actual, o null. */
    public static function current(): ?array
    {
        $proof = session(self::SESSION_KEY);
        $cart = Cart::getCart();

        if (! $proof || ! $cart || (int) $proof['cart_id'] !== (int) $cart->id) {
            return null;
        }

        return $proof;
    }
}
