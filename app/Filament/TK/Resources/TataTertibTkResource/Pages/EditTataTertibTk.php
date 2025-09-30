<?php

namespace App\Filament\TK\Resources\TataTertibTkResource\Pages;

use App\Filament\TK\Resources\TataTertibTkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTataTertibTk extends EditRecord
{
    protected static string $resource = TataTertibTkResource::class;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
