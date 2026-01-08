<?php

namespace Database\Factories;

use App\Models\Beras;
use Illuminate\Database\Eloquent\Factories\Factory;

class BerasFactory extends Factory
{
    protected $model = Beras::class;

    public function definition()
    {
        $liter = $this->faker->randomFloat(2,0,200);
        $kg = round($liter * 0.75, 2);

        return [
            'tanggal' => $this->faker->dateTimeBetween('-6 months','now')->format('Y-m-d'),
            'liter' => $liter,
            'kg' => $kg,
            'keterangan' => $this->faker->optional()->sentence(),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
