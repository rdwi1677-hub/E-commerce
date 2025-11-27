<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController; // ✅ tambahkan ini
use App\Http\Controllers\PosController;
use App\Http\Controllers\TransaksiController;

// Route default ke halaman welcome
Route::get('/', function () {
    return view('welcome');
});

// Resource Product
Route::resource('product', ProductController::class);

// Middleware auth untuk user login
Route::middleware('auth')->group(function () {

    // Profil
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::post('/profile/update', [UserController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/update-photo', [UserController::class, 'updatePhoto'])->name('profile.updatePhoto');

    // CRUD User
    Route::resource('users', UserController::class);
    Route::get('users/{id}/password', [UserController::class, 'editPassword'])->name('users.editPassword');
    Route::put('users/{id}/password', [UserController::class, 'updatePassword'])->name('users.updatePassword');

    // ✅ Tambahkan route kategori di dalam middleware auth
    Route::resource('categories', CategoryController::class);
    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');

    // Home
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

    // Transaksi routes

    Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
    Route::get('/transaksi/{id}', [TransaksiController::class, 'show'])->name('transaksi.show');
    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::delete('/transaksi/{id}', [TransaksiController::class, 'destroy'])->name('transaksi.destroy');



});


// Auth routes bawaan Laravel
Auth::routes();

