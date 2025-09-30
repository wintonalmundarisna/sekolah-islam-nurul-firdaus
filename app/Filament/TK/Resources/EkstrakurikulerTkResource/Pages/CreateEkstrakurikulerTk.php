<?php

namespace App\Filament\TK\Resources\EkstrakurikulerTkResource\Pages;

use App\Filament\TK\Resources\EkstrakurikulerTkResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;

class CreateEkstrakurikulerTk extends CreateRecord
{
    protected static string $resource = EkstrakurikulerTkResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/ekstrakurikuler-tk')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
