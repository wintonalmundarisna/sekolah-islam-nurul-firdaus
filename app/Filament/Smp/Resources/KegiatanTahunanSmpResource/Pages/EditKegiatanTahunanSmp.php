<?php

namespace App\Filament\Smp\Resources\KegiatanTahunanSmpResource\Pages;

use App\Filament\Smp\Resources\KegiatanTahunanSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKegiatanTahunanSmp extends EditRecord
{
    protected static string $resource = KegiatanTahunanSmpResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
