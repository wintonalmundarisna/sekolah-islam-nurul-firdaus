<?php

namespace App\Filament\TK\Resources\AlumniTkResource\Pages;

use App\Filament\TK\Resources\AlumniTkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAlumniTks extends ListRecords
{
    protected static string $resource = AlumniTkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
