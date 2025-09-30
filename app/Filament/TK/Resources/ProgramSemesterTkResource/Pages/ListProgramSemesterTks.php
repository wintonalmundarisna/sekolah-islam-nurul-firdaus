<?php

namespace App\Filament\TK\Resources\ProgramSemesterTkResource\Pages;

use App\Filament\TK\Resources\ProgramSemesterTkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListProgramSemesterTks extends ListRecords
{
    protected static string $resource = ProgramSemesterTkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
