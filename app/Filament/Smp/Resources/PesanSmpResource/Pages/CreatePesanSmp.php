<?php

namespace App\Filament\Smp\Resources\PesanSmpResource\Pages;

use App\Filament\Smp\Resources\PesanSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreatePesanSmp extends CreateRecord
{
    protected static string $resource = PesanSmpResource::class;
    
    protected static bool $canCreateAnother = false;
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
