<?php

namespace App\Filament\TK\Resources\KurbanTkResource\Pages;

use App\Filament\TK\Resources\KurbanTkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKurbanTk extends EditRecord
{
    protected static string $resource = KurbanTkResource::class;

     protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
