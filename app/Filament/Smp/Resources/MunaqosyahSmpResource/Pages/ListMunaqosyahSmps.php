<?php

namespace App\Filament\Smp\Resources\MunaqosyahSmpResource\Pages;

use App\Filament\Smp\Resources\MunaqosyahSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMunaqosyahSmps extends ListRecords
{
    protected static string $resource = MunaqosyahSmpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
