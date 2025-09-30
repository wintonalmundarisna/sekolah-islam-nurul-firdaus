<?php

namespace App\Filament\TK\Resources\WorkshopTkResource\Pages;

use App\Filament\TK\Resources\WorkshopTkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditWorkshopTk extends EditRecord
{
    protected static string $resource = WorkshopTkResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
