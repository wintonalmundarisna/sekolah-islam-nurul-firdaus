<?php

namespace App\Filament\Smp\Resources;

use App\Filament\Smp\Resources\PesanSmpResource\Pages;
use App\Filament\Smp\Resources\PesanSmpResource\RelationManagers;
use App\Models\PesanSmp;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Section;

class PesanSmpResource extends Resource
{
    protected static ?string $model = PesanSmp::class;

    protected static ?string $slug = 'pesan-smp';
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
            'index' => Pages\ListPesanSmps::route('/'),
            'create' => Pages\CreatePesanSmp::route('/create'),
            'edit' => Pages\EditPesanSmp::route('/{record}/edit'),
        ];
    }
}
