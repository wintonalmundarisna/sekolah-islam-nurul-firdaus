<?php

namespace App\Filament\TK\Resources\MarketDayTkResource\Pages;

use App\Filament\TK\Resources\MarketDayTkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMarketDayTks extends ListRecords
{
    protected static string $resource = MarketDayTkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
