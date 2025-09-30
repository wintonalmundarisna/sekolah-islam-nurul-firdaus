<?php

namespace App\Filament\TK\Resources\RakerTkResource\Pages;

use App\Filament\TK\Resources\RakerTkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRakerTks extends ListRecords
{
    protected static string $resource = RakerTkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
