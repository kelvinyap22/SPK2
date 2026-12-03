<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\AlternatifController;
use App\Http\Controllers\TopsisCalculationController;

// Guest routes (Login & Register)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [TopsisCalculationController::class, 'index'])->name('topsis.index');

    // Kriteria & Normalisasi Bobot (Skala 1-10)
    Route::post('/kriteria', [KriteriaController::class, 'store'])->name('kriteria.store');
    Route::post('/kriteria/bobot-batch', [KriteriaController::class, 'updateWeights'])->name('kriteria.weights');
    Route::get('/kriteria/{id}/edit', [KriteriaController::class, 'edit'])->name('kriteria.edit');
    Route::put('/kriteria/{id}', [KriteriaController::class, 'update'])->name('kriteria.update');
    Route::delete('/kriteria/{id}', [KriteriaController::class, 'destroy'])->name('kriteria.destroy');

    // Kandidat (Alternatif) & Nilai Matriks
    Route::post('/alternatif', [AlternatifController::class, 'store'])->name('alternatif.store');
    Route::get('/alternatif/{id}/edit', [AlternatifController::class, 'edit'])->name('alternatif.edit');
    Route::put('/alternatif/{id}', [AlternatifController::class, 'update'])->name('alternatif.update');
    Route::delete('/alternatif/{id}', [AlternatifController::class, 'destroy'])->name('alternatif.destroy');

    // Perhitungan TOPSIS & Riwayat
    Route::post('/hitung-topsis', [TopsisCalculationController::class, 'hitung'])->name('topsis.hitung');
    Route::get('/riwayat-perhitungan/{id}', [TopsisCalculationController::class, 'show'])->name('topsis.show');
    Route::delete('/riwayat-perhitungan/{id}', [TopsisCalculationController::class, 'destroy'])->name('topsis.destroy');
});
