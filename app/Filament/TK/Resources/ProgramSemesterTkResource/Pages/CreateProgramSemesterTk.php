<?php

namespace App\Filament\TK\Resources\ProgramSemesterTkResource\Pages;

use App\Filament\TK\Resources\ProgramSemesterTkResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;

class CreateProgramSemesterTk extends CreateRecord
{
    protected static string $resource = ProgramSemesterTkResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/program-semester-tk')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
