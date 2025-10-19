<?php

namespace App\Filament\Smp\Resources;

use App\Filament\Smp\Resources\SkPpdbSmpResource\Pages;
use App\Filament\Smp\Resources\SkPpdbSmpResource\RelationManagers;
use App\Models\SkPpdbSmp;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Section;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Illuminate\Support\Str;

class SkPpdbSmpResource extends Resource
{
    protected static ?string $model = SkPpdbSmp::class;

    protected static ?string $slug = 'sk-ppdb-smp';
    protected static ?string $label = 'Pengumuman SPMB';
    protected static ?string $navigationLabel = 'Pengumuman';
    protected static ?int $navigationSort = 3;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'SPMB SMP';
    protected static ?string $panel = 'Guru';

    public static function form(Form $form): Form
    {
        return $form
        ->schema([
            Section::make()
                ->schema([
                    TextInput::make('judul')
                        ->required()
                        ->columnSpanFull(),
                    FileUpload::make('surat_keputusan')
                        ->disk('public')
                        ->validationMessages([
                            'required' => 'Tidak boleh kosong'
                        ])
                        ->directory('sk_ppdb')
                        ->getUploadedFileNameForStorageUsing(
                            fn(TemporaryUploadedFile $file): string => (string) str($file->getClientOriginalName())
                                ->prepend(substr(Str::uuid(), 0, 5) . '_'),
                        )
                        ->unique()
                        ->openable()
                        ->previewable(true)
                        ->preserveFilenames() // ambil nama file ori
                        ->downloadable()
                        ->required()
                        ->columnSpanFull()
                        ->appendFiles()
                        ->label('File Surat Keputusan')
                        ->acceptedFileTypes([
                            'application/pdf', // PDF
                        ])
                ])
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
        ->columns([
            Tables\Columns\TextColumn::make('judul')
                ->sortable()
                ->limit(40)
                ->searchable(),
            Tables\Columns\TextColumn::make('surat_keputusan')
                ->sortable()
                ->formatStateUsing(function ($state) {
                    return basename($state);
                })
                ->label('Surat Keputusan')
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
            'index' => Pages\ListSkPpdbSmps::route('/'),
            'create' => Pages\CreateSkPpdbSmp::route('/create'),
            'edit' => Pages\EditSkPpdbSmp::route('/{record}/edit'),
        ];
    }
}
