<?php

namespace App\Filament\Resources;

use Filament\Tables;
use App\Models\Absensi;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Model;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Enums\ActionsPosition;
use Filament\Forms\Components\DateTimePicker;
use App\Filament\Resources\AbsensiResource\Pages;


class AbsensiResource extends Resource
{
    protected static ?string $model = Absensi::class;

    // protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $slug = 'data-absensi';
    protected static ?string $pluralModelLabel = 'Data Absensi';

    // protected static ?string $navigationLabel = 'Absensi';
    // protected static ?string $slug = 'data-absen';
    // protected static ?string $pluralModelLabel = 'Data Absensi';
    // protected static ?string $navigationGroup = 'Karyawan';
    // protected static ?int $navigationShort = 10;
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
                    ->required()
                    ->preload()
                    ->searchable()
                    ->label('Karyawan')
                    ->placeholder('Pilih Karyawan'),
                DateTimePicker::make('tgl_masuk'),
                DateTimePicker::make('tgl_keluar'),
                Select::make('status')
                    ->options([
                        'h' => 'Hadir',
                        'i' => 'Izin',
                        'a' => 'Alfa',
                        's' => 'Sakit',
                    ])
                    ->required(),
                TextInput::make('keterangan'),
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
                TextColumn::make('karyawan.nik')
                    ->label('NIK')
                    ->sortable(),
                TextColumn::make('karyawan.nama')
                    ->label('Nama')
                    ->sortable(),
                TextColumn::make('tgl_masuk')
                    ->sortable(),
                TextColumn::make('tgl_keluar')
                    ->sortable(),
                // Ganti ini:
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn($state) => match ($state) {
                        'h' => 'success',    // Hijau → Hadir
                        'i' => 'info',       // Biru muda → Izin
                        'a' => 'danger',     // Merah → Alfa
                        's' => 'warning',    // Orange → Sakit
                        default => 'gray',
                    })
                    ->formatStateUsing(fn($state) => match ($state) {
                        'h' => 'Hadir',
                        'i' => 'Izin',
                        'a' => 'Alfa',
                        's' => 'Sakit',
                        default => $state,
                    }),
            ])
            ->filters([
                // Filter Nama Karyawan
                Tables\Filters\SelectFilter::make('karyawan')
                    ->label('Nama Karyawan')
                    ->options(fn() => \App\Models\Karyawan::pluck('nama', 'nama')->toArray())
                    ->searchable()
                    ->query(function ($query, $data) {
                        if ($data['value']) {
                            $query->whereHas('karyawan', function ($q) use ($data) {
                                $q->where('nama', $data['value']);
                            });
                        }
                    }),

                // 🔍 Filter Berdasarkan Periode Tanggal Masuk
                Filter::make('periode')
                    ->label('Periode Tanggal Masuk')
                    ->form([
                        DatePicker::make('start_date')
                            ->label('Tanggal Awal')
                            ->placeholder('Pilih Tanggal Awal'),
                        DatePicker::make('end_date')
                            ->label('Tanggal Akhir')
                            ->placeholder('Pilih Tanggal Akhir'),
                    ])
                    ->query(function ($query, $data) {
                        if ($data['start_date'] && $data['end_date']) {
                            $query->whereDate('tgl_masuk', '>=', $data['start_date'])
                                ->whereDate('tgl_masuk', '<=', $data['end_date']);
                        }
                    }),

                // 🔍 Filter Berdasarkan Nama Karyawan
                SelectFilter::make('kantor')
                    ->label('Under')
                    ->options(function () {
                        return \App\Models\Kantor::query()
                            ->pluck('nama', 'nama')
                            ->toArray();
                    })
                    ->attribute('nama')  // ⬅️ Penting agar $value terisi
                    ->query(function ($query, $data) {
                        if ($data['value']) {
                            $query->whereHas('karyawan.kantor', function ($q) use ($data) {
                                $q->where('nama', $data['value']);
                            });
                        }
                    }),
                SelectFilter::make('status')
                    ->label('Filter Status')
                    ->options([
                        'h' => 'Hadir',
                        'i' => 'Izin',
                        'a' => 'Alfa',
                        's' => 'Sakit',
                    ]),


            ])
            ->actions([
                Tables\Actions\EditAction::make()

                    ->label(false),

            ])
            ->actionsPosition(ActionsPosition::BeforeColumns)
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
            'index' => Pages\ListAbsensis::route('/'),
            'create' => Pages\CreateAbsensi::route('/create'),
            'edit' => Pages\EditAbsensi::route('/{record}/edit'),
        ];
    }
}
