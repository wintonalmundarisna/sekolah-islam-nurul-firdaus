<?php

namespace App\Filament\TK\Resources\MunaqosyahTkResource\Pages;

use App\Filament\TK\Resources\MunaqosyahTkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMunaqosyahTk extends EditRecord
{
    protected static string $resource = MunaqosyahTkResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
