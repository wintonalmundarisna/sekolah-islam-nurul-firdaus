<?php

namespace App\Filament\TK\Resources\PesanTkResource\Pages;

use App\Filament\TK\Resources\PesanTkResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreatePesanTk extends CreateRecord
{
    protected static string $resource = PesanTkResource::class;
    protected static bool $canCreateAnother = false;
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

}
