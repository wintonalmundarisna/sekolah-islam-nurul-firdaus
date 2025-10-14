<?php

namespace App\Filament\Smp\Resources\ProgramSemesterSmpResource\Pages;

use App\Filament\Smp\Resources\ProgramSemesterSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListProgramSemesterSmps extends ListRecords
{
    protected static string $resource = ProgramSemesterSmpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
