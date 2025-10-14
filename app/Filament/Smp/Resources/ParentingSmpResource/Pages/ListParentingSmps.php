<?php

namespace App\Filament\Smp\Resources\ParentingSmpResource\Pages;

use App\Filament\Smp\Resources\ParentingSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListParentingSmps extends ListRecords
{
    protected static string $resource = ParentingSmpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
