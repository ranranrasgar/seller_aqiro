<?php

namespace App\Filament\Resources\RekapKehadiranResource\Pages;

use App\Filament\Resources\RekapKehadiranResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateRekapKehadiran extends CreateRecord
{
    protected static string $resource = RekapKehadiranResource::class;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
