<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\OrderController;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Products
Route::get('/products/search', [ProductController::class, 'search']);
Route::get('/products/{id}', [ProductController::class, 'show']);

// Protected routes (JWT required)
Route::middleware(['jwt.auth'])->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);



    // Cart
    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart/add', [CartController::class, 'add']);
    Route::put('/cart/update/{itemId}', [CartController::class, 'update']);
    Route::delete('/cart/remove/{itemId}', [CartController::class, 'remove']);

    // Stores
    Route::get('/stores/nearby', [StoreController::class, 'nearby']);
    Route::get('/stores/{placeId}', [StoreController::class, 'show']);

    // Orders
    Route::get('/orders', [OrderController::class, 'index']);           // Get all orders
    Route::get('/orders/{id}', [OrderController::class, 'show']);       // Get single order 
    Route::post('/orders/checkout', [OrderController::class, 'checkout']); // Create order
    Route::put('/orders/{id}/cancel', [OrderController::class, 'cancel']);

});

Route::get('/test-google', function () {
    $response = Http::get(
        'https://maps.googleapis.com/maps/api/place/nearbysearch/json',
        [
            'location' => '3.1390,101.6869',
            'radius' => 1500,
            'type' => 'store',
            'key' => config('services.google.maps_key'),
        ]
    );

    return $response->json();
});