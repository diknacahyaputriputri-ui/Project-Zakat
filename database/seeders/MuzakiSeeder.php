<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Muzaki;

class MuzakiSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama' => 'Ahmad Fauzi',
                'alamat' => 'Jl. Melati No. 10',
                'jenis_zakat' => 'Fitrah',
                'jumlah_uang' => 500000,
                'jumlah_beras_liter' => 5,
                'tanggal' => now()->subDays(5),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Siti Rahmawati',
                'alamat' => 'Jl. Cendana No. 22',
                'jenis_zakat' => 'Mal',
                'jumlah_uang' => 300000,
                'jumlah_beras_liter' => 0,
                'tanggal' => now()->subDays(4),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Muhammad Akbar',
                'alamat' => 'Perum Bumi Asri Blok C-12',
                'jenis_zakat' => 'fitrah',
                'jumlah_uang' => 0,
                'jumlah_beras_liter' => 7,
                'tanggal' => now()->subDays(3),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Nur Aisyah',
                'alamat' => 'Jl. Dahlia No. 5',
                'jenis_zakat' => 'Infak',
                'jumlah_uang' => 450000,
                'jumlah_beras_liter' => 0,
                'tanggal' => now()->subDays(2),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Haris Santoso',
                'alamat' => 'Jl. Diponegoro No. 41',
                'jenis_zakat' => 'Sedekah',
                'jumlah_uang' => 600000,
                'jumlah_beras_liter' => 0,
                'tanggal' => now()->subDay(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        Muzaki::insert($data);
    }
}
