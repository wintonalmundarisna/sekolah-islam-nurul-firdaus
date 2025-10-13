<?php

namespace App\Filament\Smp\Resources\EkstrakurikulerSmpResource\Pages;

use App\Filament\Smp\Resources\EkstrakurikulerSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListEkstrakurikulerSmps extends ListRecords
{
    protected static string $resource = EkstrakurikulerSmpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
