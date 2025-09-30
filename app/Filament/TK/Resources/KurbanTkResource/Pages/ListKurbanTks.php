<?php

namespace App\Filament\TK\Resources\KurbanTkResource\Pages;

use App\Filament\TK\Resources\KurbanTkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKurbanTks extends ListRecords
{
    protected static string $resource = KurbanTkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
