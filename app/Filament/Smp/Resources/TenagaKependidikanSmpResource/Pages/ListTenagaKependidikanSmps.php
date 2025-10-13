<?php

namespace App\Filament\Smp\Resources\TenagaKependidikanSmpResource\Pages;

use App\Filament\Smp\Resources\TenagaKependidikanSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTenagaKependidikanSmps extends ListRecords
{
    protected static string $resource = TenagaKependidikanSmpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
