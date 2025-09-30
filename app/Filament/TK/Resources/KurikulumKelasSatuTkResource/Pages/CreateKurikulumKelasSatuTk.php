<?php

namespace App\Filament\TK\Resources\KurikulumKelasSatuTkResource\Pages;

use App\Filament\TK\Resources\KurikulumKelasSatuTkResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;

class CreateKurikulumKelasSatuTk extends CreateRecord
{
    protected static string $resource = KurikulumKelasSatuTkResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/kurikulum-kelas-satu-tk')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
