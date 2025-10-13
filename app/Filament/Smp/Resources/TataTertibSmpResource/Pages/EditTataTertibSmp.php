<?php

namespace App\Filament\Smp\Resources\TataTertibSmpResource\Pages;

use App\Filament\Smp\Resources\TataTertibSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTataTertibSmp extends EditRecord
{
    protected static string $resource = TataTertibSmpResource::class;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
