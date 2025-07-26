<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Karyawan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Karyawan>
 */
class KaryawanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nik' => $this->faker->unique()->numerify('################'),
            'nama' => $this->faker->name(),
            'email' => fake()->unique()->userName() . '@example.com',
            'no_hp' => $this->faker->phoneNumber(),
            'alamat' => $this->faker->address(),
            'tanggal_lahir' => $this->faker->date('Y-m-d', '2003-12-31'),
            'jenis_kelamin' => $this->faker->randomElement(['L', 'P']),
            'agama' => $this->faker->randomElement(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Budha']),
            'id_pendidikan' => null, // Nanti diisi di seeder

            // mana bpjs dll
            'no_bpjs_tk' => $this->faker->numerify('################'),
            'no_bpjs_kes' => $this->faker->numerify('################'),
            'no_rekening' => $this->faker->numerify('################'),
            'tanggal_masuk' => $this->faker->date('Y-m-d', '2003-12-31'),

            'foto' => null,

            'is_active' => true,
            'id_user' => null, // Nanti diisi di seeder
            'id_kantor' => null, // Nanti diisi di seeder

        ];
    }
}
