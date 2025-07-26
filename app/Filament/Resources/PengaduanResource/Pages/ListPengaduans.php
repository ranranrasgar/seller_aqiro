<?php

namespace App\Filament\Resources\PengaduanResource\Pages;

use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\PengaduanResource;
use Illuminate\Support\Facades\URL;


class ListPengaduans extends ListRecords
{
    protected static string $resource = PengaduanResource::class;

    protected function getHeaderActions(): array
    {
        // $filters = request()->query('tableFilters', []);

        return [
            Actions\CreateAction::make()
                ->label('Tambah Data'),

            Actions\Action::make('exportPdf')
                ->label('Export PDF')
                ->icon('heroicon-o-arrow-down-tray')
                ->requiresConfirmation()
                ->modalHeading('Yakin ingin export data?')
                ->modalDescription('Data yang diexport akan berdasarkan filter yang sudah dipilih.')
                ->modalSubmitActionLabel('Ya')
                ->modalCancelActionLabel('Tidak')
                ->disabledForm()
                ->color('primary')

                ->action(function () {
                    $filters = $this->tableFilters;

                    $params = [
                        'start_date' => $filters['periode']['start_date'] ?? null,
                        'end_date' => $filters['periode']['end_date'] ?? null,
                        'jenis_pengaduan' => $filters['jenis_pengaduan']['value'] ?? null,
                        'karyawan' => $filters['karyawan']['value'] ?? null,
                        'kota' => $filters['kota']['value'] ?? null,
                        'kantor' => $filters['kantor']['value'] ?? null,
                    ];

                    $query = array_filter($params);

                    $url = \URL::route('pelaporan.export.all', $query);

                    return redirect()->away($url);
                })
                ->openUrlInNewTab(),
        ];
    }
}
