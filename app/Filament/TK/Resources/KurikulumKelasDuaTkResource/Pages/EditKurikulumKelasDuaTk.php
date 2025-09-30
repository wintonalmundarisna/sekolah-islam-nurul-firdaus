<?php

namespace App\Filament\TK\Resources\KurikulumKelasDuaTkResource\Pages;

use App\Filament\TK\Resources\KurikulumKelasDuaTkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKurikulumKelasDuaTk extends EditRecord
{
    protected static string $resource = KurikulumKelasDuaTkResource::class;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
