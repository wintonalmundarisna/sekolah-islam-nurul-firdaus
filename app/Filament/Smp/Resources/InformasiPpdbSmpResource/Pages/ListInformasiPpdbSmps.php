<?php

namespace App\Filament\Smp\Resources\InformasiPpdbSmpResource\Pages;

use App\Filament\Smp\Resources\InformasiPpdbSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInformasiPpdbSmps extends ListRecords
{
    protected static string $resource = InformasiPpdbSmpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
