<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pengaduan>
 */
class PengaduanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $judulList = [
            'Lantai Licin di Area Produksi',
            'Lampu Padam di Gudang',
            'Papan Petunjuk Tidak Terbaca',
            'Kabel Terbuka di Lorong',
            'Pintu Darurat Tersumbat',
        ];

        $deskripsiList = [
            'Ditemukan lantai yang licin di area produksi bagian timur. Berpotensi menyebabkan terpeleset.',
            'Lampu di gudang utama padam sejak pagi hari, mengganggu aktivitas bongkar muat.',
            'Papan petunjuk arah di dekat pintu masuk sudah tidak terlihat jelas karena cat pudar.',
            'Terdapat kabel terbuka yang membahayakan keselamatan di lorong 3.',
            'Pintu darurat belakang tidak dapat dibuka karena terhalang barang.',
        ];

        return [
            'id_jns_pengaduan' => null, // Nanti diisi di seeder
            'id_karyawan' => null, // Nanti diisi di seeder
            'no_pengaduan' => null, // Nanti diisi di seeder
            'tgl_pengaduan' => $this->faker->dateTimeBetween('2003-12-31', 'now')->format('Y-m-d H:i:s'),
            'judul' => $this->faker->randomElement($judulList),
            'deskripsi' => $this->faker->randomElement($deskripsiList),
            'status' => 'proses',
            'is_active' => true,
        ];
    }
}
