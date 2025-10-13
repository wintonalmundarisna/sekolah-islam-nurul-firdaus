<?php

namespace App\Filament\Smp\Resources\MarketDaySmpResource\Pages;

use App\Filament\Smp\Resources\MarketDaySmpResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;

class CreateMarketDaySmp extends CreateRecord
{
    protected static string $resource = MarketDaySmpResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/market-day-smp')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
