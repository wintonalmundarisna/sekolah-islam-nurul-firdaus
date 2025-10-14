<?php

namespace App\Filament\Smp\Resources\ProgramSemesterSmpResource\Pages;

use App\Filament\Smp\Resources\ProgramSemesterSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;

class CreateProgramSemesterSmp extends CreateRecord
{
    protected static string $resource = ProgramSemesterSmpResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/program-semester-smp')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
