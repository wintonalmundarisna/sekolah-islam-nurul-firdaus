<?php

namespace App\Filament\TK\Resources\KurikulumKelasLimaTkResource\Pages;

use App\Filament\TK\Resources\KurikulumKelasLimaTkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKurikulumKelasLimaTk extends EditRecord
{
    protected static string $resource = KurikulumKelasLimaTkResource::class;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
