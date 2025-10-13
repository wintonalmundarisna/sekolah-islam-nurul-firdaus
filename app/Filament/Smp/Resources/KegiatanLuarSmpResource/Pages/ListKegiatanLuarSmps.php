<?php

namespace App\Filament\Smp\Resources\KegiatanLuarSmpResource\Pages;

use App\Filament\Smp\Resources\KegiatanLuarSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKegiatanLuarSmps extends ListRecords
{
    protected static string $resource = KegiatanLuarSmpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
