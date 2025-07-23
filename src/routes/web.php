<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClubController;
use App\Http\Controllers\PemainController;
use App\Http\Controllers\KaryawanController; // <-- TAMBAHKAN INI
use App\Http\Controllers\GajiController;     // <-- TAMBAHKAN INI

// ... (rute yang sudah ada) ...

// Rute Resourceful untuk CRUD Club
Route::resource('clubs', ClubController::class);

// Rute Resourceful untuk CRUD Pemain (jika masih digunakan)
// Route::resource('pemains', PemainController::class);

// --- RUTE BARU UNTUK KARYAWAN & GAJI ---

// Rute Resourceful untuk CRUD Karyawan
Route::resource('karyawans', KaryawanController::class);

// Rute Resourceful untuk CRUD Gaji
Route::resource('gajis', GajiController::class);

// Rute tambahan untuk menampilkan form dan memverifikasi password data gaji
Route::get('gajis/{gaji}/show-secure', [GajiController::class, 'showSecureForm'])->name('gajis.show-secure-form');
Route::post('gajis/{gaji}/show-secure', [GajiController::class, 'verifyPassword'])->name('gajis.verify-password');