<?php

namespace App\Filament\TK\Resources\KurikulumKelasDuaTkResource\Pages;

use App\Filament\TK\Resources\KurikulumKelasDuaTkResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;

class CreateKurikulumKelasDuaTk extends CreateRecord
{
    protected static string $resource = KurikulumKelasDuaTkResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                // fn() => redirect('/kurikulum-kelas-dua-tk')
                fn() => redirect('/kurikulum-tk-b')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
