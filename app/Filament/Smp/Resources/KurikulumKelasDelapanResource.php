<?php

namespace App\Filament\Smp\Resources;

use App\Filament\Smp\Resources\KurikulumKelasDelapanResource\Pages;
use App\Filament\Smp\Resources\KurikulumKelasDelapanResource\RelationManagers;
use App\Models\KurikulumKelasDelapan;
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

class KurikulumKelasDelapanResource extends Resource
{
    protected static ?string $model = KurikulumKelasDelapan::class;

    protected static ?string $navigationGroup = 'Kurikulum SMP';
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $slug = 'kurikulum-kelas-delapan';
    protected static ?string $label = 'Data Kurikulum Kelas Delapan';
    protected static ?string $navigationLabel = 'Kelas Delapan';
    protected static ?int $navigationSort = 2;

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
            'index' => Pages\ListKurikulumKelasDelapans::route('/'),
            'create' => Pages\CreateKurikulumKelasDelapan::route('/create'),
            'edit' => Pages\EditKurikulumKelasDelapan::route('/{record}/edit'),
        ];
    }
}
