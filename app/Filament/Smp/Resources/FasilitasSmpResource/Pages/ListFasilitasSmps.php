<?php

namespace App\Filament\Smp\Resources\FasilitasSmpResource\Pages;

use App\Filament\Smp\Resources\FasilitasSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFasilitasSmps extends ListRecords
{
    protected static string $resource = FasilitasSmpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
