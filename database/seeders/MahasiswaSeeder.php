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
        Mahasiswa::updateOrCreate(
            ['nim' => '13242520007'],
            [
                'name' => 'Aldo Prawiro Akbar',
                'prodi' => 'S1 Teknologi Informasi',
                'email' => 'aldo@example.com',
                'nohp' => '08123456789',
                'foto' => 'Aldo.png',
            ],
        );

        Mahasiswa::updateOrCreate(
            ['nim' => '13242520008'],
            [
                'name' => 'Budi Santoso',
                'prodi' => 'S1 Teknologi Informasi',
                'email' => 'budi.santoso@example.com',
                'nohp' => '08123456780',
                'foto' => 'Aldo.png',
            ],
        );

        Mahasiswa::updateOrCreate(
            ['nim' => '13242520009'],
            [
                'name' => 'Citra Lestari',
                'prodi' => 'S1 Teknologi Informasi',
                'email' => 'citra.lestari@example.com',
                'nohp' => '08123456781',
                'foto' => 'Aldo.png',
            ],
        );
    }
}
