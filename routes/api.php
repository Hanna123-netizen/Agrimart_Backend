<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\CategoryController;
use App\Http\Controllers\API\CustomerController;
use App\Http\Controllers\API\AddressController;
use App\Http\Controllers\API\OrderController;
use App\Http\Controllers\API\CheckoutController;


// Authenticated user info
Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

// Authenticated API resources
Route::middleware(['auth:sanctum'])->group(function () {
    Route::apiResource('posts', 'App\Http\Controllers\PostController');
    Route::apiResource('comments', 'App\Http\Controllers\CommentController');
    Route::apiResource('categories', 'App\Http\Controllers\CategoryController');
});

// Customer routes
Route::apiResource('customers', CustomerController::class);

// Product routes
Route::apiResource('products', ProductController::class);

// Category routes
Route::apiResource('categories', CategoryController::class);

// Address routes
Route::apiResource('address', AddressController::class);

// Order routes
Route::apiResource('orders', OrderController::class);

// Checkout route
Route::post('/checkout', [CheckoutController::class, 'placeOrder']);
