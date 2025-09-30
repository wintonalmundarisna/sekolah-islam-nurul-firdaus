<?php

namespace App\Filament\TK\Resources\ProgramUnggulanTkResource\Pages;

use App\Filament\TK\Resources\ProgramUnggulanTkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListProgramUnggulanTks extends ListRecords
{
    protected static string $resource = ProgramUnggulanTkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
