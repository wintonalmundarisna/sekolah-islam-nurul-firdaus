<?php

namespace App\Filament\TK\Resources\KegiatanLuarTkResource\Pages;

use App\Filament\TK\Resources\KegiatanLuarTkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKegiatanLuarTk extends EditRecord
{
    protected static string $resource = KegiatanLuarTkResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
