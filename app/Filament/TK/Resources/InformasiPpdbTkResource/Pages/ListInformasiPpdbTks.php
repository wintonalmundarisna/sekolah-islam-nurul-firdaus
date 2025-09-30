<?php

namespace App\Filament\TK\Resources\InformasiPpdbTkResource\Pages;

use App\Filament\TK\Resources\InformasiPpdbTkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInformasiPpdbTks extends ListRecords
{
    protected static string $resource = InformasiPpdbTkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
