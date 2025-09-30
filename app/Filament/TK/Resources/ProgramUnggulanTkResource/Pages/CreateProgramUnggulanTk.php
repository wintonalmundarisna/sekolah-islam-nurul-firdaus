<?php

namespace App\Filament\TK\Resources\ProgramUnggulanTkResource\Pages;

use App\Filament\TK\Resources\ProgramUnggulanTkResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Table;

class CreateProgramUnggulanTk extends CreateRecord
{
    protected static string $resource = ProgramUnggulanTkResource::class;
     protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/program-unggulan-tk')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
