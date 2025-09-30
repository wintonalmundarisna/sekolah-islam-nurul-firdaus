<?php

namespace App\Filament\TK\Resources\PenerimaanPpdbTkResource\Pages;

use App\Filament\TK\Resources\PenerimaanPpdbTkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPenerimaanPpdbTks extends ListRecords
{
    protected static string $resource = PenerimaanPpdbTkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
