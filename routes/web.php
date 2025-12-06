<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopController;

Route::get('/', [ShopController::class, 'index'])->name('home');

// Tambahkan route ini:
Route::get('/produk/{slug}', [ShopController::class, 'show'])->name('shop.show');

Route::get('/kategori/{slug}', [ShopController::class, 'category'])->name('shop.category');
