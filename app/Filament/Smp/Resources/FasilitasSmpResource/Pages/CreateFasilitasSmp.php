<?php

namespace App\Filament\Smp\Resources\FasilitasSmpResource\Pages;

use App\Filament\Smp\Resources\FasilitasSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;

class CreateFasilitasSmp extends CreateRecord
{
    protected static string $resource = FasilitasSmpResource::class;
    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/fasilitas-smp')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
