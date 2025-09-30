<?php

namespace App\Filament\TK\Resources\KegiatanTahunanTkResource\Pages;

use App\Filament\TK\Resources\KegiatanTahunanTkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKegiatanTahunanTks extends ListRecords
{
    protected static string $resource = KegiatanTahunanTkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
