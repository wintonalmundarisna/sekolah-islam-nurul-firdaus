<?php

namespace App\Filament\Smp\Resources\EkstrakurikulerSmpResource\Pages;

use App\Filament\Smp\Resources\EkstrakurikulerSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;

class CreateEkstrakurikulerSmp extends CreateRecord
{
    protected static string $resource = EkstrakurikulerSmpResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/ekstrakurikuler-smp')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
