<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Kantor;
use Filament\Forms\Form;
use App\Models\Pengaduan;
use Filament\Tables\Table;
use Filament\Facades\Filament;
use Filament\Actions\EditAction;
use Filament\Resources\Resource;
use Filament\Tables\Filters\Filter;
use Illuminate\Support\Facades\Hash;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\ImageColumn;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Enums\ActionsPosition;
use Filament\Forms\Components\DateTimePicker;
use Illuminate\Validation\ValidationException;
use App\Filament\Resources\PengaduanResource\Pages;

class PengaduanResource extends Resource
{
    protected static ?string $model = Pengaduan::class;

    // protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    // protected static ?string $navigationLabel = 'Pelaporan';

    // protected static ?string $slug = 'data-pelaporan';
    // protected static ?string $pluralModelLabel = 'Data Pelaporan';
    // protected static ?int $navigationShort = 21;
    public static function shouldRegisterNavigation(): bool
    {
        return Filament::auth()->user()?->can('view_pengaduan');
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                DateTimePicker::make('tgl_pengaduan')
                    ->default(now())
                    ->required(),
                // ->disabled(),
                TextInput::make('no_pengaduan')
                    ->default(function () {
                        $tanggal = now()->format('dmY'); // Misalnya 09072025
                        $count = \App\Models\Pengaduan::whereDate('created_at', now())->count() + 1;
                        $nomorUrut = str_pad($count, 4, '0', STR_PAD_LEFT); // jadi 0001, 0002, dst
                        return 'P-' . $tanggal . '-' . $nomorUrut;
                    })
                    ->disabled()
                    ->required(),

                // TextInput::make('judul')
                //     ->required(),
                Select::make('id_jns_pengaduan')
                    ->relationship('jenis_pengaduan', 'nama')
                    ->required(),
                TextInput::make('lokasi')
                    ->required(),
                Textarea::make('deskripsi')
                    // bikin 1 column
                    ->columnSpanFull(),
                Select::make('id_karyawan')
                    ->relationship('karyawan', 'nama')
                    ->label('Pelapor')
                    ->searchable()
                    ->required(),
                //Status
                Select::make('status')
                    ->options([
                        'baru' => 'Baru',
                        'proses' => 'Proses',
                        'selesai' => 'Selesai',
                    ])
                    ->default('baru')
                    ->required(),


                // TextInput::make('latitude')->reactive()->required(),
                // TextInput::make('longitude')->reactive()->required(),

                // View::make('components.auto-location')
                //     ->columnSpanFull(),

                // View::make('components.map-picker')
                //     ->label('Klik Didieu'),

                Repeater::make('relasifoto')
                    ->label('Foto Terkait Laporan')
                    ->relationship('relasifoto')
                    ->maxItems(3) // ✅ Maksimal 3 item di repeater
                    ->addable(true)
                    ->schema([
                        TextInput::make('keterangan'),
                        FileUpload::make('foto')
                            ->image()
                            ->disk('public')
                            ->directory('pengaduan_fotos')
                            ->acceptedFileTypes(['image/jpeg', 'image/jpg', 'image/png']) // ✅ Batasi ekstensi
                            ->nullable(),
                    ])
                    ->addable('Tambah Gambar'),


            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordUrl(null)

            ->columns([
                //Slide untuk status
                // Tables\Columns\BadgeColumn::make('status')
                //     ->label('Status')
                //     ->colors([
                //         'primary',
                //         'warning' => 'baru',
                //         'danger' => 'proses',
                //         'success' => 'selesai',
                //     ])->extraAttributes(fn($record) => [
                //         'class' => 'cursor-pointer underline text-blue-500',
                //         'wire:click' => "\$dispatch('open-status-modal', { id: {$record->id}, status: '{$record->status}' })",
                //     ]),
                // Tables\Columns\TextColumn::make('status')
                //     ->label('Status')
                //     ->formatStateUsing(function ($state) {
                //         return ucfirst($state);
                //     })
                //     ->extraAttributes(fn($record) => [
                //         'class' => 'text-blue-600 underline cursor-pointer',
                //         'wire:click' => "call('changeStatus', {$record->id})",
                //     ]),
                // Foto kegiatan
                ImageColumn::make('relasifoto.foto')
                    ->label('Foto Kegiatan')
                    // ->disk('public')
                    // ->directory('pengaduan_fotos')
                    ->defaultImageUrl(asset('storage/pengaduan_fotos/no_image.jpg'))
                    ->rounded(),
                TextColumn::make('tgl_pengaduan'),
                TextColumn::make('no_pengaduan')
                    ->searchable(),
                TextColumn::make('karyawan.nrp')
                    ->label('NRP')
                    ->searchable(),
                TextColumn::make('karyawan.nama')
                    ->searchable(),
                TextColumn::make('karyawan.kantor.nama')
                    ->searchable()
                    ->label('Under'),
                // TextColumn::make('judul'),
                TextColumn::make('deskripsi')
                    ->searchable(),
                TextColumn::make('lokasi')
                    ->searchable(),
                TextColumn::make('jenis_pengaduan.nama')
                    ->searchable()
                    ->label('Jenis Pengaduan'),
                // TextColumn::make('latitude')
                //     ->label('Maps') // kosongkan label
                //     ->url(fn($record) => "https://www.google.com/maps?q={$record->latitude},{$record->longitude}")
                //     ->openUrlInNewTab()
                //     ->icon('heroicon-o-map-pin')
                //     ->tooltip('Lihat di Google Maps'),
            ])
            ->filters([
                // Pencarian ebrdasarkan no pengaduan
                Filter::make('no_pengaduan')
                    ->label('No Pengaduan')
                    ->form([
                        TextInput::make('no_pengaduan')
                            ->label('No Pengaduan'),
                    ])
                    ->query(function ($query, $data) {
                        if ($data['no_pengaduan']) {
                            $query->where('no_pengaduan', 'like', '%' . $data['no_pengaduan'] . '%');
                        }
                    }),
                // Filter Periode Tanggal
                Filter::make('periode')
                    ->label('Periode Tanggal Laporan')
                    ->form([
                        DatePicker::make('start_date')
                            ->label('Tanggal Awal'),
                        DatePicker::make('end_date')
                            ->label('Tanggal Akhir'),
                    ])
                    ->query(function ($query, array $data) {
                        if ($data['start_date'] && $data['end_date']) {
                            $query->whereBetween('tgl_pengaduan', [$data['start_date'], $data['end_date']]);
                        }
                    }),

                // Filter Kota (dari kantor)
                SelectFilter::make('kota')
                    ->label('Kota')
                    ->options(fn() => \App\Models\Kantor::pluck('kota', 'kota')->unique()->toArray())
                    ->query(function ($query, $data) {
                        if ($data['value']) {
                            $query->whereHas(
                                'karyawan.kantor',
                                fn($q) =>
                                $q->where('kota', $data['value'])
                            );
                        }
                    }),

                // Filter Kantor
                Tables\Filters\SelectFilter::make('kantor')
                    ->label('Kantor')
                    ->options(fn() => \App\Models\Kantor::pluck('nama', 'nama')->toArray())
                    ->query(function ($query, $data) {
                        if ($data['value']) {
                            $query->whereHas(
                                'karyawan.kantor',
                                fn($q) =>
                                $q->where('nama', $data['value'])
                            );
                        }
                    }),
                // slider status (baru, proses, selesai)
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'baru' => 'Baru',
                        'proses' => 'Proses',
                        'selesai' => 'Selesai',
                    ])
                    ->query(function ($query, $data) {
                        if ($data['value']) {
                            $query->where('status', $data['value']);
                        }
                    }),
                // Filter Nama Karyawan
                Tables\Filters\SelectFilter::make('karyawan')
                    ->label('Nama Karyawan')
                    ->options(fn() => \App\Models\Karyawan::pluck('nama', 'nama')->toArray())
                    ->query(function ($query, $data) {
                        if ($data['value']) {
                            $query->whereHas(
                                'karyawan',
                                fn($q) =>
                                $q->where('nama', $data['value'])
                            );
                        }
                    }),

                // Filter Jenis Pengaduan
                Tables\Filters\SelectFilter::make('jenis_pengaduan')
                    ->label('Jenis Pengaduan')
                    ->options(fn() => \App\Models\PengaduanJenis::pluck('nama', 'nama')->toArray())
                    ->query(function ($query, $data) {
                        if ($data['value']) {
                            $query->whereHas(
                                'jenis_pengaduan',
                                fn($q) =>
                                $q->where('nama', $data['value'])
                            );
                        }
                    }),
            ])


            ->actions([
                Tables\Actions\EditAction::make()
                    ->label(false),

                Tables\Actions\Action::make('ubah_status')
                    ->tooltip(fn($record) => match ($record->status) {
                        'Baru' => 'Status baru: menunggu proses',
                        'Proses' => 'Sedang dalam proses',
                        'Selesai' => 'Sudah diselesaikan',
                        default => 'Status tidak diketahui',
                    })
                    ->label(false)
                    // ->form([
                    //     Forms\Components\TextInput::make('password')
                    //         ->label('Konfirmasi Password')
                    //         ->password()
                    //         ->required(),
                    // ])
                    ->action(function ($record) {
                        // Logika rotasi status
                        $record->status = match ($record->status) {
                            'Baru' => 'Proses',
                            'Proses' => 'Selesai',
                            default => 'Baru',
                        };

                        $record->save();

                        Notification::make()
                            ->title("Status diubah menjadi: {$record->status}")
                            ->success()
                            ->send();
                    })
                    ->icon('heroicon-m-arrow-path')
                    ->color(fn($record) => match ($record->status) {
                        'Baru' => 'warning',
                        'Proses' => 'danger',
                        'Selesai' => 'success',
                        default => 'gray',
                    }),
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

    protected function getListeners(): array
    {
        return [
            'setLocation',
        ];
    }


    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPengaduans::route('/'),
            'create' => Pages\CreatePengaduan::route('/create'),
            'edit' => Pages\EditPengaduan::route('/{record}/edit'),
        ];
    }

    public static function shouldRegisterNavigation(): bool
    {
        return Filament::auth()->user()?->can('view_pengaduan');
    }

    // public static function canViewAny(): bool
    // {
    //     return Filament::auth()->user()?->can('view_pengaduan');
    // }

    // public static function canCreate(): bool
    // {
    //     return Filament::auth()->user()?->can('create_pengaduan');
    // }

    // public static function canEdit(?Model $record = null): bool
    // {
    //     return Filament::auth()->user()?->can('update_pengaduan') ?? false;
    // }

    // public static function canDelete(?Model $record = null): bool
    // {
    //     return Filament::auth()->user()?->can('delete_pengaduan') ?? false;
    // }
}
