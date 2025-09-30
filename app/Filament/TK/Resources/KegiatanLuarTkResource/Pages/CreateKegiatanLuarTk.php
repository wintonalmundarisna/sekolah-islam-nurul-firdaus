<?php

namespace App\Filament\TK\Resources\KegiatanLuarTkResource\Pages;

use App\Filament\TK\Resources\KegiatanLuarTkResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;

class CreateKegiatanLuarTk extends CreateRecord
{
    protected static string $resource = KegiatanLuarTkResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/kegiatan-luar-tk')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
