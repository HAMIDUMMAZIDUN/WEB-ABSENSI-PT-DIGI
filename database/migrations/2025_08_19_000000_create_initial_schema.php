<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. TABEL USERS (Digabung dengan kolom attendance_status)
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('foto')->nullable();
            $table->json('settings')->nullable();
            $table->string('username')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('role');
            $table->string('otp_code')->nullable();
            $table->timestamp('otp_expires_at')->nullable();
            $table->rememberToken();
            // Kolom dari migrasi lain ditambahkan di sini
            $table->tinyInteger('attendance_status')->unsigned()->nullable()->comment('1: Masuk, 2: Istirahat, 3: Kembali, 4: Pulang');
            $table->timestamps();
        });

        // 2. TABEL BAWAAN LARAVEL
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
        
        Schema::create('personal_access_tokens', function (Blueprint $table) {
            $table->id();
            $table->morphs('tokenable');
            $table->text('name');
            $table->string('token', 64)->unique();
            $table->text('abilities')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable()->index();
            $table->timestamps();
        });

        // 3. TABEL CACHE, JOBS, FAILED JOBS
        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->integer('expiration');
        });

        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->string('owner');
            $table->integer('expiration');
        });

        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->string('queue')->index();
            $table->longText('payload');
            $table->unsignedTinyInteger('attempts');
            $table->unsignedInteger('reserved_at')->nullable();
            $table->unsignedInteger('available_at');
            $table->unsignedInteger('created_at');
        });

        Schema::create('job_batches', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('name');
            $table->integer('total_jobs');
            $table->integer('pending_jobs');
            $table->integer('failed_jobs');
            $table->longText('failed_job_ids');
            $table->mediumText('options')->nullable();
            $table->integer('cancelled_at')->nullable();
            $table->integer('created_at');
            $table->integer('finished_at')->nullable();
        });

        Schema::create('failed_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->text('connection');
            $table->text('queue');
            $table->longText('payload');
            $table->longText('exception');
            $table->timestamp('failed_at')->useCurrent();
        });

        // 4. TABEL MASTER KARYAWAN & EMPLOYEES (DIPERBAIKI)
        Schema::create('master_karyawan', function (Blueprint $table) {
            // Kunci utama yang juga merupakan foreign key ke tabel users
            $table->unsignedBigInteger('id')->primary();
            $table->foreign('id')->references('id')->on('users')->onDelete('cascade');

            $table->string('foto')->nullable();
            $table->string('nik')->unique();
            $table->string('nama_karyawan');
            $table->string('email')->unique();
            $table->string('bagian');
            $table->string('role'); // Diubah dari enum ke string agar cocok dengan seeder
            $table->string('status'); // Diubah dari enum ke string agar cocok dengan seeder
            $table->date('tanggal_bergabung');
            $table->text('alamat')->nullable();
            $table->string('kontak');
            
            // --- Kolom yang hilang ditambahkan di sini ---
            $table->string('nomor_kartu', 50)->unique();
            $table->string('dept_colour', 7)->nullable();

            $table->timestamps();
        });

        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('nip')->unique();
            $table->string('name');
            $table->string('position');
            $table->string('department');
            $table->string('rfid_uid')->unique();
            $table->string('photo_path')->nullable();
            $table->timestamps();
        });

        // 5. TABEL TRANSAKSIONAL (tergantung pada tabel master)
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->timestamp('scan_time');
            $table->enum('status', ['Masuk', 'Pulang']);
            $table->timestamps();
        });
        
        // Tabel absensi diperbarui dengan struktur yang lebih lengkap
        Schema::create('absensis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->constrained('master_karyawan')->onDelete('cascade');
            $table->date('tanggal');
            $table->timestamp('jam_masuk')->nullable();
            $table->timestamp('jam_istirahat')->nullable();
            $table->timestamp('jam_kembali')->nullable();
            $table->timestamp('jam_pulang')->nullable();
            $table->timestamps();
        });

        Schema::create('keterangan_kehadirans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->constrained('master_karyawan')->onDelete('cascade');
            $table->date('tanggal');
            $table->enum('status', ['Izin', 'Sakit', 'Cuti']);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Hapus dalam urutan terbalik untuk menghindari error foreign key
        Schema::dropIfExists('keterangan_kehadirans');
        Schema::dropIfExists('absensis'); // Diperbarui
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('employees');
        Schema::dropIfExists('master_karyawan');
        Schema::dropIfExists('failed_jobs');
        Schema::dropIfExists('job_batches');
        Schema::dropIfExists('jobs');
        Schema::dropIfExists('cache_locks');
        Schema::dropIfExists('cache');
        Schema::dropIfExists('personal_access_tokens');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};

