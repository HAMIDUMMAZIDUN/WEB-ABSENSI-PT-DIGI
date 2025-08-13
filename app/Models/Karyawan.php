<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon; // <-- Tambahkan use statement ini

class Karyawan extends Model
{
    use HasFactory;

    protected $table = 'master_karyawan';
    protected $guarded = [];

    // ==========================================================
    // TAMBAHKAN METHOD RELASI DI BAWAH INI
    // ==========================================================

    /**
     * Mendefinisikan relasi "hasOne" ke model Absensi,
     * yang difilter hanya untuk data absensi hari ini.
     */
    public function absensiHariIni()
    {
        // Karyawan "memiliki satu" (hasOne) data absensi yang tanggalnya hari ini.
        return $this->hasOne(Absensi::class)->whereDate('tanggal', Carbon::today());
    }
    
    // Relasi ke semua data absensi (opsional, tapi bagus untuk dimiliki)
    public function absensi()
    {
        return $this->hasMany(Absensi::class);
    }
}