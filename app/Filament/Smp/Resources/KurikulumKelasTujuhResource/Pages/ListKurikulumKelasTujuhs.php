<?php

namespace App\Filament\Smp\Resources\KurikulumKelasTujuhResource\Pages;

use App\Filament\Smp\Resources\KurikulumKelasTujuhResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKurikulumKelasTujuhs extends ListRecords
{
    protected static string $resource = KurikulumKelasTujuhResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
