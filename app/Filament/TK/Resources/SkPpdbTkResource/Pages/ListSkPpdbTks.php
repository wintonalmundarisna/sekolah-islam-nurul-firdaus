<?php

namespace App\Filament\TK\Resources\SkPpdbTkResource\Pages;

use App\Filament\TK\Resources\SkPpdbTkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSkPpdbTks extends ListRecords
{
    protected static string $resource = SkPpdbTkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
