<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;

// Halaman Publik (Frontend)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman Login & Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Backend (Wajib Login)
Route::middleware('auth')->group(function () {
    Route::get('/admin/produk/pdf', [ProdukController::class, 'exportPdf'])->name('produk.pdf');
    Route::resource('/admin/produk', ProdukController::class);
});