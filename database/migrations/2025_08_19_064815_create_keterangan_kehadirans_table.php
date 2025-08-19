<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keterangan_kehadirans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('karyawan_id'); 
            $table->date('tanggal');
            $table->enum('status', ['Izin', 'Sakit', 'Cuti']);
            $table->text('keterangan')->nullable();
            $table->timestamps();
            $table->foreign('karyawan_id')->references('id')->on('master_karyawan')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keterangan_kehadirans');
    }
};