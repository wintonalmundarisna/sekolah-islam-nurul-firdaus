<?php

namespace App\Filament\TK\Resources\GuruTkResource\Pages;

use App\Filament\TK\Resources\GuruTkResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;
use Illuminate\Support\Str;

class CreateGuruTk extends CreateRecord
{
    protected static string $resource = GuruTkResource::class;
    protected static bool $canCreateAnother = false;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if ($data) {
            $fieldsToPrefix = [
                'nuptk',
                'nip',
                'telepon',
                'hp',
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
                fn() => redirect('/guru-tk')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
