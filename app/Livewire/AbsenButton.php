<?php

namespace App\Livewire;

use App\Models\Absensi;
use Livewire\Component;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class AbsenButton extends Component
{
    public $statusAbsen = 'belum_masuk';
    public $absenTerakhir;
    public $status = 'Hadir'; // default pilihan

    public function mount()
    {
        $user = Auth::user();
        $karyawan = $user->karyawan;

        if (!$karyawan) return;

        $absen = Absensi::where('id_karyawan', $karyawan->id)
            ->whereDate('tgl_masuk', Carbon::today())
            // ->latest('tgl_masuk')
            ->first();

        $this->absenTerakhir = $absen;

        if (!$absen) {
            $this->statusAbsen = 'belum_masuk';
        } elseif ($absen && $absen->status === 'h' && is_null($absen->tgl_keluar)) {
            $this->statusAbsen = 'masuk_belum_keluar';
        } else {
            $this->statusAbsen = 'sudah_absen';
        }
    }

    public function absen($status)
    {
        $karyawan = Auth::user()->karyawan;

        if (!$karyawan) {
            session()->flash('error', 'Data karyawan tidak ditemukan.');
            return;
        }

        // Cek apakah sudah absen hari ini
        $hariIni = now()->toDateString();
        $sudahAbsen = Absensi::where('id_karyawan', $karyawan->id)
            ->whereDate('tgl_masuk', $hariIni)
            ->exists();

        if ($sudahAbsen) {
            session()->flash('error', 'Anda sudah absen hari ini.');
            return;
        }

        Absensi::create([
            'id_karyawan' => $karyawan->id,
            'tgl_masuk' => now(),
            'status' => $status, // Hadir, Sakit, Izin, Alfa
        ]);

        $this->absenTerakhir = Absensi::where('id_karyawan', $karyawan->id)
            ->latest('tgl_masuk')
            ->first();
        // Tentukan status UI sesuai jenis absen
        if ($status === 'h') {
            $this->statusAbsen = 'masuk_belum_keluar'; // Tampilkan tombol keluar
        } else {
            $this->statusAbsen = 'sudah_absen'; // Langsung disable tombol
        }

        session()->flash('success', "Absen " . strtoupper($status) . " berhasil.");

        // $this->statusAbsen = 'masuk_belum_keluar';

        // session()->flash('success', "Absen $status berhasil.");
    }


    public function absenMasuk()
    {
        $user = Auth::user();
        $karyawan = $user->karyawan;

        Absensi::create([
            'id_karyawan' => $karyawan->id,
            'tgl_masuk' => Carbon::now(),
            'status' => $this->status, // Simpan status yang dipilih
        ]);

        session()->flash('success', 'Absen masuk berhasil.');
        $this->updateStatusAbsen();
        // return redirect()->route('dashboard');
    }

    public function absenKeluar()
    {
        $user = Auth::user();
        $karyawan = $user->karyawan;

        $absen = Absensi::where('id_karyawan', $karyawan->id)
            ->whereNull('tgl_keluar')
            ->latest('tgl_masuk')
            ->first();

        if ($absen) {
            $absen->update([
                'tgl_keluar' => Carbon::now(),
            ]);
            session()->flash('success', 'Absen keluar berhasil.');
        }
        $this->updateStatusAbsen();
        // return redirect()->route('dashboard');
    }

    public function updateStatusAbsen()
    {
        $user = Auth::user();
        $karyawan = $user->karyawan;

        $absen = Absensi::where('id_karyawan', $karyawan->id)
            ->whereDate('tgl_masuk', Carbon::today())
            ->latest('tgl_masuk')
            ->first();

        $this->absenTerakhir = $absen;

        if (!$absen) {
            $this->statusAbsen = 'belum_masuk';
        } elseif ($absen && $absen->status === 'h' && is_null($absen->tgl_keluar)) {
            $this->statusAbsen = 'masuk_belum_keluar';
        } else {
            $this->statusAbsen = 'sudah_absen';
        }
    }

    public function render()
    {
        return view('livewire.absen-button');
    }
}