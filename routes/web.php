<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Landing Page untuk Guest & Publik
Route::get('/', function () {
    return view('welcome');
});

// Route Dashboard Langsung Pengecekan Role
Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return view('dashboard.admin');// Memanggil resources/views/dashboard/dashboard.blade.php
    }

    return view('dashboard.peminjam');
})->middleware(['auth', 'verified'])->name('dashboard');

// Route Profile Bawaan Breeze
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';