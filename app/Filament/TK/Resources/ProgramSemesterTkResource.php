<?php

namespace App\Filament\TK\Resources;

use App\Filament\TK\Resources\ProgramSemesterTkResource\Pages;
use App\Filament\TK\Resources\ProgramSemesterTkResource\RelationManagers;
use App\Models\ProgramSemesterTk;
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

class ProgramSemesterTkResource extends Resource
{
    protected static ?string $model = ProgramSemesterTk::class;

    protected static ?string $slug = 'program-semester-tk';
    protected static ?string $label = 'Data Program Semester';
    protected static ?string $navigationLabel = 'Program Semester';
    protected static ?int $navigationSort = 3;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard';
    protected static ?string $navigationGroup = 'Program Sekolah TK';
    protected static ?string $panel = 'Program Semester';

    public static function form(Form $form): Form
    {
        return $form
           ->schema([
                Section::make()
                    ->schema([
                        Forms\Components\TextInput::make('judul')
                            ->required()
                            ->maxLength(100),
                        Forms\Components\FileUpload::make('foto')
                            ->required()
                            ->image()
                            ->downloadable()
                            ->previewable(true)
                            ->openable(true)
                            ->maxSize(512000)
                            ->disk('public')
                            ->directory('program-skolah/program-semester')
                            ->preserveFilenames() // ambil nama file ori
                            // ->getUploadedFileNameForStorageUsing(
                            //     fn(TemporaryUploadedFile $file): string => (string) str($file->getClientOriginalName())
                            //         ->prepend(substr(Str::uuid(), 0, 5) . '_'),
                            // ),
                            ->getUploadedFileNameForStorageUsing(
                                fn(TemporaryUploadedFile $file, $component): string => 
                                    substr(Str::uuid(), 0, 5)             // 5 digit UUID
                                    . '-foto-'                             // jenis file
                                    . str($component->getLivewire()->data['judul'] ?? 'tanpa-nama')->slug('-') // nama kegiatan
                                    . '.' . $file->getClientOriginalExtension() // ekstensi
                            ),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('judul')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('foto')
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
            'index' => Pages\ListProgramSemesterTks::route('/'),
            'create' => Pages\CreateProgramSemesterTk::route('/create'),
            'edit' => Pages\EditProgramSemesterTk::route('/{record}/edit'),
        ];
    }
}
