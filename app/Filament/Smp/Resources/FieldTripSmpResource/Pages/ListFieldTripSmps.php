<?php

namespace App\Filament\Smp\Resources\FieldTripSmpResource\Pages;

use App\Filament\Smp\Resources\FieldTripSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFieldTripSmps extends ListRecords
{
    protected static string $resource = FieldTripSmpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
