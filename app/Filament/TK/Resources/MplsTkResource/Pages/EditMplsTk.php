<?php

namespace App\Filament\TK\Resources\MplsTkResource\Pages;

use App\Filament\TK\Resources\MplsTkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMplsTk extends EditRecord
{
    protected static string $resource = MplsTkResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
