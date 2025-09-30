<?php

namespace App\Filament\TK\Resources\InformasiPpdbTkResource\Pages;

use App\Filament\TK\Resources\InformasiPpdbTkResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class CreateInformasiPpdbTk extends CreateRecord
{
    protected static string $resource = InformasiPpdbTkResource::class;
    protected static bool $canCreateAnother = false;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Periksa apakah data ada 
        if (empty($data['is_active'])) {
            // Jika data tidak ada, set nilai menjadi false 
            $data['is_active'] = false;
        }
        return $data;
    }

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/informasi-ppdb-tk')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
