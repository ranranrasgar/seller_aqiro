<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Karyawan;
use Barryvdh\DomPDF\Facade\Pdf;

class RekapKehadiranController extends Controller
{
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

        $pdf = Pdf::loadView('absensi.rekap', $data);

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

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('absensi.detail', [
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

        $absensi = $karyawan->absensi()
            ->whereBetween('tgl_masuk', [$start_date, $end_date])
            ->orderBy('tgl_masuk')
            ->get();

        return view('absensi.print', compact('karyawan', 'absensi', 'start_date', 'end_date'));
    }
}
