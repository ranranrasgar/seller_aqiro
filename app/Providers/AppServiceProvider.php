<?php

namespace App\Providers;

use App\Models\Pengaduan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{



    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {
            $user = Auth::user();
            $defaultFoto = asset('fe/images/medium-shot-happy-man-smiling.jpg');

            $nama = 'Guest';
            $email = 'guest@example.com';
            $foto = $defaultFoto;
            $userId = null;
            $pengaduanNotif = collect(); // default empty collection

            if ($user) {
                $karyawan = $user->karyawan;

                $nama = $user->name ?? 'Guest';
                $email = $user->email ?? 'guest@example.com';
                //  $nama = $karyawan->nama ?? $user->name ?? 'Guest';
                // $email = $karyawan->email ?? $user->email ?? 'guest@example.com';
                $foto = $karyawan && $karyawan->foto
                    ? asset('storage/' . $karyawan->foto)
                    : $defaultFoto;
                $userId = $user->id;

                // Cek kalau punya karyawan dan ID valid
                if ($karyawan && $karyawan->id) {
                    $pengaduanNotif = Pengaduan::with('relasifoto')
                        ->where('id_karyawan', $karyawan->id) // <--- hanya milik user ini
                        ->whereIn('status', ['Baru', 'Proses'])
                        ->latest()
                        ->take(5)
                        ->get();
                }
            }

            // Share semua data ke view
            $view->with(compact(
                'nama',
                'email',
                'foto',
                'userId',
                'pengaduanNotif'
            ));
        });
    }
}
