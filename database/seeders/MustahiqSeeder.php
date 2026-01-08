<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mustahiq;

class MustahiqSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama' => 'Hasan Basri',
                'kategori' => 'Fakir',
                'alamat' => 'Jl. Kenanga No. 3',
                'keterangan' => 'Tidak memiliki penghasilan tetap, butuh bantuan rutin.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Maryam Abdullah',
                'kategori' => 'Miskin',
                'alamat' => 'Jl. HOS Cokroaminoto No. 12',
                'keterangan' => 'Penghasilan tidak mencukupi untuk kebutuhan harian.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Rizal Ramadhan',
                'kategori' => 'Amilin',
                'alamat' => 'Kompleks Pelita Indah',
                'keterangan' => 'Petugas amil zakat di masjid, menerima kompensasi.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Cici Nurhayati',
                'kategori' => 'Fakir',
                'alamat' => 'Jl. Manggis No. 55',
                'keterangan' => 'Memiliki hutang harian dan kesulitan melunasi.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Dedi Mulyana',
                'kategori' => 'Muallaf',
                'alamat' => 'Terminal Daya',
                'keterangan' => 'Musafir yang kehabisan bekal dalam perjalanan.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        Mustahiq::insert($data);
    }
}
