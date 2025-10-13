<?php

namespace App\Filament\Smp\Resources\WorkshopSmpResource\Pages;

use App\Filament\Smp\Resources\WorkshopSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListWorkshopSmps extends ListRecords
{
    protected static string $resource = WorkshopSmpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
