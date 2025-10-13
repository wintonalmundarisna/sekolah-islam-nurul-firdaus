<?php

namespace App\Filament\TK\Resources\TataTertibTkResource\Pages;

use App\Filament\TK\Resources\TataTertibTkResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;

class CreateTataTertibTk extends CreateRecord
{
    protected static string $resource = TataTertibTkResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/tata-tertib-tk')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
