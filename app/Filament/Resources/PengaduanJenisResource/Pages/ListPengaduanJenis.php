<?php

namespace App\Filament\Resources\PengaduanJenisResource\Pages;

use App\Filament\Resources\PengaduanJenisResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPengaduanJenis extends ListRecords
{
    protected static string $resource = PengaduanJenisResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah Data'),
        ];
    }
}
