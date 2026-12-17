<?php

use App\Http\Controllers\TurController;
use Illuminate\Support\Facades\Route;

// Halaman publik: tanpa sesi & cookie agar ringan dan bisa di-cache.
Route::get('/', [TurController::class, 'index'])->name('tur');
Route::get('/data', [TurController::class, 'data'])->name('data');
Route::get('/data.json', [TurController::class, 'json']);
