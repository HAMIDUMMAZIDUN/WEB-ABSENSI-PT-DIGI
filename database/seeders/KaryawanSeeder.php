<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\MasterKaryawan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class KaryawanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Membuat User Admin
        $adminUser = User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'role' => 'admin', // TAMBAHKAN INI
            'email_verified_at' => now(),
            'password' => Hash::make('password'), // Ganti password ini
            'remember_token' => Str::random(10),
        ]);

        MasterKaryawan::create([
            'id' => $adminUser->id,
            'nama_karyawan' => 'Admin Utama',
            'email' => 'admin@example.com',
            'nik' => '1234567890123456',
            'kontak' => '081234567890',
            'alamat' => 'Kantor Pusat',
            'bagian' => 'IT',
            'role' => 'admin',
            'tanggal_bergabung' => '2020-01-01',
            'status' => 'aktif',
            'nomor_kartu' => 'ADMIN001',
            'dept_colour' => '#6B7280',
        ]);

        // 2. Membuat Karyawan Contoh 1
        $karyawanUser1 = User::create([
            'name' => 'Budi Santoso',
            'username' => 'budi.s',
            'email' => 'budi.s@example.com',
            'role' => 'karyawan', // TAMBAHKAN INI
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
        ]);

        MasterKaryawan::create([
            'id' => $karyawanUser1->id,
            'nama_karyawan' => 'Budi Santoso',
            'email' => 'budi.s@example.com',
            'nik' => '1122334455667788',
            'kontak' => '087811112222',
            'alamat' => 'Jalan Merdeka 1',
            'bagian' => 'Marketing',
            'role' => 'karyawan',
            'tanggal_bergabung' => '2022-05-10',
            'status' => 'aktif',
            'nomor_kartu' => 'MARKET001',
            'dept_colour' => '#22C55E',
        ]);

        // 3. Membuat Karyawan Contoh 2
        $karyawanUser2 = User::create([
            'name' => 'Citra Lestari',
            'username' => 'citra.l',
            'email' => 'citra.l@example.com',
            'role' => 'karyawan', // TAMBAHKAN INI
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
        ]);

        MasterKaryawan::create([
            'id' => $karyawanUser2->id,
            'nama_karyawan' => 'Citra Lestari',
            'email' => 'citra.l@example.com',
            'nik' => '9988776655443322',
            'kontak' => '081533334444',
            'alamat' => 'Jalan Pahlawan 2',
            'bagian' => 'Engineering',
            'role' => 'karyawan',
            'tanggal_bergabung' => '2021-11-20',
            'status' => 'aktif',
            'nomor_kartu' => 'ENG001',
            'dept_colour' => '#EF4444',
        ]);
    }
}

