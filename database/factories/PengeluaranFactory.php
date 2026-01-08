<?php

namespace Database\Factories;

use App\Models\Pengeluaran;
use Illuminate\Database\Eloquent\Factories\Factory;

class PengeluaranFactory extends Factory
{
    protected $model = Pengeluaran::class;

    public function definition()
    {
        return [
            'tanggal' => $this->faker->dateTimeBetween('-6 months','now')->format('Y-m-d'),
            'jenis_pengeluaran' => $this->faker->randomElement(['Operasional','Sosial','Pemeliharaan','Lainnya']),
            'jumlah_uang' => $this->faker->randomFloat(2,10000,5000000),
            'keterangan' => $this->faker->optional()->sentence(),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
