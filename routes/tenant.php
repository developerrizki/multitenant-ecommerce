<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
|
| Here you can register the tenant routes for your application.
| These routes are loaded by the TenantRouteServiceProvider.
|
*/

// Public routes
Route::get('/', function () {
    return view('tenant.welcome');
})->name('home');

// Catch-all route for Vue.js SPA
Route::get('/{any}', function () {
    return view('tenant.app');
})->where('any', '.*')->name('spa');