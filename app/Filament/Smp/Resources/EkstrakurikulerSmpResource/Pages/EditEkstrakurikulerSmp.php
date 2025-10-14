<?php

namespace App\Filament\Smp\Resources\EkstrakurikulerSmpResource\Pages;

use App\Filament\Smp\Resources\EkstrakurikulerSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditEkstrakurikulerSmp extends EditRecord
{
    protected static string $resource = EkstrakurikulerSmpResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
