<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;

// ======================
// AUTH (TIDAK PERLU LOGIN)
// ======================

// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

// Register
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ======================
// ROUTE SETELAH LOGIN
// ======================
Route::middleware('auth')->group(function () {

    // Dashboard / Home
    Route::get('/', function () {
        return redirect()->route('products.index');
    })->name('dashboard');

    // CRUD Produk
    Route::resource('products', ProductController::class);
});