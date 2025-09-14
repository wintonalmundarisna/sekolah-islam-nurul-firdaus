<?php

namespace App\Filament\Resources\PesertaDidikResource\Pages;

use App\Filament\Resources\PesertaDidikResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;

class CreatePesertaDidik extends CreateRecord
{
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if ($data) {
            $fieldsToPrefix = [
                'nipd',
                'nisn',
                'nik',
                'telepon',
                'hp',
                'skhun',
                'no-kps',
                'nik-ayah',
                'hp-ayah',
                'nik-ibu',
                'hp-ibu',
                'nik-wali',
                'hp-wali',
                'no-ujian-nasional',
                'no-kip',
                'no-kks',
                'no-rekening-bank',
                'lintang',
                'bujur',
                'no-kk',
            ];
        
            foreach ($fieldsToPrefix as $field) {
                if (!empty($data[$field]) && !str_starts_with($data[$field], '@')) {
                    $data[$field] = '@ ' . $data[$field];
                }
            }
        }
    
        return $data;
    }
    
    protected static string $resource = PesertaDidikResource::class;

    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/peserta-didik')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

// done
