<?php

namespace Database\Factories;

use App\Models\Rekap;
use Illuminate\Database\Eloquent\Factories\Factory;

class RekapFactory extends Factory
{
    protected $model = Rekap::class;

    public function definition()
    {
        return [
            'tanggal' => $this->faker->dateTimeBetween('-6 months','now')->format('Y-m-d'),
            'total_muzaki' => $this->faker->numberBetween(0,50),
            'total_zakat_uang' => $this->faker->randomFloat(2,0,2000000),
            'total_beras_liter' => $this->faker->randomFloat(2,0,200),
            'keterangan' => $this->faker->optional()->sentence(),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
