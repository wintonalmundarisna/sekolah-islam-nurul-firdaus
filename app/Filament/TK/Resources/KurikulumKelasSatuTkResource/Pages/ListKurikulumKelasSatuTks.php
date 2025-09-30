<?php

namespace App\Filament\TK\Resources\KurikulumKelasSatuTkResource\Pages;

use App\Filament\TK\Resources\KurikulumKelasSatuTkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKurikulumKelasSatuTks extends ListRecords
{
    protected static string $resource = KurikulumKelasSatuTkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
