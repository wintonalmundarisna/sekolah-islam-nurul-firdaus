<?php

namespace App\Filament\TK\Resources\KurikulumKelasTigaTkResource\Pages;

use App\Filament\TK\Resources\KurikulumKelasTigaTkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKurikulumKelasTigaTk extends EditRecord
{
    protected static string $resource = KurikulumKelasTigaTkResource::class;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
