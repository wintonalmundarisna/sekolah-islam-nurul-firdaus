<?php

namespace App\Filament\TK\Resources\KalenderAkademikTkResource\Pages;

use App\Filament\TK\Resources\KalenderAkademikTkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKalenderAkademikTk extends EditRecord
{
    protected static string $resource = KalenderAkademikTkResource::class;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
