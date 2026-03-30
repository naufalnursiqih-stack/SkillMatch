<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Jalankan Seeder pendukung (Skill, Interest, Badge)
        $this->call([
            InterestSeeder::class,
            BadgeSeeder::class,
        ]);

        // 2. Buat User Test dengan data lengkap agar tidak error NIM
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'nim' => '12345678',
            'prodi' => 'Teknik Informatika',
        ]);
    }
}
