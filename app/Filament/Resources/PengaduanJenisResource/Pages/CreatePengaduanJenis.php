<?php

namespace App\Filament\Resources\PengaduanJenisResource\Pages;

use App\Filament\Resources\PengaduanJenisResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreatePengaduanJenis extends CreateRecord
{
    protected static string $resource = PengaduanJenisResource::class;
    // kembali ke index setelah input
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
