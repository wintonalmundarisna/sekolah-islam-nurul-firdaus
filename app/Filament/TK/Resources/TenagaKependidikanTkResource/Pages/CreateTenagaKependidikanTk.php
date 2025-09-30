<?php

namespace App\Filament\TK\Resources\TenagaKependidikanTkResource\Pages;

use App\Filament\TK\Resources\TenagaKependidikanTkResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;

class CreateTenagaKependidikanTk extends CreateRecord
{
    protected static string $resource = TenagaKependidikanTkResource::class;
    protected static bool $canCreateAnother = false;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if ($data) {
            $fieldsToPrefix = [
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
        
            foreach ($fieldsToPrefix as $field) {
                if (!empty($data[$field]) && !str_starts_with($data[$field], "'")) {
                    $data[$field] = "' " . $data[$field];
                }
            }
        }

        return $data;
    }

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/tenaga-kependidikan-tk')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
