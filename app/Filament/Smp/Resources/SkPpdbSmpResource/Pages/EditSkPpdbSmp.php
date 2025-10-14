<?php

namespace App\Filament\Smp\Resources\SkPpdbSmpResource\Pages;

use App\Filament\Smp\Resources\SkPpdbSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Resources\Pages\Page;

class EditSkPpdbSmp extends EditRecord
{
    protected static string $resource = SkPpdbSmpResource::class;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
