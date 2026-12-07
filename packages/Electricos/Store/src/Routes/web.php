<?php

use Electricos\Store\Http\Controllers\TransferProofController;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->group(function (): void {
    Route::get('checkout/transfer-proof', [TransferProofController::class, 'show'])->name('shop.checkout.transfer_proof.show');
    Route::post('checkout/transfer-proof', [TransferProofController::class, 'store'])
        ->middleware('throttle:20,1')
        ->name('shop.checkout.transfer_proof.store');
});
