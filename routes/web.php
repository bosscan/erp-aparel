<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MarketplaceController;

// --- MARKETPLACE & CART ---
Route::get('/', [MarketplaceController::class, 'index'])->name('marketplace');
Route::get('/product/{id}', [MarketplaceController::class, 'show'])->name('product.show');

// Route Keranjang
Route::post('/cart/add/{id}', [MarketplaceController::class, 'addToCart'])->name('cart.add');
Route::get('/cart', [MarketplaceController::class, 'viewCart'])->name('cart.index');
Route::delete('/cart/delete/{id}', [MarketplaceController::class, 'deleteCartItem'])->name('cart.delete');

// --- AUTH / ADMIN ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () { return view('welcome'); })->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
