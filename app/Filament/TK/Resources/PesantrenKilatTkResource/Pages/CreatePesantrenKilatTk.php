<?php

namespace App\Filament\TK\Resources\PesantrenKilatTkResource\Pages;

use App\Filament\TK\Resources\PesantrenKilatTkResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;

class CreatePesantrenKilatTk extends CreateRecord
{
    protected static string $resource = PesantrenKilatTkResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/pesantren-kilat-tk')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
