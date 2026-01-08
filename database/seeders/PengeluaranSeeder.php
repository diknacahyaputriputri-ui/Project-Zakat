<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PengeluaranSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama_pengeluaran' => 'Pembelian Perlengkapan Kebersihan',
                'jumlah' => 350000,
                'tanggal' => '2025-01-12',
                'keterangan' => 'Sapu, pel, cairan pembersih masjid',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_pengeluaran' => 'Santunan Dhuafa',
                'jumlah' => 1500000,
                'tanggal' => '2025-02-04',
                'keterangan' => 'Penyaluran bantuan kepada 10 keluarga dhuafa',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_pengeluaran' => 'Konsumsi Kegiatan Ramadhan',
                'jumlah' => 750000,
                'tanggal' => '2025-03-15',
                'keterangan' => 'Pembelian takjil untuk jamaah Ramadhan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_pengeluaran' => 'Perbaikan Lampu Masjid',
                'jumlah' => 480000,
                'tanggal' => '2025-04-08',
                'keterangan' => 'Penggantian 6 lampu LED penerangan masjid',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_pengeluaran' => 'Pembelian Paket Sembako',
                'jumlah' => 2000000,
                'tanggal' => '2025-04-25',
                'keterangan' => 'Bantuan sembako untuk warga tidak mampu',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('pengeluaran')->insert($data);
    }
}
