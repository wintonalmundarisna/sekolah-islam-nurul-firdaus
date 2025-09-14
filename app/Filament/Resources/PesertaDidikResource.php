<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PesertaDidikResource\Pages;
use App\Filament\Resources\PesertaDidikResource\RelationManagers;
use App\Models\PesertaDidik;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextArea;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Model;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Illuminate\Support\Str;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;
use pxlrbt\FilamentExcel\Exports\ExcelExport;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\BulkAction;
use ZipStream\ZipStream;
use ZipStream\Option\Archive as ZipStreamOptions;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\File;

class PesertaDidikResource extends Resource
{
    protected static ?string $model = PesertaDidik::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $slug = 'peserta-didik';
    protected static ?string $navigationLabel = 'Peserta Didik';
    protected static ?string $navigationGroup = 'Kesiswaan';
    protected static ?string $label = 'Data Peserta Didik';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make()
                    ->schema([
                        // FileUpload::make('foto')
                        //     ->label('Foto Peserta Didik')
                        //     ->image()
                        //     ->disk('public')
                        //     ->directory('peserta-didik')
                        //     ->columnSpanFull()
                        //     ->imageEditorAspectRatios([
                        //         null, // ada button bebas crop
                        //         '16:9',
                        //         '4:3',
                        //         '1:1',
                        //     ])
                        //     ->imageEditor()
                        //     ->getUploadedFileNameForStorageUsing(
                        //         fn(TemporaryUploadedFile $file, $component): string => 
                        //             substr(Str::uuid(), 0, 5)             // 5 digit UUID
                        //             . '-foto-'                             // jenis file
                        //             . str($component->getLivewire()->data['nama'] ?? 'tanpa-nama')->slug('-') // nama peserta
                        //             . '.' . $file->getClientOriginalExtension() // ekstensi
                        //     )
                        //     ->enableDownload()
                        //     ->imageEditorMode(2),
                        FileUpload::make('foto')
                            ->label('Foto Peserta Didik')
                            ->image()
                            ->disk('local')
                            ->directory('private/foto-peserta-didik')
                            ->columnSpanFull()
                            ->imageEditorAspectRatios([
                                null, // ada button bebas crop
                                '16:9',
                                '4:3',
                                '1:1',
                            ])
                            ->imageEditor()
                            ->getUploadedFileNameForStorageUsing(
                                fn(TemporaryUploadedFile $file, $component): string => 
                                    substr(Str::uuid(), 0, 5)             // 5 digit UUID
                                    . '-foto-'                             // jenis file
                                    . str($component->getLivewire()->data['nama'] ?? 'tanpa-nama')->slug('-') // nama peserta
                                    . '.' . $file->getClientOriginalExtension() // ekstensi
                            )
                            ->visibility('private')
                            ->getUploadedFileUsing(function ($file) {
                                $path = 'private/foto-peserta-didik/' . basename($file);
                        
                                if (!Storage::disk('local')->exists($path)) {
                                    return null;
                                }
                        
                                return [
                                    'name' => basename($file),
                                    'size' => Storage::disk('local')->size($path),
                                    'url' => route('preview.gambar', ['jenis' => 'foto', 'filename' => basename($file)])
                                ];
                            })
                            ->enableDownload()
                            ->imageEditorMode(2),
                        TextInput::make('nama')
                            ->required()
                            ->validationMessages([
                                'required' => 'Wajib diisi!',
                            ]),
                        TextInput::make('nipd')
                            ->label('NIPD'),
                            // ->label('NIPD (simbol @ otomatis terbuat, jangan hapus bila ada)'),
                        Radio::make('jk')
                            ->options([
                                'Laki-laki' => 'Laki-laki',
                                'Perempuan' => 'Perempuan',
                            ])
                            ->required()
                            ->validationMessages([
                                'required' => 'Pilih salah satu !'
                            ])
                            ->inline()
                            ->inlineLabel(false)
                            ->label('Jenis Kelamin'),
                        TextInput::make('nisn')                            
                            ->label('NISN'),
                            // ->label('NISN (simbol @ otomatis terbuat, jangan hapus bila ada)'),
                        TextInput::make('tempat-lahir')
                            ->required()
                            ->validationMessages([
                                'required' => 'Wajib diisi!',
                            ])
                            ->label('Tempat Lahir'),
                        DatePicker::make('tanggal-lahir')
                            ->label('Tanggal Lahir')
                            ->required()
                            ->validationMessages([
                                'required' => 'Wajib diisi!',
                            ]),
                        TextInput::make('nik')
                            ->validationMessages([
                                'max_digits' => 'Tidak boleh lebih dari 50 angka'
                            ])
                            ->label('NIK'),
                            // ->label('NIK (simbol @ otomatis terbuat, jangan hapus bila ada)'),
                        TextInput::make('agama'),
                        TextInput::make('alamat')
                            ->required()
                            ->validationMessages([
                                'required' => 'Wajib diisi!',
                            ])
                            ->columnSpanFull(),
                        TextInput::make('rt')
                            ->label('RT')
                            ->numeric(),
                        TextInput::make('rw')
                            ->label('RW')
                            ->numeric(),
                        TextInput::make('dusun'),
                        TextInput::make('kelurahan'),
                        TextInput::make('kecamatan'),
                        TextInput::make('kode-pos')
                            ->label('Kode Pos'),
                        TextInput::make('jenis-tinggal')
                            ->required()
                            ->validationMessages([
                                'required' => 'Wajib diisi!',
                            ])
                            ->label('Jenis Tinggal'),
                        TextInput::make('alat-transportasi')            
                            ->label('Alat Transportasi'),
                        TextInput::make('telepon')
                            ->label('Telepon'),
                            // ->label('Telepon (simbol @ otomatis terbuat, jangan hapus bila ada)'),
                        TextInput::make('hp')
                            ->label('Nomor HP'),
                            // ->label('Nomor HP (simbol @ otomatis terbuat, jangan hapus bila ada)'),
                        TextInput::make('email')
                            ->email(),
                        TextInput::make('skhun')
                            ->label('SKHUN'),
                        Radio::make('penerima-kps')
                            ->options([
                                'Ya' => 'Ya',
                                'Tidak' => 'Tidak',
                            ])
                            ->validationMessages([
                                'required' => 'Pilih salah satu !'
                            ])
                            ->inline()
                            ->inlineLabel(false)    
                            ->label('Penerima KPS'),
                        TextInput::make('no-kps')
                            ->label('No KPS'),
                            // ->label('No KPS (simbol @ otomatis terbuat, jangan hapus bila ada)'),
                        Section::make('Data Ayah')
                            ->schema([
                                TextInput::make('nama-ayah')
                                    ->label('Nama Ayah'),
                                TextInput::make('tahun-lahir-ayah')
                                    ->label('Tahun Lahir Ayah'),
                                TextInput::make('hp-ayah')
                                    ->label('No HP Ayah'),
                                    // ->label('No HP Ayah (simbol @ otomatis terbuat, jangan hapus bila ada)'),
                                Select::make('jenjang-pendidikan-ayah')
                                    ->options([
                                        'Tidak Sekolah' => 'Tidak Sekolah',
                                        'SD/Sederajat' => 'SD/Sederajat',
                                        'SMP/Sederajat' => 'SMP/Sederajat',
                                        'SMA/Sederajat' => 'SMA/Sederajat',
                                        'D1' => 'D1',
                                        'D2' => 'D2',
                                        'D3' => 'D3',
                                        'D4' => 'D4',
                                        'S1' => 'S1',
                                        'S2' => 'S2',
                                        'S3' => 'S3',
                                    ])
                                    ->label('Jenjang Pendidikan Ayah'),
                                TextInput::make('pekerjaan-ayah')
                                    ->label('Pekerjaan Ayah'),
                                Select::make('penghasilan-ayah')
                                    ->options([
                                        'Kurang dari Rp. 500.000' => 'Kurang dari Rp. 500.000',
                                        'Rp. 500.000 - Rp. 999.999' => 'Rp. 500.000 - Rp. 999.999',
                                        'Rp. 1.000.000 - Rp. 1.999.999' => 'Rp. 1.000.000 - Rp. 1.999.999',
                                        'Rp. 2.000.000 - Rp. 4.999.999' => 'Rp. 2.000.000 - Rp. 4.999.999',
                                        'Rp. 5.000.000 - Rp. 9.999.999' => 'Rp. 5.000.000 - Rp. 9.999.999',
                                        'Rp. 10.000.000 - Rp. 19.999.999' => 'Rp. 10.000.000 - Rp. 19.999.999',
                                        'Diatas Rp. 20.000.000' => 'Diatas Rp. 20.000.000',
                                    ])
                                    // ->prefix('Rp')
                                    // ->currencyMask(thousandSeparator: '.', decimalSeparator: ',', precision: 2)
                                    ->label('Penghasilan Ayah'),
                                TextInput::make('nik-ayah')
                                    // ->unique()
                                    ->validationMessages([
                                        // 'unique' => 'NIK sudah ada',
                                        'max_digits' => 'Tidak boleh lebih dari 50 angka'
                                    ])
                                    ->label('NIK Ayah'),
                                    // ->label('NIK Ayah (simbol @ otomatis terbuat, jangan hapus bila ada)'),
                                FileUpload::make('foto-ktp-ayah')
                                    ->label('Foto KTP Ayah')
                                    ->image()
                                    ->disk('local')
                                    ->directory('private/ortu-peserta-didik')
                                    ->columnSpanFull()
                                    ->imageEditorAspectRatios([
                                        null, // ada button bebas crop
                                        '16:9',
                                        '4:3',
                                        '1:1',
                                    ])
                                    ->imageEditor()
                                    ->getUploadedFileNameForStorageUsing(
                                        fn(TemporaryUploadedFile $file, $component): string => 
                                            substr(Str::uuid(), 0, 5)             // 5 digit UUID
                                            . '-ktp-ayah-'                             // jenis file
                                            . str($component->getLivewire()->data['nama'] ?? 'tanpa-nama')->slug('-') // nama peserta
                                            . '.' . $file->getClientOriginalExtension() // ekstensi
                                    )                                    
                                    ->visibility('private')
                                    ->getUploadedFileUsing(function ($file) {
                                        $path = 'private/ortu-peserta-didik/' . basename($file);
                                
                                        if (!Storage::disk('local')->exists($path)) {
                                            return null;
                                        }
                                
                                        return [
                                            'name' => basename($file),
                                            'size' => Storage::disk('local')->size($path),
                                            // 'url'  => route('preview.gambar', ['filename' => basename($file)]),
                                            'url' => route('preview.gambar', ['jenis' => 'ktp', 'filename' => basename($file)])
                                        ];
                                    })
                                    ->enableDownload()
                                    ->imageEditorMode(2),
                            ]),
                        Section::make('Data Ibu')
                            ->schema([
                                TextInput::make('nama-ibu')
                                    ->required()
                                    ->validationMessages([
                                        'required' => 'Wajib diisi!',
                                    ])
                                    ->label('Nama Ibu'),
                                TextInput::make('tahun-lahir-ibu')
                                    ->label('Tahun Lahir Ibu'),
                                TextInput::make('hp-ibu')
                                    ->label('No HP Ibu'),
                                    // ->label('No HP Ibu (simbol @ otomatis terbuat, jangan hapus bila ada)'),
                                Select::make('jenjang-pendidikan-ibu')
                                    ->options([
                                        'Tidak Sekolah' => 'Tidak Sekolah',
                                        'SD/Sederajat' => 'SD/Sederajat',
                                        'SMP/Sederajat' => 'SMP/Sederajat',
                                        'SMA/Sederajat' => 'SMA/Sederajat',
                                        'D1' => 'D1',
                                        'D2' => 'D2',
                                        'D3' => 'D3',
                                        'D4' => 'D4',
                                        'S1' => 'S1',
                                        'S2' => 'S2',
                                        'S3' => 'S3',
                                    ])
                                    ->label('Jenjang Pendidikan Ibu'),
                                TextInput::make('pekerjaan-ibu')
                                    ->required()
                                    ->validationMessages([
                                        'required' => 'Wajib diisi!',
                                    ])
                                    ->label('Pekerjaan Ibu'),
                                Select::make('penghasilan-ibu')
                                    ->options([
                                        'Kurang dari Rp. 500.000' => 'Kurang dari Rp. 500.000',
                                        'Rp. 500.000 - Rp. 999.999' => 'Rp. 500.000 - Rp. 999.999',
                                        'Rp. 1.000.000 - Rp. 1.999.999' => 'Rp. 1.000.000 - Rp. 1.999.999',
                                        'Rp. 2.000.000 - Rp. 4.999.999' => 'Rp. 2.000.000 - Rp. 4.999.999',
                                        'Rp. 5.000.000 - Rp. 9.999.999' => 'Rp. 5.000.000 - Rp. 9.999.999',
                                        'Rp. 10.000.000 - Rp. 19.999.999' => 'Rp. 10.000.000 - Rp. 19.999.999',
                                        'Diatas Rp. 20.000.000' => 'Diatas Rp. 20.000.000',
                                    ])
                                    // ->prefix('Rp')
                                    // ->currencyMask(thousandSeparator: '.', decimalSeparator: ',', precision: 2)
                                    ->label('Penghasilan Ibu'),
                                TextInput::make('nik-ibu')
                                    ->validationMessages([
                                        'max_digits' => 'Tidak boleh lebih dari 50 angka'
                                    ])
                                    ->label('NIK Ibu'),
                                    // ->label('NIK Ibu (simbol @ otomatis terbuat, jangan hapus bila ada)'),
                                FileUpload::make('foto-ktp-ibu')
                                    ->label('Foto KTP Ibu')
                                    ->image()
                                    ->disk('local')
                                    ->directory('private/ortu-peserta-didik')
                                    ->columnSpanFull()
                                    ->imageEditorAspectRatios([
                                        null, // ada button bebas crop
                                        '16:9',
                                        '4:3',
                                        '1:1',
                                    ])
                                    ->imageEditor()
                                    ->getUploadedFileNameForStorageUsing(
                                        fn(TemporaryUploadedFile $file, $component): string => 
                                            substr(Str::uuid(), 0, 5)             // 5 digit UUID
                                            . '-ktp-ibu-'                             // jenis file
                                            . str($component->getLivewire()->data['nama'] ?? 'tanpa-nama')->slug('-') // nama peserta
                                            . '.' . $file->getClientOriginalExtension() // ekstensi
                                    )                                    
                                    ->visibility('private')
                                    ->getUploadedFileUsing(function ($file) {
                                        $path = 'private/ortu-peserta-didik/' . basename($file);
                                
                                        if (!Storage::disk('local')->exists($path)) {
                                            return null;
                                        }
                                
                                        return [
                                            'name' => basename($file),
                                            'size' => Storage::disk('local')->size($path),
                                            // 'url'  => route('preview.gambar', ['filename' => basename($file)]),
                                            'url' => route('preview.gambar', ['jenis' => 'ktp', 'filename' => basename($file)])
                                        ];
                                    })
                                    ->enableDownload()
                                    ->imageEditorMode(2),
                            ]),
                        Section::make('Data Wali')
                            ->schema([
                                TextInput::make('nama-wali')
                                    ->label('Nama Wali'),
                                TextInput::make('tahun-lahir-wali')
                                    ->label('Tahun Lahir Wali'),
                                TextInput::make('hp-wali')
                                    ->label('No HP Wali'),
                                    // ->label('No HP Wali (simbol @ otomatis terbuat, jangan hapus bila ada)'),
                                Select::make('jenjang-pendidikan-wali')
                                    ->options([
                                        'Tidak Sekolah' => 'Tidak Sekolah',
                                        'SD/Sederajat' => 'SD/Sederajat',
                                        'SMP/Sederajat' => 'SMP/Sederajat',
                                        'SMA/Sederajat' => 'SMA/Sederajat',
                                        'D1' => 'D1',
                                        'D2' => 'D2',
                                        'D3' => 'D3',
                                        'D4' => 'D4',
                                        'S1' => 'S1',
                                        'S2' => 'S2',
                                        'S3' => 'S3',
                                    ])
                                    ->label('Jenjang Pendidikan Wali'),
                                TextInput::make('pekerjaan-wali')
                                    ->label('Pekerjaan Wali'),
                                Select::make('penghasilan-wali')
                                    ->options([
                                        'Kurang dari Rp. 500.000' => 'Kurang dari Rp. 500.000',
                                        'Rp. 500.000 - Rp. 999.999' => 'Rp. 500.000 - Rp. 999.999',
                                        'Rp. 1.000.000 - Rp. 1.999.999' => 'Rp. 1.000.000 - Rp. 1.999.999',
                                        'Rp. 2.000.000 - Rp. 4.999.999' => 'Rp. 2.000.000 - Rp. 4.999.999',
                                        'Rp. 5.000.000 - Rp. 9.999.999' => 'Rp. 5.000.000 - Rp. 9.999.999',
                                        'Rp. 10.000.000 - Rp. 19.999.999' => 'Rp. 10.000.000 - Rp. 19.999.999',
                                        'Diatas Rp. 20.000.000' => 'Diatas Rp. 20.000.000',
                                    ])
                                    // ->prefix('Rp')
                                    // ->currencyMask(thousandSeparator: '.', decimalSeparator: ',', precision: 2)
                                    ->label('Penghasilan Wali'),
                                TextInput::make('nik-wali')
                                    ->validationMessages([
                                        'max_digits' => 'Tidak boleh lebih dari 50 angka'
                                    ])
                                    ->label('NIK Wali'),
                                    // ->label('NIK Wali (simbol @ otomatis terbuat, jangan hapus bila ada)'),
                                FileUpload::make('foto-ktp-wali')
                                    ->label('Foto KTP Wali')
                                    ->image()
                                    ->disk('local')
                                    ->directory('private/ortu-peserta-didik')
                                    ->columnSpanFull()
                                    ->imageEditorAspectRatios([
                                        null, // ada button bebas crop
                                        '16:9',
                                        '4:3',
                                        '1:1',
                                    ])
                                    ->imageEditor()
                                    ->getUploadedFileNameForStorageUsing(
                                        fn(TemporaryUploadedFile $file, $component): string => 
                                            substr(Str::uuid(), 0, 5)             // 5 digit UUID
                                            . '-ktp-wali-'                             // jenis file
                                            . str($component->getLivewire()->data['nama'] ?? 'tanpa-nama')->slug('-') // nama peserta
                                            . '.' . $file->getClientOriginalExtension() // ekstensi
                                    )                                    
                                    ->visibility('private')
                                    ->getUploadedFileUsing(function ($file) {
                                        $path = 'private/ortu-peserta-didik/' . basename($file);
                                
                                        if (!Storage::disk('local')->exists($path)) {
                                            return null;
                                        }
                                
                                        return [
                                            'name' => basename($file),
                                            'size' => Storage::disk('local')->size($path),
                                            // 'url'  => route('preview.ktp', ['filename' => basename($file)]),
                                            'url' => route('preview.gambar', ['jenis' => 'ktp', 'filename' => basename($file)])
                                        ];
                                    })
                                    ->enableDownload()
                                    ->imageEditorMode(2),
                            ]),
                        Select::make('rombel-saat-ini')
                            ->options([
                                'Kelas 1A' => 'Kelas 1A',
                                'Kelas 2' => 'Kelas 2',
                                'Kelas 3' => 'Kelas 3',
                                'Kelas 4' => 'Kelas 4',
                                'Kelas 5' => 'Kelas 5',
                                'Kelas 6' => 'Kelas 6',
                            ])
                            ->label('Rombel Saat Ini'),
                        TextInput::make('no-ujian-nasional')
                            ->label('Nomor Ujian Nasional'),
                            // ->label('Nomor Ujian Nasional (simbol @ otomatis terbuat, jangan hapus bila ada)'),
                        TextInput::make('no-seri-ijazah')
                            ->label('Nomor Seri Ijazah'),
                        Radio::make('penerima-kip')
                            ->options([
                                'Ya' => 'Ya',
                                'Tidak' => 'Tidak',
                            ])
                            ->validationMessages([
                                'required' => 'Pilih salah satu !'
                            ])
                            ->inline()
                            ->inlineLabel(false)
                            ->label('Penerima KIP'),
                        TextInput::make('no-kip')
                            ->label('Nomor KIP'),
                            // ->label('Nomor KIP (simbol @ otomatis terbuat, jangan hapus bila ada)'),
                        TextInput::make('nama-di-kip')
                            ->label('Nama KIP'),
                        TextInput::make('no-kks')
                            ->label('Nomor KKS'),
                            // ->label('Nomor KKS (simbol @ otomatis terbuat, jangan hapus bila ada)'),
                        TextInput::make('no-akta-lahir')
                            ->label('Nomor Registrasi Akte Lahir'),
                        FileUpload::make('foto-akte')
                            ->label('Foto Akte Lahir')
                            ->image()
                            ->disk('local')
                            ->directory('private/akte-peserta-didik')
                            ->columnSpanFull()
                            ->imageEditorAspectRatios([
                                null, // ada button bebas crop
                                '16:9',
                                '4:3',
                                '1:1',
                            ])
                            ->imageEditor()
                            ->getUploadedFileNameForStorageUsing(
                                fn(TemporaryUploadedFile $file, $component): string => 
                                    substr(Str::uuid(), 0, 5)             // 5 digit UUID
                                    . '-akte-'                             // jenis file
                                    . str($component->getLivewire()->data['nama'] ?? 'tanpa-nama')->slug('-') // nama peserta
                                    . '.' . $file->getClientOriginalExtension() // ekstensi
                            )                                    
                            ->visibility('private')
                            ->getUploadedFileUsing(function ($file) {
                                $path = 'private/akte-peserta-didik/' . basename($file);
                        
                                if (!Storage::disk('local')->exists($path)) {
                                    return null;
                                }
                        
                                return [
                                    'name' => basename($file),
                                    'size' => Storage::disk('local')->size($path),
                                    // 'url'  => route('preview.akte', ['filename' => basename($file)]),
                                    'url' => route('preview.gambar', ['jenis' => 'akte', 'filename' => basename($file)])
                                ];
                            })
                            ->enableDownload()
                            ->imageEditorMode(2),
                        TextInput::make('bank')
                            ->label('Nama Bank'),
                        TextInput::make('no-rekening-bank')
                            ->label('Nomor Rekening Bank'),
                            // ->label('Nomor Rekening Bank (simbol @ otomatis terbuat, jangan hapus bila ada)'),
                        TextInput::make('rekening-atas-nama')
                            ->label('Rekening Atas Nama'),
                        Radio::make('layak-pip')
                            ->options([
                                'Ya' => 'Ya',
                                'Tidak' => 'Tidak',
                            ])
                            ->validationMessages([
                                'required' => 'Pilih salah satu !'
                            ])
                            ->inline()
                            ->inlineLabel(false)
                            ->label('Layak PIP Usulan dari sekolah'),
                        Select::make('alasan-layak-pip')
                            ->options([
                                'Pemegang PKH/KPS/KKS' => 'Pemegang PKH/KPS/KKS',
                                'Siwa Miskin/Rentan Miskin' => 'Siwa Miskin/Rentan Miskin',
                            ])
                            ->label('Alasan Layak PIP'),
                        Radio::make('kebutuhan-khusus')
                            ->options([
                                'Ada' => 'Ada',
                                'Tidak Ada' => 'Tidak Ada',
                            ])
                            ->validationMessages([
                                'required' => 'Pilih salah satu !'
                            ])
                            ->inline()
                            ->inlineLabel(false)
                            ->label('Kebutuhan Khusus'),
                        TextInput::make('sekolah-asal')
                            ->label('Sekolah Asal'),
                        TextInput::make('anak-ke-berapa')
                            ->label('Anak Ke Berapa')
                            ->numeric(),
                        TextInput::make('lintang')
                          ->label('Lintang'),
                        //   ->label('Lintang (simbol @ otomatis terbuat, jangan hapus bila ada)'),
                        TextInput::make('bujur')
                            ->label('Bujur'),
                            // ->label('Bujur (simbol @ otomatis terbuat, jangan hapus bila ada)'),
                        TextInput::make('no-kk')
                            ->validationMessages([
                                'max_digits' => 'Tidak boleh lebih dari 50 angka'
                            ])
                            ->label('Nomor KK'),
                            // ->label('Nomor KK (simbol @ otomatis terbuat, jangan hapus bila ada)'),
                        FileUpload::make('foto-kk')
                            ->label('Foto KK')
                            ->image()
                            ->disk('local')
                            ->directory('private/kk-peserta-didik')
                            ->columnSpanFull()
                            ->imageEditorAspectRatios([
                                null, // ada button bebas crop
                                '16:9',
                                '4:3',
                                '1:1',
                            ])
                            ->imageEditor()
                            ->getUploadedFileNameForStorageUsing(
                                fn(TemporaryUploadedFile $file, $component): string => 
                                    substr(Str::uuid(), 0, 5)             // 5 digit UUID
                                    . '-kk-'                             // jenis file
                                    . str($component->getLivewire()->data['nama'] ?? 'tanpa-nama')->slug('-') // nama peserta
                                    . '.' . $file->getClientOriginalExtension() // ekstensi
                            )                                    
                            ->visibility('private')
                            ->getUploadedFileUsing(function ($file) {
                                $path = 'private/kk-peserta-didik/' . basename($file);
                        
                                if (!Storage::disk('local')->exists($path)) {
                                    return null;
                                }
                        
                                return [
                                    'name' => basename($file),
                                    'size' => Storage::disk('local')->size($path),
                                    // 'url'  => route('preview.kk', ['filename' => basename($file)]),
                                    'url' => route('preview.gambar', ['jenis' => 'kk', 'filename' => basename($file)])
                                ];
                            })
                            ->enableDownload()
                            ->imageEditorMode(2),
                        TextInput::make('berat-badan')
                            ->label('Berat Badan')
                            ->required()
                            ->validationMessages([
                                'required' => 'Wajib diisi!',
                            ])
                            ->numeric(),
                        TextInput::make('tinggi-badan')
                            ->label('Tinggi Badan')
                            ->required()
                            ->validationMessages([
                                'required' => 'Wajib diisi!',
                            ])
                            ->numeric(),
                        TextInput::make('lingkar-kepala')
                            ->label('Lingkar Kepala')
                            ->numeric(),
                        TextInput::make('jml-saudara-kandung')
                            ->label('Jumlah Saudara Kandung')
                            ->numeric(),
                        TextInput::make('jarak-ke-sekolah')
                            ->label('Jarak Rumah Ke Sekolah KM')
                            ->numeric(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('foto')
                    // ->circular(),
                    ->getStateUsing(fn ($record) => $record->getPreviewUrl('foto', 'foto')),
                    // ->defaultImageUrl(asset('assets/default-teacher.jpg')), // udah dipasang di model
                TextColumn::make('nama')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('nipd')
                    ->label('NIPD')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('nisn')
                    ->label('NISN')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('rombel-saat-ini')
                    ->label('Rombel')
                    ->sortable()
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make()
                    ->color('warning'),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    ExportBulkAction::make()
                        ->label('Export Data')
                        ->icon('heroicon-o-document-text') // Menambahkan ikon 
                        ->exports([
                            ExcelExport::make()
                                ->askForFilename()
                                // ->askForWriterType()
                                ->fromModel(PesertaDidik::class)
                                ->except(['id', 'created_at', 'updated_at']),
                        ]),
                        // bersihkan cache
                        // ->after(function () {
                        //     $files = File::allFiles(storage_path('framework/cache/data'));
                    
                        //     foreach ($files as $file) {
                        //         if ($file->getMTime() < now()->subMinutes(5)->timestamp) {
                        //             File::delete($file);
                        //         }
                        //     }
                        // }),
                    
                BulkAction::make('exportImages')
                    ->label('Export Gambar')
                    ->icon('heroicon-o-photo')
                    ->requiresConfirmation()
                    ->action(function ($records, $action) {
                        $zip = new \ZipArchive();
                        $zipFileName = tempnam(sys_get_temp_dir(), 'images') . '.zip';

                        if ($zip->open($zipFileName, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === TRUE) {
                            foreach ($records as $record) {
                                $fields = [
                                    // 'foto'          => 'public',
                                    'foto'          => 'local',
                                    'foto-akte'     => 'local',
                                    'foto-kk'       => 'local',
                                    'foto-ktp-ayah' => 'local',
                                    'foto-ktp-ibu'  => 'local',
                                    'foto-ktp-wali'  => 'local',
                                ];

                                foreach ($fields as $field => $disk) {
                                    if (!empty($record->{$field})) {
                                        $relativePath = $record->{$field};

                                        $imagePath = ($disk === 'public')
                                            ? storage_path('app/public/' . $relativePath)
                                            : storage_path('app/' . $relativePath);

                                        if (file_exists($imagePath) && is_readable($imagePath)) {
                                            // Ganti slash '/' dengan underscore '_' untuk nama file di ZIP
                                            // $fileNameInZip = str_replace('/', '_', $relativePath);
                                            $fileNameInZip = str_replace('/', '_', $relativePath);

                                            if (!$zip->addFile($imagePath, $fileNameInZip)) {
                                                error_log("Gagal menambahkan file $imagePath ke ZIP");
                                            }
                                        } else {
                                            error_log("File tidak ditemukan atau tidak bisa dibaca: $imagePath");
                                        }
                                    }
                                }
                            }

                            $zip->close();

                            if (file_exists($zipFileName)) {
                                return response()->download($zipFileName)->deleteFileAfterSend(true);
                            } else {
                                $action->failureNotification(
                                    Notification::make()
                                        ->title('File ZIP tidak ditemukan')
                                        ->body('File ZIP gagal dibuat.')
                                        ->danger()
                                );
                            }
                        } else {
                            $action->failureNotification(
                                Notification::make()
                                    ->title('ZIP gagal dibuka')
                                    ->body('Tidak bisa membuka file ZIP.')
                                    ->danger()
                            );
                        }
                        
                    }),
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPesertaDidiks::route('/'),
            'create' => Pages\CreatePesertaDidik::route('/create'),
            'edit' => Pages\EditPesertaDidik::route('/{record}/edit'),
        ];
    }
}

// done