<?php

namespace App\Filament\TK\Resources\FasilitasTkResource\Pages;

use App\Filament\TK\Resources\FasilitasTkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFasilitasTks extends ListRecords
{
    protected static string $resource = FasilitasTkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
