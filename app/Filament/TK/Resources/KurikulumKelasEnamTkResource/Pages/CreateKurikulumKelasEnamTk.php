<?php

namespace App\Filament\TK\Resources\KurikulumKelasEnamTkResource\Pages;

use App\Filament\TK\Resources\KurikulumKelasEnamTkResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateKurikulumKelasEnamTk extends CreateRecord
{
    protected static string $resource = KurikulumKelasEnamTkResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/kurikulum-kelas-enam-tk')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
