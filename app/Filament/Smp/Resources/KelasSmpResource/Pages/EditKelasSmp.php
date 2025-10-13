<?php

namespace App\Filament\Smp\Resources\KelasSmpResource\Pages;

use App\Filament\Smp\Resources\KelasSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKelasSmp extends EditRecord
{
    protected static string $resource = KelasSmpResource::class;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
