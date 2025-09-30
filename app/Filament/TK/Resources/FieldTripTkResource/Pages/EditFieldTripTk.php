<?php

namespace App\Filament\TK\Resources\FieldTripTkResource\Pages;

use App\Filament\TK\Resources\FieldTripTkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFieldTripTk extends EditRecord
{
    protected static string $resource = FieldTripTkResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
