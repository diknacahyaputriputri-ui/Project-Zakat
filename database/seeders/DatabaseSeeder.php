<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Urutan seeding supaya data terkait masuk wajar
        $this->call([
            MuzakiSeeder::class,
            MustahiqSeeder::class,
            UserSeeder::class,
            PenyaluranSeeder::class,
            MuzakiKwitansiSeeder::class,
            PengeluaranSeeder::class,
        ]);
    }
}
