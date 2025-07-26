<?php

namespace App\Filament\Resources\AbsensiResource\Pages;

use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\AbsensiResource;
use Illuminate\Support\Facades\URL;

class ListAbsensis extends ListRecords
{
    protected static string $resource = AbsensiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export_all')
                ->label('Export PDF')
                ->icon('heroicon-o-arrow-down-tray')
                ->requiresConfirmation()
                ->modalHeading('Yakin ingin export data absensi?')
                ->modalDescription('Data yang diexport akan berdasarkan filter periode dan status yang dipilih.')
                ->modalSubmitActionLabel('Ya')
                ->modalCancelActionLabel('Tidak')
                ->action(function () {
                    $filters = $this->tableFilters;

                    $params = [
                        'start_date' => $filters['periode']['start_date'] ?? now()->startOfMonth()->toDateString(),
                        'end_date'   => $filters['periode']['end_date'] ?? now()->endOfMonth()->toDateString(),
                        'status'     => $filters['status']['value'] ?? null,
                        'kantor'     => $filters['kantor']['value'] ?? null,
                        'karyawan'     => $filters['karyawan']['value'] ?? null,
                    ];


                    $query = array_filter($params);

                    $url = \URL::route('absensi.export.all', $query);

                    return redirect()->away($url);
                })
                ->openUrlInNewTab(),
        ];
    }


    // protected function getHeaderActions(): array
    // {
    //     return [
    //         Actions\CreateAction::make(),
    //     ];
    // }


}
