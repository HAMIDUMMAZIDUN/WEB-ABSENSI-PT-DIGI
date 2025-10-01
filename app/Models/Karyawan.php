<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Karyawan extends Model
{
    use HasFactory;

    protected $table = 'master_karyawan';
    protected $guarded = [];
    public function absensiHariIni()
    {
        return $this->hasOne(Absensi::class)->whereDate('tanggal', Carbon::today());
    }
    public function absensi()
    {
        return $this->hasMany(Absensi::class);
    }
}