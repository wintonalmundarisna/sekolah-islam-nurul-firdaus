<?php

namespace App\Filament\TK\Resources\ProgramSemesterTkResource\Pages;

use App\Filament\TK\Resources\ProgramSemesterTkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProgramSemesterTk extends EditRecord
{
    protected static string $resource = ProgramSemesterTkResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
