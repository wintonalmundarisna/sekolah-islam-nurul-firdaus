<?php

namespace App\Filament\TK\Resources\KurikulumKelasEmpatTkResource\Pages;

use App\Filament\TK\Resources\KurikulumKelasEmpatTkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKurikulumKelasEmpatTks extends ListRecords
{
    protected static string $resource = KurikulumKelasEmpatTkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
