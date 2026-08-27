<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LokasiPihakController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\SertipikatController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::resource('pengguna', UserController::class)->except('show');
    Route::get('data-sertipikat/{sertipikat}/lampiran', [SertipikatController::class, 'lampiran'])->name('data-sertipikat.lampiran');
    Route::resource('data-sertipikat', SertipikatController::class)
        ->parameters(['data-sertipikat' => 'sertipikat'])
        ->only(['index', 'store', 'update', 'destroy']);
    Route::resource('lokasi-pihak', LokasiPihakController::class)
        ->parameters(['lokasi-pihak' => 'lokasi_pihak'])
        ->only(['index', 'store', 'update', 'destroy']);
    Route::get('riwayat/{riwayat}/bukti', [RiwayatController::class, 'bukti'])->name('riwayat.bukti');
    Route::get('riwayat/{riwayat}/cetak', [RiwayatController::class, 'cetak'])->name('riwayat.cetak');
    Route::resource('riwayat', RiwayatController::class)
        ->only(['index', 'store', 'update', 'destroy']);
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
});
