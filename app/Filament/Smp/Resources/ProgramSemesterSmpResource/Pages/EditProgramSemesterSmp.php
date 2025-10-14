<?php

namespace App\Filament\Smp\Resources\ProgramSemesterSmpResource\Pages;

use App\Filament\Smp\Resources\ProgramSemesterSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProgramSemesterSmp extends EditRecord
{
    protected static string $resource = ProgramSemesterSmpResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
