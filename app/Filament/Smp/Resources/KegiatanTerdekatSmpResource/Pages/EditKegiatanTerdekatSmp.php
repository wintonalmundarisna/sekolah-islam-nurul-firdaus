<?php

namespace App\Filament\Smp\Resources\KegiatanTerdekatSmpResource\Pages;

use App\Filament\Smp\Resources\KegiatanTerdekatSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKegiatanTerdekatSmp extends EditRecord
{
    protected static string $resource = KegiatanTerdekatSmpResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
