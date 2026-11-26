<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AiRekomendasiController;

Route::get('/', function () {
    return view('welcome');
});

// Group Route untuk User Terautentikasi
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'redirectDashboard'])->name('dashboard');

    // Route Masing-Masing Role
    Route::get('/dashboard/superadmin', [DashboardController::class, 'superadmin'])->name('dashboard.superadmin');
    Route::get('/dashboard/admin', [DashboardController::class, 'index'])->name('dashboard.admin');
    Route::get('/dashboard/peminjam', [DashboardController::class, 'peminjam'])->name('dashboard.peminjam');


    // Manajemen Inventaris Alat (AlatController)
    Route::post('/alat', [AlatController::class, 'store'])->name('alat.store');
    Route::put('/alat/{id}', [AlatController::class, 'update'])->name('alat.update');
    Route::delete('/alat/{id}', [AlatController::class, 'destroy'])->name('alat.destroy');
    Route::patch('/alat/{id}/toggle', [AlatController::class, 'toggle'])->name('alat.toggle');

    // Transaksi Peminjaman Alat (PeminjamanController)
    Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::patch('/peminjaman/{id}/cancel', [PeminjamanController::class, 'cancel'])->name('peminjaman.cancel');
    Route::patch('/peminjaman/{id}/approve', [PeminjamanController::class, 'approve'])->name('peminjaman.approve');
    Route::patch('/peminjaman/{id}/reject', [PeminjamanController::class, 'reject'])->name('peminjaman.reject');
    Route::patch('/peminjaman/{id}/selesai', [PeminjamanController::class, 'selesai'])->name('peminjaman.selesai');

    // Fitur Perpanjangan Waktu & Upload Surat
    Route::post('/peminjaman/{id}/perpanjangan', [PeminjamanController::class, 'ajukanPerpanjangan'])->name('peminjaman.perpanjangan');
    Route::patch('/peminjaman/{id}/perpanjangan/approve', [PeminjamanController::class, 'approvePerpanjangan'])->name('peminjaman.perpanjangan.approve');
    Route::patch('/peminjaman/{id}/perpanjangan/reject', [PeminjamanController::class, 'rejectPerpanjangan'])->name('peminjaman.perpanjangan.reject');

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Fitur Super Admin Ubah Role User
    Route::patch('/superadmin/user/{id}/role', [DashboardController::class, 'updateRole'])->name('superadmin.user.updateRole');

    // Fitur AI Rekomendasi Alat
    Route::post('/ai/rekomendasi', [AiRekomendasiController::class, 'recommend'])->name('ai.rekomendasi');
    });

require __DIR__ . '/auth.php';
