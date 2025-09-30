<?php

namespace App\Filament\TK\Resources\RakerTkResource\Pages;

use App\Filament\TK\Resources\RakerTkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRakerTk extends EditRecord
{
    protected static string $resource = RakerTkResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
