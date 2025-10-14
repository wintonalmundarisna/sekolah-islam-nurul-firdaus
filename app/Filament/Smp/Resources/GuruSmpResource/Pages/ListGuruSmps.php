<?php

namespace App\Filament\Smp\Resources\GuruSmpResource\Pages;

use App\Filament\Smp\Resources\GuruSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListGuruSmps extends ListRecords
{
    protected static string $resource = GuruSmpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
