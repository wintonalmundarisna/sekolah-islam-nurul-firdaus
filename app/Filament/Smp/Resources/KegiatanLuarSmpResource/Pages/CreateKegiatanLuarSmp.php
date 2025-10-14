<?php

namespace App\Filament\Smp\Resources\KegiatanLuarSmpResource\Pages;

use App\Filament\Smp\Resources\KegiatanLuarSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;

class CreateKegiatanLuarSmp extends CreateRecord
{
    protected static string $resource = KegiatanLuarSmpResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/kegiatan-luar-smp')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
