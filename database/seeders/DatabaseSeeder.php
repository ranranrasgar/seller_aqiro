<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Kantor;
use App\Models\Pengaduan;
use App\Models\Pendidikan;
use App\Models\JenisPengaduan;
use App\Models\PengaduanJenis;
use Illuminate\Database\Seeder;
use App\Models\StatusPernikahan;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat 10 Kantor dulu
        $kantors = Kantor::factory()->count(3)->create();
        $pendidikans = Pendidikan::factory()->count(10)->create();
        $statusPernikahans = StatusPernikahan::factory()->count(6)->create();

        // Buat 1000 User dulu
        $users = \App\Models\User::factory()->count(10)->create();

        // Buat Karyawan dari User yang sudah ada
        $users->each(function ($user) use ($kantors, $statusPernikahans, $pendidikans) {
            \App\Models\Karyawan::factory()->create([
                'id_user' => $user->id,
                'nama' => $user->name,
                'email' => $user->email,
                'id_kantor' => $kantors->random()->id,
                'id_status_pernikahan' => $statusPernikahans->random()->id,
                'id_pendidikan' => $pendidikans->random()->id,

            ]);
        });

        $pengaduanjenis = PengaduanJenis::factory()->count(2)->create();

        $allKaryawans = \App\Models\Karyawan::all();

        $pengaduans = Pengaduan::factory()
            ->count(100)
            ->make()
            ->each(function ($pengaduan, $index) use ($pengaduanjenis, $allKaryawans) {
                $pengaduan->id_jns_pengaduan = $pengaduanjenis->random()->id;
                $pengaduan->id_karyawan = $allKaryawans->random()->id;
                $pengaduan->no_pengaduan = 'P-' . now()->format('dmY') . '-' . str_pad($index + 1, 4, '0', STR_PAD_LEFT);
                $pengaduan->save();
            });

        // Tambah Admin Manual
        \App\Models\User::factory()->create([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('password'),
        ]);

        $this->call([
            AbsensiSeeder::class,
        ]);
    }
}
