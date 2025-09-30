<?php

namespace App\Filament\TK\Resources\MplsTkResource\Pages;

use App\Filament\TK\Resources\MplsTkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMplsTks extends ListRecords
{
    protected static string $resource = MplsTkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
