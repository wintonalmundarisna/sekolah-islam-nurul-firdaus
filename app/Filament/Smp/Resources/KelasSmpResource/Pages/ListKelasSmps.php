<?php

namespace App\Filament\Smp\Resources\KelasSmpResource\Pages;

use App\Filament\Smp\Resources\KelasSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKelasSmps extends ListRecords
{
    protected static string $resource = KelasSmpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
