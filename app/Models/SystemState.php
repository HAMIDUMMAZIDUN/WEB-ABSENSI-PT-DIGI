<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemState extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terhubung dengan model ini.
     *
     * @var string
     */
    protected $table = 'system_states';

    /**
     * Kunci utama tabel.
     *
     * @var string
     */
    protected $primaryKey = 'key';
    
    /**
     * Tipe kunci utama.
     *
     * @var string
     */
    protected $keyType = 'string';

    /**
     * Menonaktifkan auto-incrementing untuk primary key.
     *
     * @var bool
     */
    public $incrementing = false;
    
    /**
     * Menonaktifkan kolom timestamp (created_at dan updated_at).
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Kolom-kolom yang boleh diisi secara massal (mass assignable).
     * Ini adalah bagian kunci untuk memperbaiki masalah Anda.
     *
     * @var array
     */
    protected $fillable = [
        'key',
        'value',
    ];
}
