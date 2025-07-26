<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Kantor>
 */
class KantorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => $this->faker->unique()->randomElement(['Office', 'Buma', 'Sis']),
            'alamat' => $this->faker->address(),
            'kota' => $this->faker->city(),
            'no_telp' => $this->faker->phoneNumber(),
            'nama_cp' => $this->faker->name(),
            'no_telp_cp' => $this->faker->phoneNumber(),

        ];
    }
}
