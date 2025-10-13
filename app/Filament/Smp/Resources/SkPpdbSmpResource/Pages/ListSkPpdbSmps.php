<?php

namespace App\Filament\Smp\Resources\SkPpdbSmpResource\Pages;

use App\Filament\Smp\Resources\SkPpdbSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSkPpdbSmps extends ListRecords
{
    protected static string $resource = SkPpdbSmpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
