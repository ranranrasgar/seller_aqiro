<?php

namespace App\Filament\Resources;

use Filament\Forms;
use App\Models\User;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Hash;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\ImageColumn;
use Filament\Forms\Components\FileUpload;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\UserResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\UserResource\Pages\CreateUser;
use App\Filament\Resources\UserResource\RelationManagers;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    // protected static ?string $navigationIcon = 'heroicon-o-user-circle';
    // protected static ?string $navigationLabel = 'Users';
    // protected static ?string $navigationGroup = 'User';
    // protected static ?int $navigationShort = 42;

    protected static ?string $pluralModelLabel = 'Data User';



    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        // If current user is not super_admin, filter out super_admin users
        if (! auth()->user()->hasRole('super_admin')) {
            $query->whereDoesntHave('roles', function ($query) {
                $query->where('name', 'super_admin');
            });
        }

        return $query;
    }

    // public static function getEloquentQuery(): Builder
    // {
    //     return parent::getEloquentQuery()
    //         ->whereDoesntHave('roles', function ($query) {
    //             $query->where('name', 'super_admin');
    //         });
    // }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([


                TextInput::make('name')->label('Name')->required(),
                TextInput::make('email')->label('Email')->email()->required(),

                Select::make('roles')
                    ->label('Role')
                    ->relationship('roles', 'name')
                    ->multiple()
                    ->preload()
                    ->required(),

                // tambahkan field password jika membuat user baru
                TextInput::make('password')
                    ->password()
                    ->required(fn(Page $livewire) => $livewire instanceof CreateUser)
                    ->dehydrateStateUsing(fn($state) => Hash::make($state))
                    ->label('Password'),
                FileUpload::make('photo')
                    ->label('Foto Profil')
                    ->image()
                    ->imagePreviewHeight('100')
                    ->directory('user-photos') // folder penyimpanan di storage
                    ->visibility('public')
                    ->previewable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([



                TextColumn::make('name'),
                TextColumn::make('email'),

                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('email')->searchable(),
                Tables\Columns\TextColumn::make('roles.name')->label('Role'),
                ImageColumn::make('photo')
                    ->label('Foto')
                    ->circular()
                    ->height(40),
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
