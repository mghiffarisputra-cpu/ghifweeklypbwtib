<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
            ]
        );

        // Pastikan akun admin lama juga mendapat role admin setelah migrasi.
        if ($admin->role !== User::ROLE_ADMIN) {
            $admin->update(['role' => User::ROLE_ADMIN]);
        }

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
                'role' => User::ROLE_USER,
            ]
        );

        // Membuat berita dan artikel bertema superhero
        $this->call(BeritaSeeder::class);

        $this->call(MahasiswaSeeder::class);
    }
}
