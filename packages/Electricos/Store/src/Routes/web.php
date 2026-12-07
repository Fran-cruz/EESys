<?php

use Electricos\Store\Http\Controllers\TransferProofController;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->group(function (): void {
    Route::get('checkout/transfer-proof', [TransferProofController::class, 'show'])->name('shop.checkout.transfer_proof.show');
    Route::get('checkout/transfer-proof/image', [TransferProofController::class, 'image'])->name('shop.checkout.transfer_proof.image');
    Route::post('checkout/transfer-proof', [TransferProofController::class, 'store'])
        ->middleware('throttle:20,1')
        ->name('shop.checkout.transfer_proof.store');

    // Solo el admin con sesión puede ver los comprobantes de los pedidos.
    Route::middleware('admin')
        ->prefix(config('app.admin_url'))
        ->get('transfer-proof/{file}', [TransferProofController::class, 'adminShow'])
        ->name('electricos.admin.transfer_proof');
});
