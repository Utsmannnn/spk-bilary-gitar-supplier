<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SpkController;
use Illuminate\Support\Facades\Route;

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Area Terproteksi Login (1 Halaman Evaluasi Periodik 4 Langkah)
Route::middleware('auth')->group(function () {
    Route::get('/', [SpkController::class, 'index'])->name('spk.index');
    Route::get('/laporan', [SpkController::class, 'laporan'])->name('spk.laporan');

    // Langkah 1: Master Data Supplier
    Route::post('/supplier', [SpkController::class, 'storeAlternatif'])->name('spk.supplier.store');
    Route::put('/supplier/{id}', [SpkController::class, 'updateAlternatif'])->name('spk.supplier.update');
    Route::delete('/supplier/{id}', [SpkController::class, 'destroyAlternatif'])->name('spk.supplier.destroy');

    // Langkah 2: Log Barang Masuk Harian
    Route::post('/pengiriman', [SpkController::class, 'storePengiriman'])->name('spk.pengiriman.store');
    Route::delete('/pengiriman/{id}', [SpkController::class, 'destroyPengiriman'])->name('spk.pengiriman.destroy');

    // Langkah 3 & 4: Bobot & Eksekusi Perhitungan SMART Periodik
    Route::post('/bobot', [SpkController::class, 'updateBobot'])->name('spk.bobot');
    Route::post('/proses', [SpkController::class, 'prosesEvaluasi'])->name('spk.proses');

    // Kompatibilitas tautan lama
    Route::redirect('/karyawan', '/');
});
