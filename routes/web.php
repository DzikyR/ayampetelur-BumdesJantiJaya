<?php

use App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('masuk', [Admin\AuthController::class, 'form'])->name('masuk');
    Route::post('masuk', [Admin\AuthController::class, 'masuk'])->middleware('throttle:6,1');

    Route::middleware('auth')->group(function () {
        Route::get('/', Admin\BerandaController::class)->name('beranda');
        Route::post('segarkan', [Admin\BerandaController::class, 'segarkan'])->name('segarkan');
        Route::post('keluar', [Admin\AuthController::class, 'keluar'])->name('keluar');
        Route::get('pengaturan', [Admin\PengaturanController::class, 'edit'])->name('pengaturan');
        Route::put('pengaturan', [Admin\PengaturanController::class, 'update']);
        Route::resource('kandang', Admin\KandangController::class)->except('show');
        Route::resource('tahapan', Admin\TahapanController::class)->except('show');
        Route::resource('faq', Admin\FaqController::class)->except('show');
        Route::resource('foto', Admin\FotoController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::get('pengguna', [Admin\PenggunaController::class, 'index'])->name('pengguna');
        Route::post('pengguna', [Admin\PenggunaController::class, 'store']);
        Route::put('pengguna/sandi', [Admin\PenggunaController::class, 'sandi'])->name('pengguna.sandi');
        Route::delete('pengguna/{user}', [Admin\PenggunaController::class, 'destroy'])->name('pengguna.hapus');
    });
});
