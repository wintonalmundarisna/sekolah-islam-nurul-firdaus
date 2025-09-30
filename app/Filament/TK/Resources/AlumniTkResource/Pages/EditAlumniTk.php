<?php

namespace App\Filament\TK\Resources\AlumniTkResource\Pages;

use App\Filament\TK\Resources\AlumniTkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAlumniTk extends EditRecord
{
    protected static string $resource = AlumniTkResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
