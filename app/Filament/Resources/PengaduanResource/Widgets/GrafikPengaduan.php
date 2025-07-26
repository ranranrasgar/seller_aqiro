<?php

namespace App\Filament\Resources\PengaduanResource\Widgets;

use App\Models\Pengaduan;
use App\Models\PengaduanJenis;
use Filament\Widgets\ChartWidget;
use CanPoll;

class GrafikPengaduan extends ChartWidget
{


    protected static ?string $heading = 'Pelaporan Per Jenis';
    protected static ?int $sort = 3;
    protected static ?string $pollingInterval = null; // bisa diaktifkan jika ingin auto-refresh

    public ?string $filter = 'today'; // default
    protected function getFilters(): ?array
    {
        return [
            'today' => 'Hari Ini',
            'this_month' => 'Bulan Ini',
        ];
    }

    protected function getData(): array
    {
        $jenis = PengaduanJenis::pluck('nama', 'id');

        // Ambil waktu berdasarkan filter
        $query = Pengaduan::query();
        if ($this->filter === 'today') {
            $query->whereDate('created_at', today());
        } elseif ($this->filter === 'this_month') {
            $query->whereMonth('created_at', today()->month)
                ->whereYear('created_at', today()->year);
        }

        // Hitung jumlah per jenis pengaduan
        $data = $jenis->map(function ($nama, $id) use ($query) {
            return (clone $query)->where('id_jns_pengaduan', $id)->count();
        });

        // Generate warna acak per bar
        $colors = collect($jenis)->map(function () {
            return sprintf('#%06X', mt_rand(0, 0xFFFFFF));
        })->values()->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Pengaduan',
                    'data' => $data->values()->toArray(),
                    'backgroundColor' => $colors,
                ],
            ],
            'labels' => $jenis->values()->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
