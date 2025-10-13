<?php

namespace App\Filament\Smp\Resources\KalenderAkademikSmpResource\Pages;

use App\Filament\Smp\Resources\KalenderAkademikSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKalenderAkademikSmps extends ListRecords
{
    protected static string $resource = KalenderAkademikSmpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
