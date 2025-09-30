<?php

namespace App\Filament\TK\Resources\PerkajumPersariTkResource\Pages;

use App\Filament\TK\Resources\PerkajumPersariTkResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;

class CreatePerkajumPersariTk extends CreateRecord
{
    protected static string $resource = PerkajumPersariTkResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/perkajum-persari-tk')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
