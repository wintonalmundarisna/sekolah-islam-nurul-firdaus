<?php

namespace App\Filament\Resources\PesanResource\Pages;

use App\Filament\Resources\PesanResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreatePesan extends CreateRecord
{
    protected static string $resource = PesanResource::class;
    protected static bool $canCreateAnother = false;
    // public function table(Table $table): Table
    // {
    //     return $table->headerActions([
    //         CreateAction::make()->cancelAction(
    //             fn() => redirect('/peserta-didik')
    //         ),
    //     ]);
    // }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
