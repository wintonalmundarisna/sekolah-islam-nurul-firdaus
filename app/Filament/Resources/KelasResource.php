<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KelasResource\Pages;
use App\Filament\Resources\KelasResource\RelationManagers;
use App\Models\Kelas;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Section;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Illuminate\Support\Str;
use Illuminate\Support\HtmlString;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Actions\ViewAction;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;
use pxlrbt\FilamentExcel\Exports\ExcelExport;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\BulkAction;
use ZipStream\ZipStream;
use ZipStream\Option\Archive as ZipStreamOptions;
use Filament\Notifications\Notification;
use Filament\Forms\Components\Select;
use App\Models\Guru;

class KelasResource extends Resource
{
    protected static ?string $model = Kelas::class;

    protected static ?string $slug = 'kelas';
    protected static ?string $label = 'Data Kelas';
    protected static ?string $navigationLabel = 'Kelas';
    protected static ?int $navigationSort = 3;
    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';
    protected static ?string $navigationGroup = 'Kesiswaan SD';
    protected static ?string $panel = 'Kelas';


    public static function form(Form $form): Form
    {
        return $form
        ->schema([
            Section::make('')
                ->schema([
                    TextInput::make('tingkatan')
                        ->required()
                        ->validationMessages([
                            'required' => 'Kolom harus diisi !'
                        ]),
                    TextInput::make('nama_kelas')
                        ->label('Nama Kelas'),                        
                    TextInput::make('rombel')
                        ->required()
                        ->validationMessages([
                            'required' => 'Kolom harus diisi !'
                        ]),        
                    Select::make('guru_id')
                        ->label('Wali Kelas')
                        ->relationship('waliKelas', 'nama')
                        ->searchable()
                        ->preload()
                        ->required()
                    
                ])
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
        ->columns([
            Tables\Columns\TextColumn::make('tingkatan')
                ->sortable()
                ->searchable(),

            Tables\Columns\TextColumn::make('nama_kelas')
                ->label('Nama Kelas')
                ->sortable()
                ->searchable(),
            
            Tables\Columns\TextColumn::make('rombel')
                ->sortable()
                ->searchable(),
            
            Tables\Columns\TextColumn::make('waliKelas.nama')
                ->label('Wali Kelas')
                ->limit(25)
                ->sortable()
                ->searchable(),
            
            Tables\Columns\TextColumn::make('jumlah_siswa')
                ->label('Jumlah Siswa')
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
            'index' => Pages\ListKelas::route('/'),
            'create' => Pages\CreateKelas::route('/create'),
            'edit' => Pages\EditKelas::route('/{record}/edit'),
        ];
    }
}
