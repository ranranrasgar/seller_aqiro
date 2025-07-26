<?php

namespace App\Filament\Resources\KaryawanResource\Pages;

use Filament\Actions;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\KaryawanResource;

class ListKaryawans extends ListRecords
{
    protected static string $resource = KaryawanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),

            Action::make('export_all')
                ->label('Export PDF')
                ->icon('heroicon-o-arrow-down-tray')
                ->url(fn() => route('karyawan.export-pdf') . '?' . http_build_query([
                    'id_kantor' => request()->input('tableFilters.id_kantor.value') ?? null,
                    'kota'   => request()->input('tableFilters.kota.value') ?? null,
                    'jenis_kelamin'     => request()->input('tableFilters.jenis_kelamin.value') ?? null,
                ]))
                ->openUrlInNewTab(),

        ];
    }
}
