<?php

namespace App\Filament\TK\Resources\WorkshopTkResource\Pages;

use App\Filament\TK\Resources\WorkshopTkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListWorkshopTks extends ListRecords
{
    protected static string $resource = WorkshopTkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
