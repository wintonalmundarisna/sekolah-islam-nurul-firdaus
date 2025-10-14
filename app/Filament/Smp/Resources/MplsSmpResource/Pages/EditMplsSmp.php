<?php

namespace App\Filament\Smp\Resources\MplsSmpResource\Pages;

use App\Filament\Smp\Resources\MplsSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMplsSmp extends EditRecord
{
    protected static string $resource = MplsSmpResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
