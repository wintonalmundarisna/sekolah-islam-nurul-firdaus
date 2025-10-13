<?php

namespace App\Filament\Smp\Resources\PesantrenKilatSmpResource\Pages;

use App\Filament\Smp\Resources\PesantrenKilatSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;

class CreatePesantrenKilatSmp extends CreateRecord
{
    protected static string $resource = PesantrenKilatSmpResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/pesantren-kilat-smp')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
