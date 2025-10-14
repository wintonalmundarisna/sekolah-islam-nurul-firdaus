<?php

namespace App\Filament\Smp\Resources\ProgramUnggulanSmpResource\Pages;

use App\Filament\Smp\Resources\ProgramUnggulanSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProgramUnggulanSmp extends EditRecord
{
    protected static string $resource = ProgramUnggulanSmpResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
