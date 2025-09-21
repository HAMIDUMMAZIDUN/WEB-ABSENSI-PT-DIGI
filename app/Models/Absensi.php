<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    /**
     * Secara eksplisit mendefinisikan nama tabel yang benar di database.
     *
     * @var string
     */
    protected $table = 'absensis';

    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var array
     */
    protected $fillable = [
        'karyawan_id',
        'tanggal',
        'jam_masuk',
        'jam_istirahat', // Sesuai dengan controller Anda
        'jam_kembali',   // Sesuai dengan controller Anda
        'jam_pulang',
        // Kolom dari migrasi baru Anda juga bisa ditambahkan di sini jika diperlukan
        'jam_istirahat_mulai',
        'jam_istirahat_selesai',
    ];

    /**
     * Tipe data asli dari atribut.
     *
     * @var array
     */
    protected $casts = [
        'tanggal' => 'date',
        'jam_masuk' => 'datetime',
        'jam_istirahat' => 'datetime',
        'jam_kembali' => 'datetime',
        'jam_pulang' => 'datetime',
        'jam_istirahat_mulai' => 'datetime',
        'jam_istirahat_selesai' => 'datetime',
    ];

    /**
     * Mendefinisikan relasi ke model MasterKaryawan.
     * Satu absensi "dimiliki oleh" (belongsTo) satu karyawan.
     */
    public function karyawan()
    {
        // Menggunakan MasterKaryawan::class sesuai dengan controller
        return $this->belongsTo(MasterKaryawan::class, 'karyawan_id');
    }
}
