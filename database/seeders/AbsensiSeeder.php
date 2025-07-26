<?php

namespace Database\Seeders;

use App\Models\Absensi;
use App\Models\Karyawan;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class AbsensiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pastikan ada minimal 1 karyawan
        $karyawans = Karyawan::all();

        if ($karyawans->isEmpty()) {
            $this->command->warn('Tidak ada karyawan. Jalankan seeder karyawan dulu.');
            return;
        }

        // Buat 10 absensi acak untuk karyawan tersebut

        foreach ($karyawans as $karyawan) {
            for ($i = 1; $i <= 10; $i++) {
                Absensi::factory()->create([
                    'id_karyawan' => $karyawan->id,
                    'tgl_masuk' => now()->subDays(10 - $i),
                ]);
            }
        }
    }
}
