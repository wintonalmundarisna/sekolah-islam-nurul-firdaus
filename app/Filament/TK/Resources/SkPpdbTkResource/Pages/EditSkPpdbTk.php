<?php

namespace App\Filament\TK\Resources\SkPpdbTkResource\Pages;

use App\Filament\TK\Resources\SkPpdbTkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Resources\Pages\Page;

class EditSkPpdbTk extends EditRecord
{
    protected static string $resource = SkPpdbTkResource::class;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
