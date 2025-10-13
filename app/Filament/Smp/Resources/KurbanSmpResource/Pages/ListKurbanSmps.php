<?php

namespace App\Filament\Smp\Resources\KurbanSmpResource\Pages;

use App\Filament\Smp\Resources\KurbanSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKurbanSmps extends ListRecords
{
    protected static string $resource = KurbanSmpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
