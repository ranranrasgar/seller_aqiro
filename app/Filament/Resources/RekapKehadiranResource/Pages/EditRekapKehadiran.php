<?php

namespace App\Filament\Resources\RekapKehadiranResource\Pages;

use App\Filament\Resources\RekapKehadiranResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRekapKehadiran extends EditRecord
{
    protected static string $resource = RekapKehadiranResource::class;
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }


    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
