<?php

namespace App\Filament\TK\Resources\KurikulumKelasEnamTkResource\Pages;

use App\Filament\TK\Resources\KurikulumKelasEnamTkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKurikulumKelasEnamTks extends ListRecords
{
    protected static string $resource = KurikulumKelasEnamTkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
