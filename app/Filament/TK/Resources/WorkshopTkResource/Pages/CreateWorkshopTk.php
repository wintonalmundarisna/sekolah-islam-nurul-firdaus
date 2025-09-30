<?php

namespace App\Filament\TK\Resources\WorkshopTkResource\Pages;

use App\Filament\TK\Resources\WorkshopTkResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;
use Illuminate\Support\Str;

class CreateWorkshopTk extends CreateRecord
{
    protected static string $resource = WorkshopTkResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/workshop-tk')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
