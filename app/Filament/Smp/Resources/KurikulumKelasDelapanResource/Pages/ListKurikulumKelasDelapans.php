<?php

namespace App\Filament\Smp\Resources\KurikulumKelasDelapanResource\Pages;

use App\Filament\Smp\Resources\KurikulumKelasDelapanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKurikulumKelasDelapans extends ListRecords
{
    protected static string $resource = KurikulumKelasDelapanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
