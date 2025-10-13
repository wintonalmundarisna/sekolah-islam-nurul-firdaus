<?php

namespace App\Filament\Smp\Resources\SkPpdbSmpResource\Pages;

use App\Filament\Smp\Resources\SkPpdbSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;

class CreateSkPpdbSmp extends CreateRecord
{
    protected static string $resource = SkPpdbSmpResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/sk-ppdb-smp')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
