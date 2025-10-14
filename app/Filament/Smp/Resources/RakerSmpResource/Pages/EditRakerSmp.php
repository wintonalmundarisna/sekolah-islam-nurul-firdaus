<?php

namespace App\Filament\Smp\Resources\RakerSmpResource\Pages;

use App\Filament\Smp\Resources\RakerSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRakerSmp extends EditRecord
{
    protected static string $resource = RakerSmpResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
