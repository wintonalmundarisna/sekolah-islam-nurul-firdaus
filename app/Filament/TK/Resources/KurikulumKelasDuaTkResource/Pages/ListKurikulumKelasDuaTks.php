<?php

namespace App\Filament\TK\Resources\KurikulumKelasDuaTkResource\Pages;

use App\Filament\TK\Resources\KurikulumKelasDuaTkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKurikulumKelasDuaTks extends ListRecords
{
    protected static string $resource = KurikulumKelasDuaTkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
