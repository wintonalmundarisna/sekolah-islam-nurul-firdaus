<?php

namespace App\Filament\Resources\PenerimaanPpdbResource\Pages;

use App\Filament\Resources\PenerimaanPpdbResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPenerimaanPpdbs extends ListRecords
{
    protected static string $resource = PenerimaanPpdbResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

// done
