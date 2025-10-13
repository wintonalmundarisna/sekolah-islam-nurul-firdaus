<?php

namespace App\Filament\Smp\Resources\ParentingSmpResource\Pages;

use App\Filament\Smp\Resources\ParentingSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditParentingSmp extends EditRecord
{
    protected static string $resource = ParentingSmpResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
