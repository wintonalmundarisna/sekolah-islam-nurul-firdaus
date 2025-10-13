<?php

namespace App\Filament\Smp\Resources\KurikulumKelasTujuhResource\Pages;

use App\Filament\Smp\Resources\KurikulumKelasTujuhResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKurikulumKelasTujuh extends EditRecord
{
    protected static string $resource = KurikulumKelasTujuhResource::class;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
