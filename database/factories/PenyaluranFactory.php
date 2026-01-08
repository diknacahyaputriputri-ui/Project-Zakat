<?php

namespace Database\Factories;

use App\Models\Penyaluran;
use Illuminate\Database\Eloquent\Factories\Factory;

class PenyaluranFactory extends Factory
{
    protected $model = Penyaluran::class;

    public function definition()
    {
        return [
            'tanggal' => $this->faker->dateTimeBetween('-6 months','now')->format('Y-m-d'),
            'jenis' => $this->faker->randomElement(['Uang','Beras','Paket Sembako']),
            'penerima' => $this->faker->name(),
            'jumlah_uang' => $this->faker->randomFloat(2,0,2000000),
            'jumlah_beras_kg' => $this->faker->randomFloat(2,0,100),
            'keterangan' => $this->faker->optional()->sentence(),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
