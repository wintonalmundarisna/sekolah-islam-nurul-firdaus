<?php

namespace App\Filament\TK\Resources\MarketDayTkResource\Pages;

use App\Filament\TK\Resources\MarketDayTkResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;

class CreateMarketDayTk extends CreateRecord
{
    protected static string $resource = MarketDayTkResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/market-day-tk')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
