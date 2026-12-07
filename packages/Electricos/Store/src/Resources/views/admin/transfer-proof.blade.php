@php
    $proofPath = $order->payment?->additional['transfer_proof'] ?? null;
@endphp

@if ($proofPath)
    <p class="pt-4 font-semibold text-gray-800 dark:text-white">
        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($proofPath) }}" target="_blank" rel="noopener" class="text-blue-600 underline">
            Ver comprobante de transferencia
        </a>
    </p>

    <p class="text-gray-600 dark:text-gray-300">
        Imagen adjuntada por el cliente (verifica el pago antes de procesar)
    </p>
@endif
