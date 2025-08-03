<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Central\TenantController;
use App\Http\Controllers\Central\DashboardController;

Route::get('/', function () {
    return view('tenant.app');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('tenants', TenantController::class);
});