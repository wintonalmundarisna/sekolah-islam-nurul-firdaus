<?php

namespace App\Filament\Smp\Resources\PerkajumPersariSmpResource\Pages;

use App\Filament\Smp\Resources\PerkajumPersariSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPerkajumPersariSmp extends EditRecord
{
    protected static string $resource = PerkajumPersariSmpResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
