<?php

namespace App\Filament\TK\Resources\GuruTkResource\Pages;

use App\Filament\TK\Resources\GuruTkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListGuruTks extends ListRecords
{
    protected static string $resource = GuruTkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
