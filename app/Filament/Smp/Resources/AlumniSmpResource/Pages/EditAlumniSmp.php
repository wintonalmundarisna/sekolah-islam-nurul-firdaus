<?php

namespace App\Filament\Smp\Resources\AlumniSmpResource\Pages;

use App\Filament\Smp\Resources\AlumniSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAlumniSmp extends EditRecord
{
    protected static string $resource = AlumniSmpResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
