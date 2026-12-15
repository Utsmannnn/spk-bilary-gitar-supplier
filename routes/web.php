<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\SpkController;
use Illuminate\Support\Facades\Route;

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Area Terproteksi Login
Route::middleware('auth')->group(function () {
    // Sisi Admin (Manajer Pengadaan)
    Route::get('/', [SpkController::class, 'index'])->name('spk.index');
    Route::get('/laporan', [SpkController::class, 'laporan'])->name('spk.laporan');
    Route::post('/bobot', [SpkController::class, 'updateBobot'])->name('spk.bobot');
    Route::post('/alternatif', [SpkController::class, 'storeAlternatif'])->name('spk.alternatif.store');
    Route::post('/penilaian', [SpkController::class, 'updatePenilaian'])->name('spk.penilaian.update');
    Route::delete('/alternatif/{id}', [SpkController::class, 'destroyAlternatif'])->name('spk.alternatif.destroy');

    // Manajemen Akun Karyawan (di dalam Sisi Admin)
    Route::post('/karyawan-akun', [SpkController::class, 'storeKaryawan'])->name('spk.karyawan.store');
    Route::delete('/karyawan-akun/{id}', [SpkController::class, 'destroyKaryawan'])->name('spk.karyawan.destroy');

    // Sisi Karyawan (Input Data Lapangan Supplier)
    Route::get('/karyawan', [KaryawanController::class, 'index'])->name('karyawan.index');
    Route::post('/karyawan/supplier', [KaryawanController::class, 'storeSupplier'])->name('karyawan.supplier.store');
    Route::post('/karyawan/penilaian', [KaryawanController::class, 'updatePenilaian'])->name('karyawan.penilaian.update');
});