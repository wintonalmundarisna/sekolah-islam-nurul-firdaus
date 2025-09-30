<?php

namespace App\Filament\TK\Resources\KurikulumKelasEmpatTkResource\Pages;

use App\Filament\TK\Resources\KurikulumKelasEmpatTkResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateKurikulumKelasEmpatTk extends CreateRecord
{
    protected static string $resource = KurikulumKelasEmpatTkResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/kurikulum-kelas-empat-tk')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
