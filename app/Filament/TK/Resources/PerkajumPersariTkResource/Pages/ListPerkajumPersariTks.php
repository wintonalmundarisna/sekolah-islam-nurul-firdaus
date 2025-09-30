<?php

namespace App\Filament\TK\Resources\PerkajumPersariTkResource\Pages;

use App\Filament\TK\Resources\PerkajumPersariTkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPerkajumPersariTks extends ListRecords
{
    protected static string $resource = PerkajumPersariTkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
