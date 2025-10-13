<?php

namespace App\Filament\Smp\Resources\PesantrenKilatSmpResource\Pages;

use App\Filament\Smp\Resources\PesantrenKilatSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPesantrenKilatSmps extends ListRecords
{
    protected static string $resource = PesantrenKilatSmpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
