<?php

namespace App\Filament\Smp\Resources\PerkajumPersariSmpResource\Pages;

use App\Filament\Smp\Resources\PerkajumPersariSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;

class CreatePerkajumPersariSmp extends CreateRecord
{
    protected static string $resource = PerkajumPersariSmpResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/perkajum-persari-smp')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
