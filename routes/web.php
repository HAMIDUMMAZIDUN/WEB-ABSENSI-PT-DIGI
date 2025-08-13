<?php

use App\Http\Controllers\{
    AbsensiController,
    DashboardController,
    KaryawanController,
    KehadiranController,
    KeteranganKehadiranController,
    ProfileController,
    SettingsController,
    WelcomeController
};
use Illuminate\Support\Facades\Route;

// RUTE PUBLIK: Bisa diakses siapa saja tanpa login
Route::get('/', [WelcomeController::class, 'index'])->name('welcome');


// Grup rute ini memerlukan pengguna untuk login (terotentikasi)
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Rute untuk mengelola profil pengguna
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // RUTE DASHBAORD   
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // Catatan: Anda punya dua rute '/dashboard', ini bisa jadi masalah. Pilih salah satu.
    // Route::get('/dashboard', [KaryawanController::class, 'dashboard'])->name('dashboard');

    // RUTE KARYAWAN
    Route::resource('karyawan', KaryawanController::class);

    // RUTE REKAP ABSENSI
    Route::get('/rekap-absensi', [AbsensiController::class, 'index'])->name('rekap.absensi');
    
    // RUTE SCAN KEHADIRAN
    Route::get('/kehadiran-scan', [AbsensiController::class, 'showScanPage'])->name('kehadiran.scan.show');

    // Route untuk memproses data dari form scan
    Route::post('/kehadiran-scan', [AbsensiController::class, 'storeScan'])->name('kehadiran.scan.store');

    Route::get('/keterangan-kehadiran', [KeteranganKehadiranController::class, 'index'])->name('keterangan.kehadiran');
    Route::get('/keterangan-kehadiran/pdf', [KeteranganKehadiranController::class, 'downloadPDF'])->name('keterangan.kehadiran.pdf');

    //Rute untuk Setting
    Route::get('/settings', [SettingsController::class, 'show'])->name('settings.index');

    Route::prefix('pengaturan')->name('settings.')->group(function () {
        Route::get('/', [SettingsController::class, 'show'])->name('show');
        Route::put('/update', [SettingsController::class, 'update'])->name('update');
    });
});

// Memuat rute otentikasi bawaan Laravel (login, register, dll.)
require __DIR__.'/auth.php';