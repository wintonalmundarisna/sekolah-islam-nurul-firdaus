<?php

namespace App\Filament\TK\Resources\FieldTripTkResource\Pages;

use App\Filament\TK\Resources\FieldTripTkResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;

class CreateFieldTripTk extends CreateRecord
{
    protected static string $resource = FieldTripTkResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/field-trip-tk')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
