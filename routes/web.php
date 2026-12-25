<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAuthController;

// Rute Halaman Utama & Tracking Publik
Route::get('/', [FrontController::class, 'index'])->name('home');
Route::get('/cek-pesanan', [FrontController::class, 'tracking'])->name('tracking');
Route::post('/cek-pesanan', [FrontController::class, 'cekTracking'])->name('tracking.search');

// Rute Autentikasi Admin
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.attempt');
});

Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('admin.logout');

// Rute Admin (Wajib Login)
Route::prefix('admin')->middleware('auth')->group(function () {
    // Dashboard & Pengaturan Hero Banner
    Route::get('/', [AdminController::class, 'index'])->name('admin.index');
    Route::post('/settings/hero-banner', [AdminController::class, 'updateHeroBanner'])->name('admin.settings.hero-banner');

    // Tambah, Edit, Update Status & Hapus Pesanan
    Route::get('/tambah', [AdminController::class, 'createOrder'])->name('admin.orders.create');
    Route::post('/tambah', [AdminController::class, 'storeOrder']);
    Route::post('/orders', [AdminController::class, 'storeOrder'])->name('admin.orders.store');
    Route::get('/orders/{id}/edit', [AdminController::class, 'editOrder'])->name('admin.orders.edit');
    Route::put('/orders/{id}', [AdminController::class, 'updateOrder'])->name('admin.orders.update');
    Route::patch('/orders/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('admin.orders.update-status');
    Route::delete('/orders/{id}', [AdminController::class, 'destroyOrder'])->name('admin.orders.destroy');

    // Kelola Produk Katalog (Simpan, Edit, Update & Hapus)
    Route::post('/products', [AdminController::class, 'productsStore'])->name('admin.products.store');
    Route::get('/products/{id}/edit', [AdminController::class, 'productsEdit'])->name('admin.products.edit');
    Route::put('/products/{id}', [AdminController::class, 'productsUpdate'])->name('admin.products.update');
    Route::delete('/products/{id}', [AdminController::class, 'productsDestroy'])->name('admin.products.destroy');
});
