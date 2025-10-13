<?php

namespace App\Filament\Smp\Resources\KegiatanTerdekatSmpResource\Pages;

use App\Filament\Smp\Resources\KegiatanTerdekatSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKegiatanTerdekatSmps extends ListRecords
{
    protected static string $resource = KegiatanTerdekatSmpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
