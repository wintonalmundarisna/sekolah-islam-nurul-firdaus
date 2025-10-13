<?php

namespace App\Filament\Smp\Resources\InformasiPpdbSmpResource\Pages;

use App\Filament\Smp\Resources\InformasiPpdbSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInformasiPpdbSmp extends EditRecord
{
    protected static string $resource = InformasiPpdbSmpResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
