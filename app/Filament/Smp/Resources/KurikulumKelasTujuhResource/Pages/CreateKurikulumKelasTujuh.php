<?php

namespace App\Filament\Smp\Resources\KurikulumKelasTujuhResource\Pages;

use App\Filament\Smp\Resources\KurikulumKelasTujuhResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;

class CreateKurikulumKelasTujuh extends CreateRecord
{
    protected static string $resource = KurikulumKelasTujuhResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/kurikulum-kelas-tujuh')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
