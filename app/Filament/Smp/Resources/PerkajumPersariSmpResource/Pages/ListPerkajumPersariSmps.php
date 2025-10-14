<?php

namespace App\Filament\Smp\Resources\PerkajumPersariSmpResource\Pages;

use App\Filament\Smp\Resources\PerkajumPersariSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPerkajumPersariSmps extends ListRecords
{
    protected static string $resource = PerkajumPersariSmpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
