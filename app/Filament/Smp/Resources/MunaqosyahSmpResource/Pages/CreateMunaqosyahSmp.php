<?php

namespace App\Filament\Smp\Resources\MunaqosyahSmpResource\Pages;

use App\Filament\Smp\Resources\MunaqosyahSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;

class CreateMunaqosyahSmp extends CreateRecord
{
    protected static string $resource = MunaqosyahSmpResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/munaqosyah-smp')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
