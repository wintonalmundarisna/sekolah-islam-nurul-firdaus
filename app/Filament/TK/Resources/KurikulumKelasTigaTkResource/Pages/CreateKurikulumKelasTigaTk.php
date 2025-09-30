<?php

namespace App\Filament\TK\Resources\KurikulumKelasTigaTkResource\Pages;

use App\Filament\TK\Resources\KurikulumKelasTigaTkResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateKurikulumKelasTigaTk extends CreateRecord
{
    protected static string $resource = KurikulumKelasTigaTkResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/kurikulum-kelas-tiga-tk')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
