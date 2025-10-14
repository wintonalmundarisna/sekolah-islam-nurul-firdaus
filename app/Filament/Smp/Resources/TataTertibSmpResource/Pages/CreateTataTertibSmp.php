<?php

namespace App\Filament\Smp\Resources\TataTertibSmpResource\Pages;

use App\Filament\Smp\Resources\TataTertibSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;

class CreateTataTertibSmp extends CreateRecord
{
    protected static string $resource = TataTertibSmpResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/tata-tertib-smp')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
