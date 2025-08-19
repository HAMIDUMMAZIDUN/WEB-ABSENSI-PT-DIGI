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
        User::firstOrCreate(
            ['email' => 'hamidabdulaziz36@gmail.com'], 
            [
                'name'     => 'admin',
                'username' => 'Admin',
                'password' => Hash::make('123'),
                'role'     => 'admin',
            ]
        );
    }
}