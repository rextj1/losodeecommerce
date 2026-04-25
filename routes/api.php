<?php

use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PublicProductController;
use App\Http\Controllers\Api\VendorAuthController;
use App\Http\Controllers\Api\VendorProductController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Read-Only Resources (Guest OK)
|--------------------------------------------------------------------------
*/
Route::post('register', [LoginController::class, 'register']);
Route::post('login', [LoginController::class, 'login']);
Route::get('products', [PublicProductController::class, 'index']);
Route::get('products/{product}', [PublicProductController::class, 'show']);

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [LoginController::class, 'logout']);
});

Route::middleware('auth:sanctum')->prefix('vendor')->group(function (): void {
    Route::apiResource('products', VendorProductController::class);
    Route::post('orders', [OrderController::class, 'store']);
});
