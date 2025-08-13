<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // <-- Pastikan model User diimpor
use Illuminate\Support\Facades\Hash; // <-- Impor Hash untuk enkripsi password

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Menggunakan firstOrCreate untuk menghindari duplikasi data
        // jika seeder dijalankan lebih dari sekali.
        User::firstOrCreate(
            ['email' => 'hamidabdulaziz36@gmail.com'], // Kunci unik untuk pengecekan
            [
                'name'     => 'admin',
                'username' => 'Admin',
                'password' => Hash::make('123'), // Password di-hash dengan aman
                'role'     => 'admin',
            ]
        );
    }
}