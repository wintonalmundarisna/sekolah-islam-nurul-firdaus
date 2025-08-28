<?php

namespace App\Filament\Resources\TenagaKependidikanResource\Pages;

use App\Filament\Resources\TenagaKependidikanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTenagaKependidikan extends EditRecord
{
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $fieldsToCheck = [
            'nuptk',
            'hp',
            'telepon',
            'nip',
            'nip_suami_istri',
            'npwp',
            'no_rekening',
            'nik',
            'no_kk',
            'karpeg',
            'karis_karsu',
            'lintang',
            'bujur',
            'nuks',
        ];
    
        foreach ($fieldsToCheck as $field) {
            if (isset($data[$field]) && !str_starts_with($data[$field], '@')) {
                $data[$field] = '@ ' . $data[$field];
            }
        }
    
        return $data;
    }
    
    protected static string $resource = TenagaKependidikanResource::class;

    protected static bool $canCreateAnother = false;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
