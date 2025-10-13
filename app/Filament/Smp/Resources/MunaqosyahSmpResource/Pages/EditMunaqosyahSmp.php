<?php

namespace App\Filament\Smp\Resources\MunaqosyahSmpResource\Pages;

use App\Filament\Smp\Resources\MunaqosyahSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMunaqosyahSmp extends EditRecord
{
    protected static string $resource = MunaqosyahSmpResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
