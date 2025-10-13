<?php

namespace App\Filament\Smp\Resources\FasilitasSmpResource\Pages;

use App\Filament\Smp\Resources\FasilitasSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFasilitasSmp extends EditRecord
{
    protected static string $resource = FasilitasSmpResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
