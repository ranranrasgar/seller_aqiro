<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Kantor;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\KantorResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\KantorResource\RelationManagers;

class KantorResource extends Resource
{
    protected static ?string $model = Kantor::class;

    // protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    // protected static ?string $navigationLabel = 'Under';
    // protected static ?string $slug = 'data-under';
    // protected static ?string $pluralModelLabel = 'Data Under';
    // protected static ?string $navigationGroup = 'Master Data';
    // protected static ?int $navigationShort = 10;

    protected static ?string $slug = 'data-under';
    protected static ?string $pluralModelLabel = 'Data Under';
    public static function shouldRegisterNavigation(): bool
    {
        return Filament::auth()->user()?->can('view_pengaduan');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('nama')
                    ->required()
                    ->maxLength(255),
                TextInput::make('alamat')
                    ->nullable()
                    ->maxLength(255),
                TextInput::make('kota')
                    ->nullable()
                    ->maxLength(255),
                TextInput::make('no_telp')
                    ->nullable()
                    ->maxLength(255),
                TextInput::make('nama_cp')
                    ->nullable()
                    ->maxLength(255),
                TextInput::make('no_telp_cp')
                    ->nullable()
                    ->maxLength(255),
                TextInput::make('email_cp')
                    ->nullable()
                    ->maxLength(255),
                TextInput::make('is_active')
                    ->default(true),
            ]);
    }






    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id'),
                TextColumn::make('nama'),
                TextColumn::make('alamat'),
                TextColumn::make('kota'),
                TextColumn::make('no_telp'),
                TextColumn::make('nama_cp'),
                TextColumn::make('no_telp_cp'),
                TextColumn::make('email_cp'),
                TextColumn::make('is_active'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListKantors::route('/'),
            'create' => Pages\CreateKantor::route('/create'),
            'edit' => Pages\EditKantor::route('/{record}/edit'),
        ];
    }
}
