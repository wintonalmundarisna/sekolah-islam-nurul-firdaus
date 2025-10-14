<?php

namespace App\Filament\Smp\Resources\KurikulumKelasSembilanResource\Pages;

use App\Filament\Smp\Resources\KurikulumKelasSembilanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKurikulumKelasSembilans extends ListRecords
{
    protected static string $resource = KurikulumKelasSembilanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
