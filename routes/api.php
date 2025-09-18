<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RfidController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// RUTE UNTUK MENERIMA DATA DARI ARDUINO (TIDAK PERLU LOGIN & CSRF)
Route::post('/kehadiran-scan', [AbsensiController::class, 'storeScan'])->name('kehadiran.scan.store');

