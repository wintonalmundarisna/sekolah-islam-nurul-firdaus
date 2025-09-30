<?php

namespace App\Filament\TK\Resources\KalenderAkademikTkResource\Pages;

use App\Filament\TK\Resources\KalenderAkademikTkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKalenderAkademikTks extends ListRecords
{
    protected static string $resource = KalenderAkademikTkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
