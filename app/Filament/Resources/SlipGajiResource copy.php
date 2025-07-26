<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Karyawan;
use App\Models\SlipGaji;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Facades\Storage;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use App\Filament\Resources\SlipGajiResource\Pages;
use Illuminate\Database\Eloquent\Model;

class SlipGajiResource extends Resource
{
    protected static ?string $model = Karyawan::class;

    protected static ?string $slug = 'data-slip-gaji';
    protected static ?string $pluralModelLabel = 'Data Slip Gaji';

    // protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';
    // protected static ?string $navigationLabel = 'Slip Gaji';

    // protected static ?string $slug = 'data-slip-gaji';
    // protected static ?string $pluralModelLabel = 'Data Slip Gaji';
    // protected static ?int $navigationShort = 31;
    // protected static ?string $navigationGroup = 'Laporan';



    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('nama'),
                TextInput::make('nik'),
                TextInput::make('no_hp'),
                FileUpload::make('file_slip_gaji')
                    ->label('Slip Gaji (PDF)')
                    ->acceptedFileTypes(['application/pdf']) // Hanya PDF
                    ->directory('slip-gaji')                 // Folder penyimpanan di storage/app/public/slip-gaji
                    ->maxSize(2048),                         // Maks 2 MB (opsional)

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordUrl(null)
            ->columns([
                TextColumn::make('id')
                    ->label('No')
                    ->width(10)
                    ->rowIndex(), // Nomor urut otomatis
                TextColumn::make('nama'),
                TextColumn::make('nik'),
                TextColumn::make('no_hp'),
                Tables\Columns\IconColumn::make('file_slip_gaji')
                    ->label('Slip Gaji')
                    ->boolean(fn($record) => !is_null($record->file_slip_gaji))
                    ->trueIcon('heroicon-o-arrow-down-tray') // Ikon download (Outline)
                    ->falseIcon('heroicon-o-x-circle')       // Ikon X (Outline) yang terjamin ada
                    ->url(fn($record) => $record->file_slip_gaji ? Storage::url($record->file_slip_gaji) : null)
                    ->openUrlInNewTab(),

            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label(false),
                Tables\Actions\ViewAction::make()
                    ->label(false),

            ])
            ->bulkActions([
                // Tables\Actions\BulkActionGroup::make([
                //     Tables\Actions\DeleteBulkAction::make(),
                // ]),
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
            'index' => Pages\ListSlipGajis::route('/'),
            'create' => Pages\CreateSlipGaji::route('/create'),
            'edit' => Pages\EditSlipGaji::route('/{record}/edit'),
        ];
    }

    public static function shouldRegisterNavigation(): bool
    {
        return Filament::auth()->user()?->can('view_slip::gaji');
    }

    public static function canViewAny(): bool
    {
        return Filament::auth()->user()?->can('view_slip::gaji');
    }

    public static function canCreate(): bool
    {
        return Filament::auth()->user()?->can('create_slip::gaji');
    }

    public static function canEdit(?Model $record = null): bool
    {
        //update_slip::gaji
        return Filament::auth()->user()?->can('update_slip::gaji') ?? false;
    }

    public static function canDelete(?Model $record = null): bool
    {
        return Filament::auth()->user()?->can('delete_slip::gaji') ?? false;
    }
}
