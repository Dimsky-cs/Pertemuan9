<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
// Hapus use PostController jika tidak digunakan
// use App\Http\Controllers\PostController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman utama (Welcome)
Route::get('/', function () {
    return view('welcome');
});

// Rute Dashboard (sudah dilindungi auth bawaan Breeze)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard'); // Nama 'dashboard' penting

// === SEMUA RUTE YANG MEMBUTUHKAN LOGIN ADMIN ADA DI SINI ===
Route::middleware(['auth', 'verified', 'RoleCheck:admin'])->group(function () {

    // Product Routes (Semua dalam satu grup)
    Route::get('product', [ProductController::class, 'index'])->name('product.index');
    Route::get('product/create', [ProductController::class, 'create'])->name('product.create');
    Route::post('product', [ProductController::class, 'store'])->name('product.store');
    Route::get('product/{id}', [ProductController::class, 'show'])->name('product.detail'); // Gunakan {id} konsisten
    Route::get('product/{id}/edit', [ProductController::class, 'edit'])->name('product.edit'); // Gunakan {id} konsisten
    Route::put('product/{id}', [ProductController::class, 'update'])->name('product.update'); // Gunakan {id} konsisten
    Route::delete('product/{id}', [ProductController::class, 'destroy'])->name('product.destroy'); // Gunakan {id} konsisten

    // Jika Anda punya SupplierController, letakkan rutenya di sini juga
    // Route::get('/supplier', [SupplierController::class, 'index'])->name('supplier.index');
    // Route::get('/supplier/create', [SupplierController::class, 'create'])->name('supplier.create');
    // Route::post('/supplier', [SupplierController::class, 'store'])->name('supplier.store');

}); // Penutup Grup Middleware Admin

// === RUTE OTENTIKASI (LOGIN, REGISTER, DLL) ===
// Baris ini wajib ada di paling bawah
require __DIR__.'/auth.php';

// HAPUS SEMUA RUTE LAIN YANG DUPLIKAT ATAU TIDAK PERLU DI BAWAH INI
// Contoh rute /hello, /user/{id}, dll. bisa dihapus jika hanya untuk tes
