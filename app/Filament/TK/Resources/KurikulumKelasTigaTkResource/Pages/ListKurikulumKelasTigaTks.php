<?php

namespace App\Filament\TK\Resources\KurikulumKelasTigaTkResource\Pages;

use App\Filament\TK\Resources\KurikulumKelasTigaTkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKurikulumKelasTigaTks extends ListRecords
{
    protected static string $resource = KurikulumKelasTigaTkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
