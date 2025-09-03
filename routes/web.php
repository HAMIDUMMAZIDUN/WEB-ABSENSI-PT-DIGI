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
use App\Http\Controllers\Auth\{OtpPasswordController,PasswordController,PasswordResetLinkController};

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sini Anda mendaftarkan rute web untuk aplikasi Anda. Rute-rute ini
| dimuat oleh RouteServiceProvider dan semuanya akan
| ditugaskan ke grup middleware "web".
|
*/

// RUTE UTAMA APLIKASI
Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

// RUTE UNTUK PROSES LUPA PASSWORD DENGAN OTP

Route::middleware('guest')->name('password.')->group(function () {
    // Menampilkan form lupa password
    Route::get('/auth.forgot-password', [PasswordResetController::class, 'showLinkRequestForm'])->name('request');
    
    // Memproses permintaan dan mengirim link ke email
    Route::post('/auth.forgot-password', [PasswordResetController::class, 'sendResetLinkEmail'])->name('email');
    
    // Menampilkan form reset password (diakses dari link di email)
    // {token} adalah token unik yang ada di URL
    Route::get('/auth.reset-password/{token}', [PasswordResetLinkController::class, 'showResetForm'])->name('password.reset');
    // Memproses dan menyimpan password baru
    Route::put('/auth.reset-password', [PasswordResetLinkControllerController::class, 'reset'])->name('update');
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
    
    // RUTE DASHBOARD   
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // RUTE KARYAWAN
    Route::resource('karyawan', KaryawanController::class);

    // RUTE REKAP ABSENSI
    Route::get('/rekap-absensi', [AbsensiController::class, 'index'])->name('rekap.absensi');
    Route::get('/rekap-absensi/pdf', [AbsensiController::class, 'downloadPDF'])->name('rekap.absensi.pdf');

    // RUTE SCAN KEHADIRAN
    Route::get('/kehadiran-scan', [AbsensiController::class, 'showScanPage'])->name('kehadiran.scan.show');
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