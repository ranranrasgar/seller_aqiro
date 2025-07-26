<?php

namespace App\Filament\Resources\PengaduanResource\Widgets;

use Carbon\Carbon;
use App\Models\Kantor;
use App\Models\Pengaduan;
use Filament\Widgets\ChartWidget;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Widgets\Concerns\CanPoll;

class GrafikPengaduanPerKantor extends ChartWidget
{
    use CanPoll;

    protected static ?string $heading = 'Grafik Pengaduan per Kantor';

    protected static ?int $sort = 4; // Optional: untuk urutan posisi widget

    public ?string $filter = 'bulan';

    public ?string $chartType = 'polarArea';

    // 👉 Ubah tinggi chart (misalnya 400px)
    protected static ?string $maxHeight = '500px';

    // 👉 Ubah lebar widget (misalnya full width)
    protected static ?string $maxWidth = 'full';


    protected function getData(): array
    {
        $kantors = Kantor::all();

        $labels = $kantors->pluck('nama')->toArray();

        $data = $kantors->map(function ($kantor) {
            $query = Pengaduan::whereHas('karyawan', function ($q) use ($kantor) {
                $q->where('id_kantor', $kantor->id);
            });

            // Terapkan filter waktu
            switch ($this->filter) {
                case 'hari':
                    $query->whereDate('created_at', Carbon::today());
                    break;
                case 'bulan':
                    $query->whereMonth('created_at', Carbon::now()->month)
                        ->whereYear('created_at', Carbon::now()->year);
                    break;
                case 'tahun':
                    $query->whereYear('created_at', Carbon::now()->year);
                    break;
                default:
                    // tidak ada filter waktu
                    break;
            }

            return $query->count();
        });

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Pengaduan',
                    'data' => $data->toArray(),
                    'backgroundColor' => $this->generateColors(count($labels)),
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return $this->chartType;
    }

    protected function getFilters(): ?array
    {
        return [
            'hari' => 'Hari Ini',
            'bulan' => 'Bulan Ini',
            'tahun' => 'Tahun Ini',
            'semua' => 'Semua Waktu',
        ];
    }


    // Untuk generate warna acak tapi konsisten
    private function generateColors($count)
    {
        $colors = [
            '#3b82f6',
            '#f97316',
            '#10b981',
            '#8b5cf6',
            '#ef4444',
            '#facc15',
            '#22d3ee',
            '#ec4899',
            '#a3e635',
            '#14b8a6'
        ];

        // Jika kantor > jumlah warna, ulangi warna
        return collect($colors)->take($count)->pad($count, $colors[0])->toArray();
    }
}
