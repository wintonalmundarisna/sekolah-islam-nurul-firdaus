<?php

namespace App\Filament\TK\Resources\KegiatanTerdekatTkResource\Pages;

use App\Filament\TK\Resources\KegiatanTerdekatTkResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;

class CreateKegiatanTerdekatTk extends CreateRecord
{
    protected static string $resource = KegiatanTerdekatTkResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/kegiatan-terdekat-tk')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
