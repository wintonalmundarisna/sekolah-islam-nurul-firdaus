<?php

namespace App\Filament\Smp\Resources\KurikulumKelasDelapanResource\Pages;

use App\Filament\Smp\Resources\KurikulumKelasDelapanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKurikulumKelasDelapan extends EditRecord
{
    protected static string $resource = KurikulumKelasDelapanResource::class;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
