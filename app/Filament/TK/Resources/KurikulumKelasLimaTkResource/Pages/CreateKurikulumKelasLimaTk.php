<?php

namespace App\Filament\TK\Resources\KurikulumKelasLimaTkResource\Pages;

use App\Filament\TK\Resources\KurikulumKelasLimaTkResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateKurikulumKelasLimaTk extends CreateRecord
{
    protected static string $resource = KurikulumKelasLimaTkResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/kurikulum-kelas-lima-tk')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
    
}
