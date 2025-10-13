<?php

namespace App\Filament\Smp\Resources;

use App\Filament\Smp\Resources\KurikulumKelasSembilanResource\Pages;
use App\Filament\Smp\Resources\KurikulumKelasSembilanResource\RelationManagers;
use App\Models\KurikulumKelasSembilan;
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

class KurikulumKelasSembilanResource extends Resource
{
    protected static ?string $model = KurikulumKelasSembilan::class;

    protected static ?string $navigationGroup = 'Kurikulum SMP';
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $slug = 'kurikulum-kelas-sembilan';
    protected static ?string $label = 'Data Kurikulum Kelas Sembilan';
    protected static ?string $navigationLabel = 'Kelas Sembilan';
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
            'index' => Pages\ListKurikulumKelasSembilans::route('/'),
            'create' => Pages\CreateKurikulumKelasSembilan::route('/create'),
            'edit' => Pages\EditKurikulumKelasSembilan::route('/{record}/edit'),
        ];
    }
}
