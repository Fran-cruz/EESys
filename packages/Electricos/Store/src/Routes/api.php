<?php

use Electricos\Store\Http\Controllers\MobileAuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('api/mobile/v1')->middleware('api')->group(function (): void {
    Route::post('register', [MobileAuthController::class, 'register']);
    Route::post('login', [MobileAuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::get('me', [MobileAuthController::class, 'me']);
        Route::post('logout', [MobileAuthController::class, 'logout']);
    });
});
