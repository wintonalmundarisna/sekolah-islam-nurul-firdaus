<?php

namespace App\Filament\TK\Resources\KurikulumKelasEnamTkResource\Pages;

use App\Filament\TK\Resources\KurikulumKelasEnamTkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKurikulumKelasEnamTk extends EditRecord
{
    protected static string $resource = KurikulumKelasEnamTkResource::class;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
