<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RfidController;
use App\Http\Controllers\KaryawanController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/kehadiran-scan', [AbsensiController::class, 'storeScan'])->name('kehadiran.scan.store');
Route::post('/kehadiran-scan', [KaryawanController::class, 'storeScan'])->name('api.kehadiran.scan.store');
Route::get('/latest-scan', [KaryawanController::class, 'getLatestScan'])->name('api.latest.scans');
