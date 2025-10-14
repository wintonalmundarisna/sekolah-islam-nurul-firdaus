<?php

namespace App\Filament\Smp\Resources\KegiatanTahunanSmpResource\Pages;

use App\Filament\Smp\Resources\KegiatanTahunanSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Table;

class CreateKegiatanTahunanSmp extends CreateRecord
{
    protected static string $resource = KegiatanTahunanSmpResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/kegiatan-tahunan-smp')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
