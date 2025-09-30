<?php

namespace App\Filament\TK\Resources\EkstrakurikulerTkResource\Pages;

use App\Filament\TK\Resources\EkstrakurikulerTkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListEkstrakurikulerTks extends ListRecords
{
    protected static string $resource = EkstrakurikulerTkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
