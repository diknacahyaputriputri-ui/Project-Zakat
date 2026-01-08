<?php

namespace Database\Factories;

use App\Models\Mustahiq;
use Illuminate\Database\Eloquent\Factories\Factory;

class MustahiqFactory extends Factory
{
    protected $model = Mustahiq::class;

    public function definition()
    {
        return [
            'nama' => $this->faker->name(),
            'alamat' => $this->faker->address(),
            'kategori' => $this->faker->randomElement(['Fakir','Miskin','Amil','Muallaf','Gharim']),
            'keterangan' => $this->faker->sentence(),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
