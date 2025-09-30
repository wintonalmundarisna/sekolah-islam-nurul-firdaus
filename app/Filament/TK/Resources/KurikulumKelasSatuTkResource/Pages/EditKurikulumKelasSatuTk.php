<?php

namespace App\Filament\TK\Resources\KurikulumKelasSatuTkResource\Pages;

use App\Filament\TK\Resources\KurikulumKelasSatuTkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKurikulumKelasSatuTk extends EditRecord
{
    protected static string $resource = KurikulumKelasSatuTkResource::class;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
