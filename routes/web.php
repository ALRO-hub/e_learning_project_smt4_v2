<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController; // Menghubungkan ke Controller Produk
use Illuminate\Support\Facades\Route;

// 1. Halaman Utama saat web pertama kali dibuka
Route::get('/', function () {
    return view('welcome');
});

// 2. Halaman Dashboard Utama (Kembali ke setelan awal sesuai keinginanmu)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// 3. Semua Rute yang Hanya Bisa Diakses Setelah Login (Middleware Auth)
Route::middleware('auth')->group(function () {
    
    // Rute Manajemen Profile User
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Rute Tambahan Fitur Product (CRUD Lengkap: Tambah, Edit, Hapus)
    Route::resource('product', ProductController::class);
    
    // Rute Tambahan Cetak PDF Produk
    Route::get('/product-cetak', [ProductController::class, 'cetakPdf'])->name('product.cetakPdf');
});

require __DIR__.'/auth.php';