<?php

namespace App\Filament\TK\Resources\PerkajumPersariTkResource\Pages;

use App\Filament\TK\Resources\PerkajumPersariTkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPerkajumPersariTk extends EditRecord
{
    protected static string $resource = PerkajumPersariTkResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
