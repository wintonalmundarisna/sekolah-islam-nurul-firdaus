<?php

namespace App\Filament\Smp\Resources\GuruSmpResource\Pages;

use App\Filament\Smp\Resources\GuruSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditGuruSmp extends EditRecord
{
    protected static string $resource = GuruSmpResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $fieldsToCheck = [
            'nuptk',
            'hp',
            'telepon',
            'nip',
            'nip-suami-istri',
            'npwp',
            'nik',
            'no-kk',
            'no-rekening-bank',
            'karpeg',
            'karis-karsu',
            'lintang',
            'bujur',
            'nuks',
        ];
    
        foreach ($fieldsToCheck as $field) {
            if (isset($data[$field]) && !str_starts_with($data[$field], "'")) {
                $data[$field] = "' " . $data[$field];
            }
        }
    
        return $data;
    }

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
