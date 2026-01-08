<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MuzakiKwitansiSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'muzaki_id' => 1,
                'kwitansi_no' => '001/MBR/1445H',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'muzaki_id' => 2,
                'kwitansi_no' => '002/MBR/1445H',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'muzaki_id' => 3,
                'kwitansi_no' => '003/MBR/1445H',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'muzaki_id' => 4,
                'kwitansi_no' => '004/MBR/1445H',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'muzaki_id' => 5,
                'kwitansi_no' => '005/MBR/1445H',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('muzaki_kwitansi')->insert($data);
    }
}
