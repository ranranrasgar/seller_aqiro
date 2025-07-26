<?php

namespace App\Filament\Resources\StatusPernikahanResource\Pages;

use App\Filament\Resources\StatusPernikahanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditStatusPernikahan extends EditRecord
{
    protected static string $resource = StatusPernikahanResource::class;
    // kembali ke index setelah input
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
