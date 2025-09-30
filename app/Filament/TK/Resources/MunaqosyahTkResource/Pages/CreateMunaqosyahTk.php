<?php

namespace App\Filament\TK\Resources\MunaqosyahTkResource\Pages;

use App\Filament\TK\Resources\MunaqosyahTkResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;

class CreateMunaqosyahTk extends CreateRecord
{
    protected static string $resource = MunaqosyahTkResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/munaqosyah-tk')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
