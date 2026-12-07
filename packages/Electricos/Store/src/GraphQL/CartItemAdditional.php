<?php

namespace Electricos\Store\GraphQL;

use Illuminate\Support\Facades\Log;
use Throwable;

class CartItemAdditional
{
    /**
     * Datos adicionales del renglón del carrito. Tolera valores nulos, texto JSON
     * o estructuras raras para que un renglón no tumbe toda la consulta del carrito.
     */
    public function additional(object $model): array
    {
        try {
            $additional = $model->additional;

            if (is_string($additional)) {
                $additional = json_decode($additional, true);
            }

            if (! is_array($additional)) {
                $additional = [];
            }

            $additional['attributes'] = collect($additional['attributes'] ?? [])
                ->values()
                ->all();

            return $additional;
        } catch (Throwable $e) {
            Log::warning('CartItemAdditional: '.$e->getMessage());

            return ['attributes' => []];
        }
    }
}
