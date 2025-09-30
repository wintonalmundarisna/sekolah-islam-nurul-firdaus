<?php

namespace App\Filament\TK\Resources\PesantrenKilatTkResource\Pages;

use App\Filament\TK\Resources\PesantrenKilatTkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPesantrenKilatTk extends EditRecord
{
    protected static string $resource = PesantrenKilatTkResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
