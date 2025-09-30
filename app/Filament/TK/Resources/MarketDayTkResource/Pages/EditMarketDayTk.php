<?php

namespace App\Filament\TK\Resources\MarketDayTkResource\Pages;

use App\Filament\TK\Resources\MarketDayTkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMarketDayTk extends EditRecord
{
    protected static string $resource = MarketDayTkResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
