<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('absensi', function (Blueprint $table) {
            $table->id(); // Kolom ID primary key auto-increment
            
            // Kolom untuk foreign key ke tabel 'karyawan'
            $table->foreignId('karyawan_id')->constrained('karyawan')->onDelete('cascade');
            
            $table->date('tanggal'); // Kolom untuk menyimpan tanggal absensi
            $table->dateTime('jam_masuk')->nullable(); // Kolom untuk jam masuk, boleh kosong
            $table->dateTime('jam_pulang')->nullable(); // Kolom untuk jam pulang, boleh kosong
            $table->timestamps(); // Kolom created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensi');
    }
};