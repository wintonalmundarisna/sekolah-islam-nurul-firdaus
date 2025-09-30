<?php

namespace App\Filament\TK\Resources;

use App\Filament\TK\Resources\PesanTkResource\Pages;
use App\Filament\TK\Resources\PesanTkResource\RelationManagers;
use App\Models\PesanTk;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Section;


class PesanTkResource extends Resource
{
    protected static ?string $model = PesanTk::class;

     protected static ?string $slug = 'pesan-tk';
    protected static ?string $label = 'Data Pesan';
    protected static ?string $navigationLabel = 'Pesan';
    protected static ?int $navigationSort = 4;
    protected static ?string $navigationIcon = 'heroicon-o-envelope';
    protected static ?string $panel = 'Pesan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make()
                ->schema([
                    Forms\Components\TextInput::make('nama')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('email')
                        ->email()
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('judul')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\Textarea::make('pesan')
                        ->required()
                        ->maxLength(65535)
                        ->columnSpanFull(),
                ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama')
                    ->searchable()
                    ->limit(15),
                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->limit(15),
                Tables\Columns\TextColumn::make('judul')
                    ->searchable()
                    ->limit(15),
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
            'index' => Pages\ListPesanTks::route('/'),
            'create' => Pages\CreatePesanTk::route('/create'),
            'edit' => Pages\EditPesanTk::route('/{record}/edit'),
        ];
    }
}
