<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use App\Models\Penggajian;
use Filament\Tables\Table;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\PenggajianResource\Pages;
use App\Filament\Resources\PenggajianResource\RelationManagers;

class PenggajianResource extends Resource
{
    protected static ?string $model = Penggajian::class;

    // protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $slug = 'data-penggajian';
    protected static ?string $pluralModelLabel = 'Data Penggajian';
    public static function shouldRegisterNavigation(): bool
    {
        return Filament::auth()->user()?->can('view_pengaduan');
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('id_karyawan')
                    ->relationship('karyawan', 'nama')
                    ->searchable()
                    ->required(),

                DatePicker::make('periode')
                    ->required()
                    ->default(now())
                    ->label('Periode Gaji'),

                TextInput::make('gaji_pokok')
                    ->numeric()
                    ->prefix('Rp')
                    ->required(),

                TextInput::make('tunjangan')
                    ->numeric()
                    ->prefix('Rp'),

                TextInput::make('potongan')
                    ->numeric()
                    ->prefix('Rp'),

                TextInput::make('total_gaji')
                    ->label('Total Gaji')
                    ->prefix('Rp')
                    ->numeric()
                    ->disabled()
                    ->dehydrated(false)
                    ->reactive()
                    ->afterStateHydrated(function ($state, $set, $get) {
                        $set('total_gaji', ($get('gaji_pokok') ?? 0) + ($get('tunjangan') ?? 0) - ($get('potongan') ?? 0));
                    })
                    ->afterStateUpdated(function ($state, $set, $get) {
                        $set('total_gaji', ($get('gaji_pokok') ?? 0) + ($get('tunjangan') ?? 0) - ($get('potongan') ?? 0));
                    }),

                Textarea::make('keterangan'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('karyawan.nama')->label('Karyawan'),
                TextColumn::make('periode')->date('F Y'),
                TextColumn::make('gaji_pokok')->money('IDR'),
                TextColumn::make('tunjangan')->money('IDR'),
                TextColumn::make('potongan')->money('IDR'),
                // TextColumn::make('total_gaji')->money('IDR'),
            ])
            ->filters([
                Filter::make('Periode')
                    ->form([
                        DatePicker::make('from')->label('Dari'),
                        DatePicker::make('until')->label('Sampai'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['from'], fn($q) => $q->whereDate('periode', '>=', $data['from']))
                            ->when($data['until'], fn($q) => $q->whereDate('periode', '<=', $data['until']));
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListPenggajians::route('/'),
            'create' => Pages\CreatePenggajian::route('/create'),
            'edit' => Pages\EditPenggajian::route('/{record}/edit'),
        ];
    }
}
