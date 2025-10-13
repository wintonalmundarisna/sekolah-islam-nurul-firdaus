<?php

namespace App\Filament\Smp\Resources\PesantrenKilatSmpResource\Pages;

use App\Filament\Smp\Resources\PesantrenKilatSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPesantrenKilatSmp extends EditRecord
{
    protected static string $resource = PesantrenKilatSmpResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
