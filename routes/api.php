<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Tenant\AuthController;
use App\Http\Controllers\Tenant\ProductController;
use App\Http\Controllers\Tenant\CategoryController;
use App\Http\Controllers\Tenant\CartController;
use App\Http\Controllers\Tenant\OrderController;
use App\Http\Controllers\Tenant\CustomerController;
use App\Http\Controllers\Tenant\DashboardController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Authentication routes
Route::prefix('auth')->name('auth.')->group(function () {
    Route::post('register', [AuthController::class, 'register'])->name('register');
    Route::post('login', [AuthController::class, 'login'])->name('login');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('user', [AuthController::class, 'user'])->name('user');
});

// API routes
Route::name('api.')->group(function () {
    // Public API routes
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('products', [ProductController::class, 'index'])->name('products.index');
    Route::get('products/{product}', [ProductController::class, 'show'])->name('products.show');
    Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');

    // Protected API routes
    Route::middleware('auth:sanctum')->group(function () {
        // Cart routes
        Route::prefix('cart')->name('cart.')->group(function () {
            Route::get('/', [CartController::class, 'index'])->name('index');
            Route::post('add', [CartController::class, 'add'])->name('add');
            Route::put('update/{cartItem}', [CartController::class, 'update'])->name('update');
            Route::delete('remove/{cartItem}', [CartController::class, 'remove'])->name('remove');
            Route::delete('clear', [CartController::class, 'clear'])->name('clear');
        });

        // Order routes
        Route::prefix('orders')->name('orders.')->group(function () {
            Route::get('/', [OrderController::class, 'index'])->name('index');
            Route::post('/', [OrderController::class, 'store'])->name('store');
            Route::get('/{order}', [OrderController::class, 'show'])->name('show');
        });

        // Admin routes
        Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
            Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
            
            // Product management
            Route::apiResource('products', ProductController::class)->except(['index', 'show']);
            
            // Category management
            Route::apiResource('categories', CategoryController::class)->except(['index']);
            
            // Customer management
            Route::apiResource('customers', CustomerController::class);
            Route::put('customers/{customer}/toggle-status', [CustomerController::class, 'toggleStatus'])->name('customers.toggle-status');
            
            // Order management
            Route::get('orders', [OrderController::class, 'adminIndex'])->name('orders.index');
            Route::put('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
        });
    });
});
