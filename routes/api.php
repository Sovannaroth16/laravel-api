<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\MenuItemController;
use App\Http\Controllers\Api\PubTableController;
use App\Http\Controllers\Api\BannerController;
use App\Http\Controllers\Api\LedMessageController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\ReservationController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\CartController;

// Public Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Public display data
Route::prefix('public')->group(function () {
    Route::get('/menu-items', [MenuItemController::class, 'publicIndex']);
    Route::get('/banners', [BannerController::class, 'active']);
    Route::get('/led-messages', [LedMessageController::class, 'active']);
    Route::get('/events', [EventController::class, 'active']);
});

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Cart Routes
    Route::get('/cart', [CartController::class, 'myCart']);
    Route::post('/cart/add', [CartController::class, 'add']);
    Route::patch('/cart/items/{id}', [CartController::class, 'updateItem']);
    Route::delete('/cart/items/{id}', [CartController::class, 'removeItem']);
    Route::delete('/cart/clear', [CartController::class, 'clear']);
    Route::post('/cart/checkout', [CartController::class, 'checkout']);

    // View-only routes
    Route::apiResources([
        'categories'   => CategoryController::class,
        'menu-items'   => MenuItemController::class,
        'pub-tables'   => PubTableController::class,
        'banners'      => BannerController::class,
        'led-messages' => LedMessageController::class,
        'events'       => EventController::class,
        'reservations' => ReservationController::class,
        'orders'       => OrderController::class,
        'payments'     => PaymentController::class,
    ], ['only' => ['index', 'show']]);

    // Admin / Staff Only
    Route::middleware('role:admin,staff')->group(function () {
        Route::apiResources([
            'categories'   => CategoryController::class,
            'menu-items'   => MenuItemController::class,
            'pub-tables'   => PubTableController::class,
            'banners'      => BannerController::class,
            'led-messages' => LedMessageController::class,
            'events'       => EventController::class,
            'reservations' => ReservationController::class,
            'orders'       => OrderController::class,
            'payments'     => PaymentController::class,
        ], ['except' => ['index', 'show']]);

        Route::patch('/reservations/{id}/status', [ReservationController::class, 'updateStatus']);
        Route::patch('/orders/{id}/status', [OrderController::class, 'updateStatus']);
    });
});