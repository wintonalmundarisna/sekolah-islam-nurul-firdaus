<?php

namespace App\Filament\Smp\Resources\ProgramUnggulanSmpResource\Pages;

use App\Filament\Smp\Resources\ProgramUnggulanSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Table;

class CreateProgramUnggulanSmp extends CreateRecord
{
    protected static string $resource = ProgramUnggulanSmpResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/program-unggulan-smp')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
