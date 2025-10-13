<?php

namespace App\Filament\Smp\Resources\WorkshopSmpResource\Pages;

use App\Filament\Smp\Resources\WorkshopSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditWorkshopSmp extends EditRecord
{
    protected static string $resource = WorkshopSmpResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
