<?php

namespace App\Filament\Smp\Resources\KalenderAkademikSmpResource\Pages;

use App\Filament\Smp\Resources\KalenderAkademikSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKalenderAkademikSmp extends EditRecord
{
    protected static string $resource = KalenderAkademikSmpResource::class;

     public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
