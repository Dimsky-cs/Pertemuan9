<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProductController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Rute GET sederhana
Route::get('/hello', function () {
    return 'Hello, World!';
});

// Rute dengan parameter
Route::get('/user/{id}', function ($id) {
    return "User ID: " . $id;
});

// Rute dengan parameter opsional
Route::get('/user/{name?}', function ($name = 'Guest') {
    return "Hello, ". $name;
});

// Rute dengan nama
Route::get('/profile', function () {
    return 'This is the profile page.';
})->name('profile');

// Menggunakan rute bernama untuk pengalihan
Route::get('/redirect-to-profile', function () {
    return redirect()->route('profile');
});

// Route Groups
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return 'Admin Dashboard';
    });

    Route::get('/profile', function () {
        return 'Admin Profile';
    });
});

Route::resource('posts', PostController::class);

// Menerapkan Middleware pada Route
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', 'RoleCheck:admin'])->name('dashboard');


Route::middleware(['auth', 'verified', 'RoleCheck:admin'])->group(function () {
     Route::get('product', [ProductController::class, 'index'])->name('product.index');
    Route::get('product/create', [ProductController::class, 'create'])->name('product.create');
    Route::post('product', [ProductController::class, 'store'])->name('product.store'); // Nama ini yang akan digunakan
    Route::get('product/{product}', [ProductController::class, 'show'])->name('product.show');
    Route::get('product/{product}/edit', [ProductController::class, 'edit'])->name('product.edit');
    Route::put('product/{product}', [ProductController::class, 'update'])->name('product.update');
    Route::delete('product/{product}', [ProductController::class, 'destroy'])->name('product.destroy');
});


require __DIR__.'/auth.php';
