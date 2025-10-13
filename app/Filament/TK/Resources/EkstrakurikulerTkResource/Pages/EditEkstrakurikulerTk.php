<?php

namespace App\Filament\TK\Resources\EkstrakurikulerTkResource\Pages;

use App\Filament\TK\Resources\EkstrakurikulerTkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditEkstrakurikulerTk extends EditRecord
{
    protected static string $resource = EkstrakurikulerTkResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
