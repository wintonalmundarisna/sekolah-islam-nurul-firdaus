<?php

namespace App\Filament\Smp\Resources\MarketDaySmpResource\Pages;

use App\Filament\Smp\Resources\MarketDaySmpResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMarketDaySmps extends ListRecords
{
    protected static string $resource = MarketDaySmpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
