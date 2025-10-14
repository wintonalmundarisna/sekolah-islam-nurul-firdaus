<?php

namespace App\Filament\Smp\Resources\WorkshopSmpResource\Pages;

use App\Filament\Smp\Resources\WorkshopSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;
use Illuminate\Support\Str;

class CreateWorkshopSmp extends CreateRecord
{
    protected static string $resource = WorkshopSmpResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/workshop-smp')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
