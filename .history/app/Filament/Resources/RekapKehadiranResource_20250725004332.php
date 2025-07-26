<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Karyawan;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Illuminate\Database\Eloquent\Model;
use Filament\Support\Enums\IconPosition;
use App\Filament\Resources\RekapKehadiranResource\Pages;

class RekapKehadiranResource extends Resource
{
    protected static ?string $model = Karyawan::class;

    // public static function shouldRegisterNavigation(): bool
    // {
    //     return Filament::auth()->user()?->can('view_pengaduan');
    // }
    // protected static ?string $navigationIcon = 'heroicon-o-book-open';
    // protected static ?string $navigationLabel = 'Rekap Kehadiran';
    // protected static ?int $navigationShort = 30;
    // protected static ?string $navigationGroup = 'Laporan';
    protected static ?string $slug = 'data-rekap-kehadiran';
    protected static ?string $pluralModelLabel = 'Data Rekap Kehadiran';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            // ->modifyQueryUsing(fn($query) => $query->with('absensi'))
            ->modifyQueryUsing(function ($query) {
                // Apply default no date filter
                return $query->with(['absensi']);
            })
            ->recordUrl(null) // List tidak bsia di klik->edit
            ->columns([

                Tables\Columns\TextColumn::make('id')
                    ->label('No')
                    ->width(10)
                    ->rowIndex(), // Nomor urut otomatis

                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama'),

                Tables\Columns\TextColumn::make('hadir_count')
                    ->label('Hadir')
                    ->getStateUsing(fn($record) => $record->absensi?->where('status', 'h')->count() ?? 0),

                Tables\Columns\TextColumn::make('izin_count')
                    ->label('Izin')
                    ->getStateUsing(fn($record) => $record->absensi?->where('status', 'i')->count() ?? 0),

                Tables\Columns\TextColumn::make('alfa_count')
                    ->label('Alfa')
                    ->getStateUsing(fn($record) => $record->absensi?->where('status', 'a')->count() ?? 0),

                Tables\Columns\TextColumn::make('sakit_count')
                    ->label('Sakit')
                    ->getStateUsing(fn($record) => $record->absensi?->where('status', 's')->count() ?? 0),
            ])
            ->filters([
                Tables\Filters\Filter::make('Periode')
                    ->form([
                        Forms\Components\DatePicker::make('start_date')
                            ->label('Dari Tanggal')
                            ->required(),

                        Forms\Components\DatePicker::make('end_date')
                            ->label('Sampai Tanggal')
                            ->required(),
                    ])
                    ->query(function ($query, array $data) {
                        if ($data['start_date'] && $data['end_date']) {
                            $query->whereHas('absensi', function ($q) use ($data) {
                                $q->whereBetween('tgl_masuk', [$data['start_date'], $data['end_date']]);
                            })->with(['absensi' => function ($q) use ($data) {
                                $q->whereBetween('tgl_masuk', [$data['start_date'], $data['end_date']]);
                            }]);
                        }
                    }),
            ])
            ->actions([
                // Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make()
                    ->label(false),
                Action::make('Export PDF')
                    ->label('Rekap')
                    ->icon('heroicon-o-paper-clip') // Icon Heroicon PDF-style
                    ->iconPosition(IconPosition::Before)     // (Optional) Posisi icon
                    ->url(fn($record) => route('absensi.rekap.export', $record))
                    ->openUrlInNewTab(),

                Action::make('Export PDF')
                    ->label('Detail')
                    ->icon('heroicon-o-paper-clip')       // Pilih icon lainnya jika mau
                    ->iconPosition(IconPosition::Before)
                    ->url(fn($record) => route('absensi.detail.export', [
                        'karyawan' => $record->id,
                        'start_date' => $livewire->filters['start_date'] ?? now()->startOfMonth()->toDateString(),
                        'end_date'   => $livewire->filters['end_date'] ?? now()->endOfMonth()->toDateString(),
                    ]))
                    ->openUrlInNewTab(),

                Action::make('Print')
                    ->label('Print')
                    ->icon('heroicon-o-printer')  // Ikon printer
                    ->iconPosition(IconPosition::Before)
                    ->url(fn($record) => route('absensi.detail.print', [
                        'karyawan' => $record->id,
                        'start_date' => $livewire->filters['start_date'] ?? now()->startOfMonth()->toDateString(),
                        'end_date'   => $livewire->filters['end_date'] ?? now()->endOfMonth()->toDateString(),
                    ]))
                    ->openUrlInNewTab(),
            ]);
        // ->bulkActions([
        //     // // Tables\Actions\BulkActionGroup::make([
        //     // //     Tables\Actions\DeleteBulkAction::make(),
        //     // ]),
        // ]);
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
            'index' => Pages\ListRekapKehadirans::route('/'),
            'create' => Pages\CreateRekapKehadiran::route('/create'),
            'edit' => Pages\EditRekapKehadiran::route('/{record}/edit'),
        ];
    }
}
