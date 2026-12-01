<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Mahasiswa::count() > 0) {
            return;
        }

        Mahasiswa::create([
            'nim' => '13242520064',
            'nama' => 'M Ghiffari',
            'prodi' => 'Teknologi Informasi',
            'jenis_kelamin' => 'Laki-laki',
            'nomor_hp' => '081234567890',
            'email' => 'ghiffari@example.com',
            'alamat' => 'Kotamobagu, Sulawesi Utara',
            'foto' => null,
        ]);

        Mahasiswa::factory(9)->create();
    }
}
