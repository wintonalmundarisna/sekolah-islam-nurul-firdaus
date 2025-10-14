<?php

namespace App\Filament\Smp\Resources\RakerSmpResource\Pages;

use App\Filament\Smp\Resources\RakerSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRakerSmps extends ListRecords
{
    protected static string $resource = RakerSmpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
