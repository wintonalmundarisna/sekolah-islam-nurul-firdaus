<?php

namespace App\Filament\Smp\Resources\AlumniSmpResource\Pages;

use App\Filament\Smp\Resources\AlumniSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAlumniSmps extends ListRecords
{
    protected static string $resource = AlumniSmpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
