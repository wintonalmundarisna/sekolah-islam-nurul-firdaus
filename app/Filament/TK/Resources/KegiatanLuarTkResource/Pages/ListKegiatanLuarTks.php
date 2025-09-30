<?php

namespace App\Filament\TK\Resources\KegiatanLuarTkResource\Pages;

use App\Filament\TK\Resources\KegiatanLuarTkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKegiatanLuarTks extends ListRecords
{
    protected static string $resource = KegiatanLuarTkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
