<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LapanganController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\LaporanController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/reservasi', [ReservasiController::class, 'index'])->name('reservasis.index');
    Route::get('/reservasi/create', [ReservasiController::class, 'create'])->name('reservasis.create');
    Route::post('/reservasi', [ReservasiController::class, 'store'])->name('reservasis.store');

    Route::get('/reservasi/{reservasi}/upload-bukti', [ReservasiController::class, 'uploadBuktiForm'])->name('reservasis.upload.form');
    Route::post('/reservasi/{reservasi}/upload-bukti', [ReservasiController::class, 'uploadBukti'])->name('reservasis.upload');

    Route::post('/reservasi/{reservasi}/status', [ReservasiController::class, 'updateStatus'])->name('reservasis.status');
});

Route::middleware(['auth', 'role:admin_lapangan'])->group(function () {
    Route::resource('/lapangans', LapanganController::class);
    Route::get('/laporan/reservasi/pdf', [LaporanController::class, 'reservasiPdf'])->name('laporan.reservasi.pdf');
});
