<?php

namespace App\Filament\TK\Resources\MunaqosyahTkResource\Pages;

use App\Filament\TK\Resources\MunaqosyahTkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMunaqosyahTks extends ListRecords
{
    protected static string $resource = MunaqosyahTkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
