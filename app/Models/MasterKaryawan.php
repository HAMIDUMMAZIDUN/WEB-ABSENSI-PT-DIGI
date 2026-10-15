<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterKaryawan extends Model
{
    use HasFactory;

    /**
     * Menentukan nama tabel yang terhubung dengan model ini.
     */
    protected $table = 'master_karyawan';

    /**
     * Kolom-kolom yang diizinkan untuk diisi secara massal (mass assignable).
     * Menambahkan 'nomor_kartu' dan 'dept_colour' agar sesuai dengan migrasi dan seeder.
     */
    protected $fillable = [
        'id',
        'nama_karyawan',
        'email',
        'nik',
        'kontak',
        'alamat',
        'bagian',
        'role',
        'tanggal_bergabung',
        'foto',
        'status',
        'nomor_kartu', // Ditambahkan
        'dept_colour', // Ditambahkan
    ];

    /**
     * Mendefinisikan relasi one-to-one ke model User.
     * Setiap record karyawan dimiliki oleh satu user.
     * Foreign key diubah menjadi 'id' agar sesuai dengan struktur tabel di migrasi.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'id');
    }

    /**
     * Mendefinisikan relasi one-to-many ke model Absensi.
     */
    public function absensi()
    {
        return $this->hasMany(\App\Models\Absensi::class, 'karyawan_id');
    }

    /**
     * Mendefinisikan relasi untuk mengambil data absensi hari ini.
     */
    public function absensiHariIni()
    {
        return $this->hasOne(Absensi::class, 'karyawan_id')->whereDate('tanggal', today());
    }

    /**
     * Memeriksa apakah data karyawan ini merupakan akun Admin utama atau dilindungi.
     */
    public function isProtected(): bool
    {
        return $this->id === 1 || strtolower((string)$this->role) === 'admin' || $this->email === 'admin@example.com';
    }
}


