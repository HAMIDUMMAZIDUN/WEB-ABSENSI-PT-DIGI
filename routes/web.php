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
use App\Http\Controllers\Api\RfidController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Auth\{OtpPasswordController,PasswordController,PasswordResetLinkController};

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// RUTE UTAMA APLIKASI
Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

// ========================================================================
// RUTE PUBLIK BARU UNTUK HALAMAN SCAN
// Rute ini sekarang bisa diakses siapa saja tanpa perlu login.
// ========================================================================
Route::get('/kehadiran-scan', [KaryawanController::class, 'showScanPage'])->name('kehadiran.scan.show');


// RUTE UNTUK PROSES LUPA PASSWORD DENGAN OTP
Route::middleware('guest')->name('password.')->group(function () {
    // ... (kode rute lupa password Anda tetap di sini)
    Route::get('/auth.forgot-password', [PasswordResetLinkController::class, 'create'])
             ->middleware('guest')
             ->name('password.request');

    Route::post('/auth.forgot-password', [PasswordResetLinkController::class, 'store'])
             ->middleware('guest')
             ->name('password.email');
});


// Grup rute ini memerlukan pengguna untuk login (terotentikasi)
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Rute untuk mengelola profil pengguna
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::put('password', [ProfileController::class, 'updatePassword'])->name('password.update');
    
    // RUTE DASHBOARD   
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // RUTE KARYAWAN (Daftar karyawan dapat dilihat oleh seluruh pengguna terotentikasi)
    Route::get('/karyawan', [KaryawanController::class, 'index'])->name('karyawan.index');

    // RUTE REKAP ABSENSI
    Route::get('/rekap-absensi', [AbsensiController::class, 'index'])->name('rekap.absensi');
    Route::get('/rekap-absensi/pdf', [AbsensiController::class, 'downloadPDF'])->name('rekap.absensi.pdf');

    Route::get('/keterangan-kehadiran', [KeteranganKehadiranController::class, 'index'])->name('keterangan.kehadiran');
    Route::get('/keterangan-kehadiran/pdf', [KeteranganKehadiranController::class, 'downloadPDF'])->name('keterangan.kehadiran.pdf');

    // ========================================================================
    // RUTE KHUSUS ADMINISTRATOR (MUTASI DATA KARYAWAN & PENGATURAN GLOBAL)
    // ========================================================================
    Route::middleware('admin')->group(function () {
        // Aksi Tambah, Edit, Simpan, dan Hapus Karyawan
        Route::get('/karyawan/create', [KaryawanController::class, 'create'])->name('karyawan.create');
        Route::post('/karyawan', [KaryawanController::class, 'store'])->name('karyawan.store');
        Route::get('/karyawan/{karyawan}/edit', [KaryawanController::class, 'edit'])->name('karyawan.edit');
        Route::put('/karyawan/{karyawan}', [KaryawanController::class, 'update'])->name('karyawan.update');
        Route::delete('/karyawan/{karyawan}', [KaryawanController::class, 'destroy'])->name('karyawan.destroy');

        // Pengaturan Sistem
        Route::get('/settings', [SettingsController::class, 'show'])->name('settings.index');
        Route::prefix('pengaturan')->name('settings.')->group(function () {
            Route::get('/', [SettingsController::class, 'show'])->name('show');
            Route::put('/update', [SettingsController::class, 'update'])->name('update');
        });
    });
});

require __DIR__.'/auth.php';

