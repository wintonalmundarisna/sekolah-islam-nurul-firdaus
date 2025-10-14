<?php

namespace App\Filament\Smp\Resources\TataTertibSmpResource\Pages;

use App\Filament\Smp\Resources\TataTertibSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTataTertibSmps extends ListRecords
{
    protected static string $resource = TataTertibSmpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
