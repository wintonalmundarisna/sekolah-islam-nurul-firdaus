<?php

namespace App\Filament\TK\Resources\FieldTripTkResource\Pages;

use App\Filament\TK\Resources\FieldTripTkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFieldTripTks extends ListRecords
{
    protected static string $resource = FieldTripTkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
