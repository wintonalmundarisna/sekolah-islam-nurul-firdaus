<?php

namespace App\Filament\TK\Resources\KurikulumKelasLimaTkResource\Pages;

use App\Filament\TK\Resources\KurikulumKelasLimaTkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKurikulumKelasLimaTks extends ListRecords
{
    protected static string $resource = KurikulumKelasLimaTkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
