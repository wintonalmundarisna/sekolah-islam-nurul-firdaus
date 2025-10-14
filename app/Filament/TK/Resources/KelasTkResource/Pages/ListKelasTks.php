<?php

namespace App\Filament\TK\Resources\KelasTkResource\Pages;

use App\Filament\TK\Resources\KelasTkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKelasTks extends ListRecords
{
    protected static string $resource = KelasTkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
