<?php

namespace App\Filament\TK\Resources\SkPpdbTkResource\Pages;

use App\Filament\TK\Resources\SkPpdbTkResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;

class CreateSkPpdbTk extends CreateRecord
{
    protected static string $resource = SkPpdbTkResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/sk-ppdb-tk')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
