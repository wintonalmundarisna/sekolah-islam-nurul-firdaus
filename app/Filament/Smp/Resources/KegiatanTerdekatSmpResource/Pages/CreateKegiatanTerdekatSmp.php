<?php

namespace App\Filament\Smp\Resources\KegiatanTerdekatSmpResource\Pages;

use App\Filament\Smp\Resources\KegiatanTerdekatSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;

class CreateKegiatanTerdekatSmp extends CreateRecord
{
    protected static string $resource = KegiatanTerdekatSmpResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/kegiatan-terdekat-smp')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
