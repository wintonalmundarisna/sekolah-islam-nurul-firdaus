<?php

namespace App\Filament\TK\Resources;

use App\Filament\TK\Resources\TataTertibTkResource\Pages;
use App\Filament\TK\Resources\TataTertibTkResource\RelationManagers;
use App\Models\TataTertibTk;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Illuminate\Support\Str;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\ToggleColumn;
use Illuminate\Support\Facades\DB;

class TataTertibTkResource extends Resource
{
    protected static ?string $model = TataTertibTk::class;

    protected static ?string $slug = 'tata-tertib-tk';
    protected static ?string $label = 'Data Tata Tertib';
    protected static ?string $navigationLabel = 'Tata Tertib';
    protected static ?int $navigationSort = 3;
    protected static ?string $navigationIcon = 'heroicon-o-scale';
    protected static ?string $panel = 'tk';

    public static function form(Form $form): Form
    {
        return $form
        ->schema([
            Section::make()
                ->schema([
                    Forms\Components\TextInput::make('judul_tata_tertib')
                        ->required()
                        ->label('Judul Tata Tertib')
                        ->maxLength(100),
                    Forms\Components\FileUpload::make('dokumen')
                        ->disk('public')
                        ->validationMessages([
                            'required' => 'Tidak boleh kosong'
                        ])
                        ->directory('tata_tertib')
                        // ->getUploadedFileNameForStorageUsing(
                        //     fn(TemporaryUploadedFile $file): string => (string) str($file->getClientOriginalName())
                        //         ->prepend(substr(Str::uuid(), 0, 5) . '_'),
                        // )
                        ->getUploadedFileNameForStorageUsing(
                            fn(TemporaryUploadedFile $file, $component): string => 
                                substr(Str::uuid(), 0, 5)             // 5 digit UUID
                                . '-foto-'                             // jenis file
                                . str($component->getLivewire()->data['judul_tata_tertib'] ?? 'tanpa-nama')->slug('-') // nama kegiatan
                                . '.' . $file->getClientOriginalExtension() // ekstensi
                        )
                        ->unique()
                        ->openable()
                        ->previewable(true)
                        ->preserveFilenames() // ambil nama file ori
                        ->downloadable()
                        ->required()
                        ->columnSpanFull()
                        ->appendFiles()
                        ->label('File PDF Tata Tertib')
                        ->acceptedFileTypes([
                            'application/pdf', // PDF
                        ]),
                    Toggle::make('is_active')
                        ->hidden()
                        ->default(false),
                ])
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('judul_tata_tertib')
                    ->label('Judul Tata Tertib')
                    ->searchable(),
                Tables\Columns\TextColumn::make('dokumen')
                    ->sortable()
                    ->formatStateUsing(function ($state) {
                        return basename($state);
                    })
                    ->label('File Tata Tertib')
                    ->searchable(),
                ToggleColumn::make('is_active')
                    ->onColor('success')
                    ->onIcon('heroicon-m-check')
                    ->offIcon('heroicon-m-x-mark')
                    ->offColor('danger')
                    ->afterStateUpdated(function ($record, $state) {
                        if ($state) {
                            // Menonaktifkan semua toggle lainnya 
                            DB::table('tata_tertib_tks')->where('id', '!=', $record->id)->update(['is_active' => false]);
                        }
                    })
                    ->label('Aktif'),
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
            'index' => Pages\ListTataTertibTks::route('/'),
            'create' => Pages\CreateTataTertibTk::route('/create'),
            'edit' => Pages\EditTataTertibTk::route('/{record}/edit'),
        ];
    }
}
