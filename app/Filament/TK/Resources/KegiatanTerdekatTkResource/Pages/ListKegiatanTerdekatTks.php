<?php

namespace App\Filament\TK\Resources\KegiatanTerdekatTkResource\Pages;

use App\Filament\TK\Resources\KegiatanTerdekatTkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKegiatanTerdekatTks extends ListRecords
{
    protected static string $resource = KegiatanTerdekatTkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
