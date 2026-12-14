<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SellerPesananController;
use App\Http\Controllers\SellerDashboardController;

// Halaman Utama
Route::get('/', function () {
    return redirect()->route('products.index');
})->name('home');

// Register dan Login
Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

});

// Dashboard Umum dan Logout
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [AuthController::class, 'dashboard'])
        ->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});

// Route Khusus Seller
Route::middleware(['auth', 'role:seller'])->group(function () {

    // Dashboard Seller
    Route::get('/seller/dashboard', [SellerDashboardController::class, 'index'])
        ->name('seller.dashboard');

    // CRUD Produk Seller
    Route::resource('products', ProductController::class);

    // Pesanan Masuk Seller
    Route::get('/orders', [SellerPesananController::class, 'index'])
        ->name('seller.orders');

});

// CRUD Pesanan
Route::resource('pesanan', PesananController::class);

// CRUD Kategori
Route::resource('kategori', KategoriController::class);
