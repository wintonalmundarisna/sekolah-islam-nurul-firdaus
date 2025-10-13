<?php

namespace App\Filament\Smp\Resources\KurikulumKelasSembilanResource\Pages;

use App\Filament\Smp\Resources\KurikulumKelasSembilanResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;

class CreateKurikulumKelasSembilan extends CreateRecord
{
    protected static string $resource = KurikulumKelasSembilanResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/kurikulum-kelas-sembilan')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
