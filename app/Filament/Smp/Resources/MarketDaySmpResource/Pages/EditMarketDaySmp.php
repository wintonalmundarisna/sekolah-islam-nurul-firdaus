<?php

namespace App\Filament\Smp\Resources\MarketDaySmpResource\Pages;

use App\Filament\Smp\Resources\MarketDaySmpResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMarketDaySmp extends EditRecord
{
    protected static string $resource = MarketDaySmpResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
