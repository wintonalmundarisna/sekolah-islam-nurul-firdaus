<?php

namespace App\Filament\TK\Resources\FasilitasTkResource\Pages;

use App\Filament\TK\Resources\FasilitasTkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFasilitasTk extends EditRecord
{
    protected static string $resource = FasilitasTkResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
