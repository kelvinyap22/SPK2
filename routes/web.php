<?php

use App\Http\Controllers\AlternatifController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\TopsisCalculationController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Authentication (Login only — public registration is disabled)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [TopsisCalculationController::class, 'index'])->name('topsis.index');

    // Criteria CRUD & Batch Weight Normalization (1-10 scale)
    Route::post('/kriteria', [KriteriaController::class, 'store'])->name('kriteria.store');
    Route::post('/kriteria/bobot-batch', [KriteriaController::class, 'updateWeights'])->name('kriteria.weights');
    Route::get('/kriteria/{id}/edit', [KriteriaController::class, 'edit'])->name('kriteria.edit');
    Route::put('/kriteria/{id}', [KriteriaController::class, 'update'])->name('kriteria.update');
    Route::delete('/kriteria/{id}', [KriteriaController::class, 'destroy'])->name('kriteria.destroy');

    // Applicants (Alternatif) & Matrix Scores CRUD
    Route::post('/alternatif', [AlternatifController::class, 'store'])->name('alternatif.store');
    Route::get('/alternatif/{id}/edit', [AlternatifController::class, 'edit'])->name('alternatif.edit');
    Route::put('/alternatif/{id}', [AlternatifController::class, 'update'])->name('alternatif.update');
    Route::delete('/alternatif/{id}', [AlternatifController::class, 'destroy'])->name('alternatif.destroy');

    // TOPSIS Calculation & History
    Route::post('/hitung-topsis', [TopsisCalculationController::class, 'hitung'])->name('topsis.hitung');
    Route::get('/riwayat-perhitungan/{id}', [TopsisCalculationController::class, 'show'])->name('topsis.show');
    Route::delete('/riwayat-perhitungan/{id}', [TopsisCalculationController::class, 'destroy'])->name('topsis.destroy');

    // Data Users Management (CRUD)
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
});
