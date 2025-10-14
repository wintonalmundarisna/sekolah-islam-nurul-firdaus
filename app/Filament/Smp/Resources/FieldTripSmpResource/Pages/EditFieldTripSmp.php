<?php

namespace App\Filament\Smp\Resources\FieldTripSmpResource\Pages;

use App\Filament\Smp\Resources\FieldTripSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFieldTripSmp extends EditRecord
{
    protected static string $resource = FieldTripSmpResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
