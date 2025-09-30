<?php

namespace App\Filament\TK\Resources\PesantrenKilatTkResource\Pages;

use App\Filament\TK\Resources\PesantrenKilatTkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPesantrenKilatTks extends ListRecords
{
    protected static string $resource = PesantrenKilatTkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
