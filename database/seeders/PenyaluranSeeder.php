<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Penyaluran;

class PenyaluranSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'mustahiq_id' => 21,
                'jenis_bantuan' => 'Uang Tunai',
                'jumlah_uang' => 300000,
                'jumlah_beras_kg' => 0,
                'tanggal' => now()->subDays(5),
                'bukti' => 'bukti_p1.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'mustahiq_id' => 22,
                'jenis_bantuan' => 'Beras',
                'jumlah_uang' => 0,
                'jumlah_beras_kg' => 5,
                'tanggal' => now()->subDays(4),
                'bukti' => 'bukti_p2.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'mustahiq_id' => 23,
                'jenis_bantuan' => 'Kompensasi Amil',
                'jumlah_uang' => 200000,
                'jumlah_beras_kg' => 0,
                'tanggal' => now()->subDays(3),
                'bukti' => 'bukti_p3.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'mustahiq_id' => 24,
                'jenis_bantuan' => 'Uang + Beras',
                'jumlah_uang' => 150000,
                'jumlah_beras_kg' => 2,
                'tanggal' => now()->subDays(2),
                'bukti' => 'bukti_p4.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'mustahiq_id' => 25,
                'jenis_bantuan' => 'Uang Saku Musafir',
                'jumlah_uang' => 100000,
                'jumlah_beras_kg' => 0,
                'tanggal' => now()->subDay(),
                'bukti' => 'bukti_p5.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        Penyaluran::insert($data);
    }
}
