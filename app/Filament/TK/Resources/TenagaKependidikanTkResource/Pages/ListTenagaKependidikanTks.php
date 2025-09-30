<?php

namespace App\Filament\TK\Resources\TenagaKependidikanTkResource\Pages;

use App\Filament\TK\Resources\TenagaKependidikanTkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTenagaKependidikanTks extends ListRecords
{
    protected static string $resource = TenagaKependidikanTkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
