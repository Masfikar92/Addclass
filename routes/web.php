<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [\App\Http\Controllers\Public\ProductController::class, 'welcome'])->name('home');
Route::get('/products', [\App\Http\Controllers\Public\ProductController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [\App\Http\Controllers\Public\ProductController::class, 'show'])->name('products.show');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('umkm', \App\Http\Controllers\Admin\UmkmController::class);
    Route::resource('products', \App\Http\Controllers\Admin\ProductController::class);
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);
});

// UMKM Owner Routes
Route::middleware(['auth', 'umkm'])->prefix('umkm')->name('umkm.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Umkm\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('products', \App\Http\Controllers\Umkm\ProductController::class);
});

require __DIR__.'/auth.php';
