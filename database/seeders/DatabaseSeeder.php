<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Panggil KaryawanSeeder yang baru saja kita buat
        $this->call([
            KaryawanSeeder::class,
            // Anda bisa menambahkan seeder lain di sini jika ada
        ]);
    }
}
