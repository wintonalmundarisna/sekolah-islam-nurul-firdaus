<?php

namespace App\Filament\TK\Resources\FasilitasTkResource\Pages;

use App\Filament\TK\Resources\FasilitasTkResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;

class CreateFasilitasTk extends CreateRecord
{
    protected static string $resource = FasilitasTkResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/fasilitas-tk')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
