<?php

namespace App\Filament\Smp\Resources\KurikulumKelasSembilanResource\Pages;

use App\Filament\Smp\Resources\KurikulumKelasSembilanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKurikulumKelasSembilan extends EditRecord
{
    protected static string $resource = KurikulumKelasSembilanResource::class;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
