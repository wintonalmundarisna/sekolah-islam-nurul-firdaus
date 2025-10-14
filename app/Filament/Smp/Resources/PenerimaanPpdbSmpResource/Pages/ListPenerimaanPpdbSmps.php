<?php

namespace App\Filament\Smp\Resources\PenerimaanPpdbSmpResource\Pages;

use App\Filament\Smp\Resources\PenerimaanPpdbSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPenerimaanPpdbSmps extends ListRecords
{
    protected static string $resource = PenerimaanPpdbSmpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
