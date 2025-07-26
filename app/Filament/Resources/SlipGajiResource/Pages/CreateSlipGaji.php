<?php

namespace App\Filament\Resources\SlipGajiResource\Pages;

use App\Filament\Resources\SlipGajiResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateSlipGaji extends CreateRecord
{
    protected static string $resource = SlipGajiResource::class;
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
