<?php

namespace App\Filament\Resources\KaryawanResource\Pages;

use Filament\Actions;
use Illuminate\Database\QueryException;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\KaryawanResource;

class CreateKaryawan extends CreateRecord
{
    protected static string $resource = KaryawanResource::class;



    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
