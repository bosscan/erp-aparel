<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Halaman Dashboard (Hanya bisa diakses jika sudah login)
Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('welcome');
    });
    
    // Route untuk Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Route untuk Login (Hanya untuk tamu yang belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});
