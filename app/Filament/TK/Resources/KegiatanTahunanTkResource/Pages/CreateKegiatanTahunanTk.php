<?php

namespace App\Filament\TK\Resources\KegiatanTahunanTkResource\Pages;

use App\Filament\TK\Resources\KegiatanTahunanTkResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Table;

class CreateKegiatanTahunanTk extends CreateRecord
{
    protected static string $resource = KegiatanTahunanTkResource::class;
     protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/kegiatan-tahunan-tk')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
