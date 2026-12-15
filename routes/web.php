<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;

// Halaman Publik (Frontend)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman Login & Logout
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Halaman Backend (Wajib Login)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    // Route statis diletakkan sebelum resource agar tidak bentrok dengan parameter {produk}
    Route::get('/produk/pdf', [ProdukController::class, 'exportPdf'])->name('produk.pdf');

    // Resource produk dengan parameter 'produk' (bisa di-binding ke primary key atau kolom custom di Model Produk)
    Route::resource('produk', ProdukController::class);
});