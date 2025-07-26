<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StatusPernikahan>
 */
class StatusPernikahanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => $this->faker->unique()->randomElement([
                'TK/1',
                'TK/0',
                'K/0',
                'K/1',
                'K/2',
                'K/3',
            ]),
        ];
    }
}
