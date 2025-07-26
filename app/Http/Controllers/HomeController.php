<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        // Jika role Karyawan → masuk ke frontend dashboard
        if ($user->hasRole('Karyawan')) {
            $karyawan = $user->karyawan;
            if (!$karyawan) {
                return redirect()->back()->with('error', 'Data karyawan tidak ditemukan.');
            }

            $nik = $karyawan->nik ?? '0000000000000000';
            $lastDigits = '**** **** **** ' . substr($nik, -4);
            $nama = $karyawan->nama ?? $user->name;
            $email = $karyawan->email ?? $user->email;
            $foto = $karyawan->foto
                ? asset('storage/' . $karyawan->foto)
                : asset('fe/images/medium-shot-happy-man-smiling.jpg');

            // Ambil 5 data absensi terakhir
            $absensi = $karyawan->absensi()
                ->orderBy('tgl_masuk', 'desc')
                ->limit(5)
                ->get();

            // Cek absensi hari ini
            $today = Carbon::today();
            $absenHariIni = Absensi::where('id_karyawan', $karyawan->id)
                ->whereDate('tgl_masuk', $today)
                ->first();

            // Status tombol absen
            $statusAbsen = 'belum_masuk';
            if ($absenHariIni && $absenHariIni->status === 'h' && is_null($absenHariIni->tgl_keluar)) {
                $statusAbsen = 'masuk_belum_keluar';
            } elseif ($absenHariIni && $absenHariIni->tgl_keluar) {
                $statusAbsen = 'sudah_keluar';
            }

            return view('pages.dashboard', [
                'lastDigits' => $lastDigits,
                'user' => $user,
                'karyawan' => $karyawan,
                'absensi' => $absensi,
                'nama' => $nama,
                'email' => $email,
                'foto' => $foto,
                'statusAbsen' => $statusAbsen,
                'absenHariIni' => $absenHariIni,
            ]);
        }

        // Jika Admin/Staff → masuk ke panel Filament
        if ($user->hasAnyRole(['super_admin', 'Staff', 'Admin'])) {
            return redirect()->route('filament.admin.pages.dashboard');
        }

        // Role tidak dikenali
        abort(403, 'Akses ditolak.');
    }

    public function GetPengaduan()
    {
        $userId = Auth::user()->id;
        $karyawanId = Auth::user()->karyawan->id;
        if (!$karyawanId) {
            $pengaduanList = collect(); // data kosong
        } else {
            $pengaduanList = Pengaduan::with(['karyawan', 'jenis_pengaduan', 'relasifoto'])
                ->where('id_karyawan', $karyawanId)->latest()->paginate(10);
        }
        return view('pages.pengaduan', compact('pengaduanList'));
    }

    public function GetAbsensi()
    {
        $userId = Auth::user()->id;
        $karyawanId = Auth::user()->karyawan->id;
        if (!$karyawanId) {
            $absensiList = collect(); // data kosong
        } else {
            $absensiList = Absensi::with(['karyawan'])
                ->where('id_karyawan', $karyawanId)->latest()->paginate(10);
        }
        return view('pages.absensi', compact('absensiList'));
    }
}