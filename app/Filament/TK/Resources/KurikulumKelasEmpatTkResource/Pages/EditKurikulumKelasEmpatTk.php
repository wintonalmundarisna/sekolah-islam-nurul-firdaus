<?php

namespace App\Filament\TK\Resources\KurikulumKelasEmpatTkResource\Pages;

use App\Filament\TK\Resources\KurikulumKelasEmpatTkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKurikulumKelasEmpatTk extends EditRecord
{
    protected static string $resource = KurikulumKelasEmpatTkResource::class;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
