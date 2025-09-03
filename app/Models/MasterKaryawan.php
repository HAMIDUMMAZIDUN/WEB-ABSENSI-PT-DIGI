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
    ];

    /**
     * Mendefinisikan relasi one-to-one ke model User.
     * Setiap record karyawan dimiliki oleh satu user.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Mendefinisikan relasi one-to-many ke model Absensi.
     */
    public function absensi()
    {
        return $this->hasMany(\App\Models\Absensi::class, 'karyawan_id');
    }
}
