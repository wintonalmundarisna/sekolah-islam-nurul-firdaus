<?php

namespace App\Filament\TK\Resources\ParentingTkResource\Pages;

use App\Filament\TK\Resources\ParentingTkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditParentingTk extends EditRecord
{
    protected static string $resource = ParentingTkResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
