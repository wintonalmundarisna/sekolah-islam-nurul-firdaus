<?php

namespace App\Filament\Smp\Resources\ProgramUnggulanSmpResource\Pages;

use App\Filament\Smp\Resources\ProgramUnggulanSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListProgramUnggulanSmps extends ListRecords
{
    protected static string $resource = ProgramUnggulanSmpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
