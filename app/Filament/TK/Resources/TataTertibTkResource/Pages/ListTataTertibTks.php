<?php

namespace App\Filament\TK\Resources\TataTertibTkResource\Pages;

use App\Filament\TK\Resources\TataTertibTkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTataTertibTks extends ListRecords
{
    protected static string $resource = TataTertibTkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
