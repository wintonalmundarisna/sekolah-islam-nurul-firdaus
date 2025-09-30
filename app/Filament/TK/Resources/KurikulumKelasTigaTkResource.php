<?php

namespace App\Filament\TK\Resources;

use App\Filament\TK\Resources\KurikulumKelasTigaTkResource\Pages;
use App\Filament\TK\Resources\KurikulumKelasTigaTkResource\RelationManagers;
use App\Models\KurikulumKelasTigaTk;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;

class KurikulumKelasTigaTkResource extends Resource
{
    protected static ?string $model = KurikulumKelasTigaTk::class;

    protected static ?string $navigationGroup = 'Kurikulum TK';
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $slug = 'kurikulum-kelas-tiga-tk';
    protected static ?string $label = 'Data Kurikulum Kelas Tiga';
    protected static ?string $navigationLabel = 'Kelas Tiga';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('')
                    ->schema([
                        TextInput::make('materi')
                            ->required()
                            ->validationMessages([
                                'required' => 'Kolom harus diisi !'
                            ])
                            ->maxLength(100),
                        RichEditor::make('penjabaran_materi')
                            ->label('Penjabaran Materi')
                            ->required()
                            ->validationMessages([
                                'required' => 'Kolom harus diisi !'
                            ])
                            ->disableToolbarButtons(['attachFiles', 'link', 'blockquote', 'codeBlock', 'h2', 'h3', 'bulletList', 'italic', 'strike', 'underline', 'bold']),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('materi')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('penjabaran_materi')
                    ->label('Penjabaran Materi')
                    ->formatStateUsing(fn(string $state): string => strip_tags($state))
                    ->sortable()
                    ->limit(15)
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
            'index' => Pages\ListKurikulumKelasTigaTks::route('/'),
            'create' => Pages\CreateKurikulumKelasTigaTk::route('/create'),
            'edit' => Pages\EditKurikulumKelasTigaTk::route('/{record}/edit'),
        ];
    }
}
