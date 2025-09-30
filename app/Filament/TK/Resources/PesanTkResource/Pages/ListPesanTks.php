<?php

namespace App\Filament\TK\Resources\PesanTkResource\Pages;

use App\Filament\TK\Resources\PesanTkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPesanTks extends ListRecords
{
    protected static string $resource = PesanTkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
