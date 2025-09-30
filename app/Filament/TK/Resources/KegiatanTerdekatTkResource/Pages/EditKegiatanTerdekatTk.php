<?php

namespace App\Filament\TK\Resources\KegiatanTerdekatTkResource\Pages;

use App\Filament\TK\Resources\KegiatanTerdekatTkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKegiatanTerdekatTk extends EditRecord
{
    protected static string $resource = KegiatanTerdekatTkResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
