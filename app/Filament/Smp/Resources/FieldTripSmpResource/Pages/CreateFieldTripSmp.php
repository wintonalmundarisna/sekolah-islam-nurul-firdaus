<?php

namespace App\Filament\Smp\Resources\FieldTripSmpResource\Pages;

use App\Filament\Smp\Resources\FieldTripSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;

class CreateFieldTripSmp extends CreateRecord
{
    protected static string $resource = FieldTripSmpResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/field-trip-smp')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
