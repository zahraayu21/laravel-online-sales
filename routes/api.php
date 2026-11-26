<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\CheckoutController;
use App\Http\Controllers\Api\V1\CustomerOrderController;
use App\Http\Controllers\Api\V1\Admin\OrderController as AdminOrderController;
use Illuminate\Support\Facades\Route;

// Public API
Route::prefix('v1')->group(function () {

    // Authentication
    Route::post('/login', [AuthController::class, 'login']);

    // Product
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{product}', [ProductController::class, 'show']);
    Route::get('/categories', [ProductController::class, 'categories']);
    Route::get('/shipping-services', [ProductController::class, 'shippingServices']);

    // Authenticated API
    Route::middleware('auth:sanctum')->group(function () {

        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);

        // Customer API
        Route::middleware('ability:customer')->group(function () {
            Route::post('/checkout', [CheckoutController::class, 'store']);
            Route::get('/orders', [CustomerOrderController::class, 'index']);
            Route::get('/orders/{order}', [CustomerOrderController::class, 'show']);
        });

        // Admin API
        Route::prefix('admin')
            ->middleware('ability:admin')
            ->group(function () {
                Route::get('/orders', [AdminOrderController::class, 'index']);
                Route::get('/orders/{order}', [AdminOrderController::class, 'show']);
                Route::post('/orders/{order}/confirm', [AdminOrderController::class, 'confirm']);
                Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus']);
                Route::post('/orders/{order}/cancel', [AdminOrderController::class, 'cancel']);
            });
    });
});