<?php

namespace App\Filament\TK\Resources\PesanTkResource\Pages;

use App\Filament\TK\Resources\PesanTkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPesanTk extends EditRecord
{
    protected static string $resource = PesanTkResource::class;

    protected static bool $canCreateAnother = false;
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

}
