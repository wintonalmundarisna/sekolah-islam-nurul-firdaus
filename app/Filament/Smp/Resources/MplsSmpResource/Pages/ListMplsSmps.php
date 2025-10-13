<?php

namespace App\Filament\Smp\Resources\MplsSmpResource\Pages;

use App\Filament\Smp\Resources\MplsSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMplsSmps extends ListRecords
{
    protected static string $resource = MplsSmpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
