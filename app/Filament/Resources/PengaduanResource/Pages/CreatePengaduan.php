<?php

namespace App\Filament\Resources\PengaduanResource\Pages;

use App\Filament\Resources\PengaduanResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreatePengaduan extends CreateRecord
{
    protected static string $resource = PengaduanResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['tgl_pengaduan'] = now();

        $tanggal = now()->format('dmY');
        $count = \App\Models\Pengaduan::whereDate('created_at', now())->count() + 1;
        $nomorUrut = str_pad($count, 4, '0', STR_PAD_LEFT);

        $data['no_pengaduan'] = 'P-' . $tanggal . '-' . $nomorUrut;

        return $data;
    }

    protected function getListeners(): array
    {
        return array_merge(parent::getListeners(), [
            'setLocation' => 'updateLocation',
        ]);
    }

    public function updateLocation($lat, $lng): void
    {
        $this->form->fill([
            'latitude' => $lat,
            'longitude' => $lng,
        ]);
    }

    // kembali ke index setelah input
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
