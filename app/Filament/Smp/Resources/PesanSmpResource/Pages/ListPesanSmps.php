<?php

namespace App\Filament\Smp\Resources\PesanSmpResource\Pages;

use App\Filament\Smp\Resources\PesanSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPesanSmps extends ListRecords
{
    protected static string $resource = PesanSmpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
