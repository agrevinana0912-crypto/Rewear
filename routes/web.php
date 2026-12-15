<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\CartController;
use App\Models\Product;

// Halaman utama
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

// Halaman khusus USER
Route::middleware(['auth', 'user.only'])->group(function () {

    // Dashboard User
    Route::get('/dashboard', [AuthController::class, 'dashboard'])
        ->name('dashboard');

    // Katalog Produk
    Route::get('/katalog', function () {
        $products = Product::where('stok', '>', 0)->latest()->get();

        return view('user.katalog', compact('products'));
    })->name('user.katalog');

    // Akun Saya
    Route::get('/akun', function () {
        return view('user.akun');
    })->name('user.akun');

    // Edit Profil
    Route::get('/akun/edit', [AuthController::class, 'editProfile'])
        ->name('user.akun.edit');

    Route::put('/akun/update', [AuthController::class, 'updateProfile'])
        ->name('user.akun.update');

    // Keranjang
    Route::get('/keranjang', [CartController::class, 'index'])
        ->name('user.keranjang');

    Route::post('/keranjang', [CartController::class, 'store'])
        ->name('user.keranjang.store');

    Route::patch('/keranjang/{id}', [CartController::class, 'update'])
        ->whereNumber('id')
        ->name('user.keranjang.update');

    Route::delete('/keranjang/{id}', [CartController::class, 'destroy'])
        ->whereNumber('id')
        ->name('user.keranjang.destroy');
});

// Logout untuk semua role
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Produk
Route::resource('products', ProductController::class);

// Pesanan
Route::resource('pesanan', PesananController::class);

Route::get('/orders', [PesananController::class, 'index'])
    ->name('seller.orders');

// Kategori
Route::resource('kategori', KategoriController::class);
