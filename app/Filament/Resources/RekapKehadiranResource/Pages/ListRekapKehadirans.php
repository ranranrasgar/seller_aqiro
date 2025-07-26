<?php

namespace App\Filament\Resources\RekapKehadiranResource\Pages;

use App\Filament\Resources\RekapKehadiranResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRekapKehadirans extends ListRecords
{
    protected static string $resource = RekapKehadiranResource::class;

    // protected function getHeaderActions(): array
    // {
    //     return [
    //         Actions\CreateAction::make(),
    //     ];
    // }
}
