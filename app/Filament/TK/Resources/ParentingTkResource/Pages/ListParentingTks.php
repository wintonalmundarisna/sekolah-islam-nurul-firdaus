<?php

namespace App\Filament\TK\Resources\ParentingTkResource\Pages;

use App\Filament\TK\Resources\ParentingTkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListParentingTks extends ListRecords
{
    protected static string $resource = ParentingTkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
