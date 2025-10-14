<?php

namespace App\Filament\Smp\Resources\KegiatanTahunanSmpResource\Pages;

use App\Filament\Smp\Resources\KegiatanTahunanSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKegiatanTahunanSmps extends ListRecords
{
    protected static string $resource = KegiatanTahunanSmpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
