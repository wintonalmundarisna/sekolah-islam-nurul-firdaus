<?php

namespace App\Filament\Smp\Resources\KurikulumKelasDelapanResource\Pages;

use App\Filament\Smp\Resources\KurikulumKelasDelapanResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;

class CreateKurikulumKelasDelapan extends CreateRecord
{
    protected static string $resource = KurikulumKelasDelapanResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/kurikulum-kelas-delapan')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
