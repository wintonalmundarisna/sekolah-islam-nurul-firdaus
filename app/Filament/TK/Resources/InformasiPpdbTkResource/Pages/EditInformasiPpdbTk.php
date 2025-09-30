<?php

namespace App\Filament\TK\Resources\InformasiPpdbTkResource\Pages;

use App\Filament\TK\Resources\InformasiPpdbTkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInformasiPpdbTk extends EditRecord
{
    protected static string $resource = InformasiPpdbTkResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
