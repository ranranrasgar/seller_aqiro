<?php

namespace App\Filament\Resources;

use Filament\Forms;
// use App\Models\Role;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Spatie\Permission\Models\Role;
use App\Filament\Resources\RoleResource\Pages;

class RoleResource extends Resource
{
    protected static ?string $model = Role::class;

    // protected static ?string $navigationIcon = 'heroicon-o-key';
    // protected static ?string $navigationLabel = 'Roles';
    // protected static ?string $navigationGroup = 'User';
    // protected static ?int $navigationShort = 41;

    // public static function shouldRegisterNavigation(): bool
    // {
    //     return Filament::auth()->user()?->can('view_pengaduan');
    // }

    protected static ?string $slug = 'data-penggajian';
    protected static ?string $pluralModelLabel = 'Data Penggajian';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // 🔹 Input Nama Role di atas
                Forms\Components\TextInput::make('name')
                    ->label('Role Name')
                    ->required()
                    ->columnSpan('full'),

                // 🔹 List Permission di bawah, 3 kolom + Select All
                Forms\Components\CheckboxList::make('permissions')
                    ->label('Permissions')
                    ->relationship('permissions', 'name')
                    ->columns([
                        'default' => 1,    // Ukuran layar kecil → 1 kolom
                        'md' => 2,         // Medium → 2 kolom
                        'lg' => 3,         // Large → 3 kolom
                        'xl' => 4,         // Extra Large → 4 kolom
                    ])              // 👉 Tiga kolom
                    ->searchable()              // 👉 Bisa dicari
                    ->bulkToggleable()        // 👉 Ada Select All/Deselect All
                    ->columnSpan('full'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Role'),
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
            'index' => Pages\ListRoles::route('/'),
            'create' => Pages\CreateRole::route('/create'),
            'edit' => Pages\EditRole::route('/{record}/edit'),
        ];
    }
}
