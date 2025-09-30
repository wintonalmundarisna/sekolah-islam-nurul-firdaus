<?php

namespace App\Filament\TK\Resources\KegiatanTahunanTkResource\Pages;

use App\Filament\TK\Resources\KegiatanTahunanTkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKegiatanTahunanTk extends EditRecord
{
    protected static string $resource = KegiatanTahunanTkResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
