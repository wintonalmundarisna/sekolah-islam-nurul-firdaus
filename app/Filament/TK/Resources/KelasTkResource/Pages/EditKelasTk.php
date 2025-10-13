<?php

namespace App\Filament\TK\Resources\KelasTkResource\Pages;

use App\Filament\TK\Resources\KelasTkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKelasTk extends EditRecord
{
    protected static string $resource = KelasTkResource::class;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
