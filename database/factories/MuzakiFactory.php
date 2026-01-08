<?php

namespace Database\Factories;

use App\Models\Muzaki;
use Illuminate\Database\Eloquent\Factories\Factory;

class MuzakiFactory extends Factory
{
    protected $model = Muzaki::class;

    public function definition()
    {
        return [
            'nama' => $this->faker->name(),
            'alamat' => $this->faker->address(),
            'jenis_zakat' => $this->faker->randomElement(['Zakat Mal', 'Zakat Fitrah', 'Infaq', 'Sedekah']),
            'jumlah' => $this->faker->randomFloat(2, 10, 10000),
            'tanggal' => $this->faker->dateTimeBetween('-1 year','now')->format('Y-m-d'),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
