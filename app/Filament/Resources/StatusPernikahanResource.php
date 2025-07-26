<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\StatusPernikahan;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\StatusPernikahanResource\Pages;
use App\Filament\Resources\StatusPernikahanResource\RelationManagers;

class StatusPernikahanResource extends Resource
{
    protected static ?string $model = StatusPernikahan::class;
    protected static ?string $slug = 'data-status-pernikahan';
    protected static ?string $pluralModelLabel = 'Status Pernikahan';

    // protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    // protected static ?string $slug = 'data-status-pernikahan';
    // protected static ?string $pluralModelLabel = 'Status Pernikahan';
    // protected static ?string $navigationGroup = 'Master Data';
    // protected static ?int $navigationShort = 12;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('nama'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama'),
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
            'index' => Pages\ListStatusPernikahans::route('/'),
            'create' => Pages\CreateStatusPernikahan::route('/create'),
            'edit' => Pages\EditStatusPernikahan::route('/{record}/edit'),
        ];
    }

    // Role

}
