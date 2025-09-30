<?php

namespace App\Filament\TK\Resources\PenerimaanPpdbTkResource\Pages;

use App\Filament\TK\Resources\PenerimaanPpdbTkResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreatePenerimaanPpdbTk extends CreateRecord
{
    protected static string $resource = PenerimaanPpdbTkResource::class;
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
                if (!empty($data[$field]) && !str_starts_with($data[$field], "'")) {
                    $data[$field] = "' " . $data[$field];
                }
            }
        }
    
        return $data;
    }

    protected static bool $canCreateAnother = false;

    public function table(Table $table): Table
    {
        return $table->headerActions([
            CreateAction::make()->cancelAction(
                fn() => redirect('/penerimaan-ppdb-tk')
            ),
        ]);
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
