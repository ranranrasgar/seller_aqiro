<?php

namespace App\Filament\Resources\AbsensiResource\Widgets;

use Carbon\Carbon;
use App\Models\Absensi;
use Filament\Widgets\ChartWidget;

class GrafikAbsensi extends ChartWidget
{
    protected static ?string $heading = 'Grafik Absensi';
    protected static ?int $sort = 2;
    protected function getFilters(): ?array
    {
        return [
            'today' => 'Hari Ini',
            'month' => 'Bulan Ini',
        ];
    }
    // Default: tampilkan hari ini
    protected function getFilter(): ?string
    {
        return $this->filter ?? 'month';
    }

    protected function getData(): array
    {
        $statuses = ['h', 's', 'i', 'a'];
        $labels = ['Hadir', 'Sakit', 'Izin', 'Alfa'];

        $filter = $this->getFilter();

        $counts = collect($statuses)->map(function ($status) use ($filter) {
            $query = Absensi::where('status', $status);

            if ($filter === 'today') {
                $query->whereDate('tgl_masuk', Carbon::today());
            } elseif ($filter === 'month') {
                $query->whereMonth('tgl_masuk', Carbon::now()->month)
                    ->whereYear('tgl_masuk', Carbon::now()->year);
            }

            return $query->count();
        });

        // Gabungkan deskripsi "Hadir 2 Orang | Sakit 3 Orang | ..."
        $deskripsi = collect($labels)->zip($counts)->map(function ($item) {
            return "{$item[0]} {$item[1]} Orang";
        })->implode(' | ');

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah',
                    'data' => $counts->toArray(),
                    'backgroundColor' => ['#16a34a', '#facc15', '#3b82f6', '#ef4444'],
                ],
            ],
            'labels' => $labels,
            'keterangan' => $deskripsi, // <- bisa dipakai di view
        ];
    }


    protected function getType(): string
    {
        return 'bar';
    }
}
