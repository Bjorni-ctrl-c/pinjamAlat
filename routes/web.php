<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Group Route untuk User Terautentikasi (Admin & Peminjam)
Route::middleware(['auth'])->group(function () {
    // Dashboard Utama
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Action Peminjaman (Pengajuan & Pembatalan)
    Route::post('/peminjaman', [DashboardController::class, 'storePeminjaman'])->name('peminjaman.store');
    Route::patch('/peminjaman/{id}/cancel', [DashboardController::class, 'cancelPeminjaman'])->name('peminjaman.cancel');

    // Action Approval Admin (Approve, Reject, Selesai)
    Route::patch('/peminjaman/{id}/approve', [DashboardController::class, 'approvePeminjaman'])->name('peminjaman.approve');
    Route::patch('/peminjaman/{id}/reject', [DashboardController::class, 'rejectPeminjaman'])->name('peminjaman.reject');
    Route::patch('/peminjaman/{id}/selesai', [DashboardController::class, 'selesaikanPeminjaman'])->name('peminjaman.selesai');

    // Action CRUD Inventaris Alat (Admin)
    Route::post('/alat', [DashboardController::class, 'storeAlat'])->name('alat.store');
    Route::put('/alat/{id}', [DashboardController::class, 'updateAlat'])->name('alat.update');
    Route::delete('/alat/{id}', [DashboardController::class, 'destroyAlat'])->name('alat.destroy');
    Route::patch('/alat/{id}/toggle', [DashboardController::class, 'toggleStatusAlat'])->name('alat.toggle');
});

// Profile Management Default Breeze
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
