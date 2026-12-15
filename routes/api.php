<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\KategoriApiController;
use App\Http\Controllers\Api\PesananApiController;
use App\Http\Controllers\Api\CartApiController;


// ==========================================
// API AUTHENTICATION
// ==========================================

// POST: Login API
Route::post('/login', [AuthApiController::class, 'login']);


// ==========================================
// API USER
// Memerlukan token Sanctum
// ==========================================

Route::middleware('auth:sanctum')->group(function () {

    // GET: Informasi pengguna yang sedang login
    Route::get('/user', [AuthApiController::class, 'me']);

    // POST: Logout API
    Route::post('/logout', [AuthApiController::class, 'logout']);

});


// ==========================================
// API KATEGORI
// ==========================================

// GET: Menampilkan semua kategori
Route::get('/kategori', [KategoriApiController::class, 'index']);

// GET: Detail kategori
Route::get('/kategori/{id}', [KategoriApiController::class, 'show'])
    ->whereNumber('id');

// Pengelolaan kategori memerlukan autentikasi
Route::middleware('auth:sanctum')->group(function () {

    // POST: Tambah kategori
    Route::post('/kategori', [KategoriApiController::class, 'store']);

    // PUT: Ubah kategori
    Route::put('/kategori/{id}', [KategoriApiController::class, 'update'])
        ->whereNumber('id');

    // PATCH: Ubah kategori
    Route::patch('/kategori/{id}', [KategoriApiController::class, 'update'])
        ->whereNumber('id');

    // DELETE: Hapus kategori
    Route::delete('/kategori/{id}', [KategoriApiController::class, 'destroy'])
        ->whereNumber('id');

});


// ==========================================
// API PESANAN DAN KELOLA PESANAN
// Memerlukan autentikasi Sanctum
// ==========================================

Route::middleware('auth:sanctum')->group(function () {

    // GET: Daftar pesanan pengguna
    Route::get('/pesanan', [PesananApiController::class, 'index']);

    // POST: Membuat pesanan
    Route::post('/pesanan', [PesananApiController::class, 'store']);

    // GET: Detail pesanan
    Route::get('/pesanan/{id}', [PesananApiController::class, 'show'])
        ->whereNumber('id');

    // GET: Daftar pesanan untuk dikelola
    Route::get('/orders', [PesananApiController::class, 'manageIndex']);

    // PATCH: Memperbarui status pesanan
    Route::patch('/orders/{id}/status', [PesananApiController::class, 'updateStatus'])
        ->whereNumber('id');

});


// ==========================================
// API KERANJANG BELANJA
// Memerlukan autentikasi Sanctum
// ==========================================

Route::middleware('auth:sanctum')->group(function () {

    // GET: Melihat isi keranjang
    Route::get('/cart', [CartApiController::class, 'index']);

    // POST: Menambahkan produk ke keranjang
    Route::post('/cart', [CartApiController::class, 'store']);

    // PATCH: Mengubah jumlah produk
    Route::patch('/cart/{id}', [CartApiController::class, 'update'])
        ->whereNumber('id');

    // DELETE: Menghapus produk dari keranjang
    Route::delete('/cart/{id}', [CartApiController::class, 'destroy'])
        ->whereNumber('id');

});
