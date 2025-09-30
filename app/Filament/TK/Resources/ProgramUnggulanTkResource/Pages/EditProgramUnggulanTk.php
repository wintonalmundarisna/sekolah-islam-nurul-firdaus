<?php

namespace App\Filament\TK\Resources\ProgramUnggulanTkResource\Pages;

use App\Filament\TK\Resources\ProgramUnggulanTkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProgramUnggulanTk extends EditRecord
{
    protected static string $resource = ProgramUnggulanTkResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
