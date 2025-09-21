<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KaryawanController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Rute untuk menerima data scan dari Arduino
Route::post('/kehadiran-scan', [KaryawanController::class, 'storeScan'])->name('api.kehadiran.scan.store');

// Rute untuk menerima pembaruan mode dari Arduino
Route::post('/update-mode', [KaryawanController::class, 'updateMode'])->name('api.mode.update');

// [DIPERBARUI] Rute untuk halaman scan (JavaScript) untuk mengambil status dan notifikasi terbaru
Route::get('/get-latest-state', [KaryawanController::class, 'getLatestState'])->name('api.latest.state');
Route::post('/rfid-for-registration', [KaryawanController::class, 'broadcastRfidRegistration'])->name('api.rfid.broadcast');
Route::post('/scan', [KaryawanController::class, 'storeScan']);