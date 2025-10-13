<?php

namespace App\Filament\Smp\Resources\KurbanSmpResource\Pages;

use App\Filament\Smp\Resources\KurbanSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKurbanSmp extends EditRecord
{
    protected static string $resource = KurbanSmpResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
