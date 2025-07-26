<?php

namespace Database\Factories;

use App\Models\Absensi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Absensi>
 */
class AbsensiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Absensi::class;

    public function definition(): array
    {
        return [
            'id_karyawan' => null, // diisi nanti di seeder
            'tgl_masuk' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'tgl_keluar' => null,
            'status' => $this->faker->randomElement(['h', 'i', 'a', 's']),
            'keterangan' => $this->faker->sentence(),
        ];
    }
}
