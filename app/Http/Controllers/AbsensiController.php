<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    public function index()
    {
        $userId = Auth::user()->id;
        $karyawanId = Auth::user()->karyawan->id;
        if (!$karyawanId) {
            $absensiList = collect(); // data kosong
        } else {
            $absensiList = Absensi::with(['karyawan'])
                ->where('id_karyawan', $karyawanId)->latest()->paginate(10);
        }
        return view('pages.absensi.index', compact('absensiList'));
    }

    public function absenKeluar()
    {
        $user = Auth::user();
        $karyawan = $user->karyawan;

        if (!$karyawan) {
            return back()->with('error', 'Data karyawan tidak ditemukan.');
        }

        $today = now()->format('Y-m-d');

        $absenHariIni = Absensi::where('id_karyawan', $karyawan->id)
            ->whereDate('tgl_masuk', $today)
            ->first();

        if (!$absenHariIni) {
            return back()->with('error', 'Anda belum melakukan absen masuk hari ini.');
        }

        if ($absenHariIni->tgl_keluar) {
            return back()->with('info', 'Anda sudah melakukan absen keluar hari ini.');
        }

        $absenHariIni->update([
            'tgl_keluar' => now(),
            'keterangan' => 'Absen Keluar',
        ]);

        return back()->with('success', 'Absen keluar berhasil.');
    }

    public function exportRekap(Karyawan $karyawan, Request $request)
    {
        // Ambil data absensi
        $absensi = $karyawan->absensi;

        // Hitung kehadiran
        $hadir = $absensi->where('status', 'h')->count();
        $izin = $absensi->where('status', 'i')->count();
        $alfa = $absensi->where('status', 'a')->count();
        $sakit = $absensi->where('status', 's')->count();

        $data = [
            'karyawan' => $karyawan,
            'hadir' => $hadir,
            'izin' => $izin,
            'alfa' => $alfa,
            'sakit' => $sakit,
        ];

        $pdf = Pdf::loadView('pages.absensi.print.rekap', $data);

        return $pdf->download('Rekap-Kehadiran-' . $karyawan->nama . '.pdf');
    }

    public function exportDetail(Karyawan $karyawan, Request $request)
    {
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        // Ambil data absensi sesuai periode
        $absensi = $karyawan->absensi()
            ->whereBetween('tgl_masuk', [$startDate, $endDate])
            ->orderBy('tgl_masuk', 'asc')
            ->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pages.absensi.print.detail', [
            'karyawan' => $karyawan,
            'absensi' => $absensi,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]);

        return $pdf->download('Detail-Kehadiran-' . $karyawan->nama . '.pdf');
    }

    public function print(Request $request, Karyawan $karyawan)
    {
        $start_date = $request->query('start_date');
        $end_date = $request->query('end_date');
        // dd($start_date, $end_date);
        // exit;

        $absensi = $karyawan->absensi()
            ->whereBetween('tgl_masuk', [$start_date, $end_date])
            ->orderBy('tgl_masuk')
            ->get();

        return view('pages.absensi.print.print', compact('karyawan', 'absensi', 'start_date', 'end_date'));
    }

    public function exportAll(Request $request)
    {
        $start_date = $request->query('start_date');
        $end_date = $request->query('end_date');
        $kantor = $request->query('kantor');
        $status = $request->query('status');
        $karyawan = $request->query('karyawan');
        // dd($startDate, $endDate, $kantor, $status, $karyawan);
        // exit;
        // Mulai query dengan eager load relasi karyawan
        $query = Absensi::with('karyawan.kantor');

        // Filter: Tanggal
        if ($start_date && $end_date) {
            $query->whereBetween('tgl_masuk', [$start_date, $end_date]);
        }

        // Filter: Kantor (via relasi karyawan → kantor)
        if ($kantor) {
            $query->whereHas('karyawan.kantor', function ($q) use ($kantor) {
                $q->where('nama', $kantor);
            });
        }

        // Filter: Karyawan
        if ($karyawan) {
            $query->whereHas('karyawan', function ($q) use ($karyawan) {
                $q->where('nama', $karyawan);
            });
        }


        // Filter: Status
        if ($status) {
            $query->where('status', $status);
        }

        // Eksekusi query
        $absensi = $query
            ->orderBy('tgl_masuk', 'asc')
            // ->take(30) // opsional, bisa dihapus kalau tidak ingin limit
            ->get();

        // Generate PDF
        $pdf = Pdf::loadView('pages.absensi.print.rekap-all', [
            'absensi' => $absensi,
            'start_date' => $start_date,
            'end_date' => $end_date,
        ]);

        return $pdf->download('rekap-absensi-semua.pdf');
    }
}
