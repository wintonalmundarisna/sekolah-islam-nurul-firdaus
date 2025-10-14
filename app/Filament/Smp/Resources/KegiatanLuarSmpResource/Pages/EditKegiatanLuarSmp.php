<?php

namespace App\Filament\Smp\Resources\KegiatanLuarSmpResource\Pages;

use App\Filament\Smp\Resources\KegiatanLuarSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKegiatanLuarSmp extends EditRecord
{
    protected static string $resource = KegiatanLuarSmpResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
