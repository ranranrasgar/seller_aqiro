<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Karyawan;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Model;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\BooleanColumn;
use Filament\Tables\Enums\ActionsPosition;
use Filament\Forms\Components\Actions\Action;
use App\Filament\Resources\KaryawanResource\Pages;

class KaryawanResource extends Resource
{
    protected static ?string $model = Karyawan::class;

    // protected static ?string $navigationIcon = 'heroicon-o-identification';
    // protected static ?string $navigationLabel = 'Karyawan';

    // protected static ?string $slug = 'data-karyawan';
    // protected static ?string $pluralModelLabel = 'Data Karyawan';
    // protected static ?string $navigationGroup = 'Karyawan';
    // protected static ?int $navigationShort = 11;

    // public static function shouldRegisterNavigation(): bool
    // {
    //     return Filament::auth()->user()?->can('view_pengaduan');
    // }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\TextInput::make('nama')
                    ->required()
                    ->maxLength(100),
                Forms\Components\TextInput::make('nik')
                    ->required()
                    ->maxLength(16)
                    ->unique(ignoreRecord: true),
                Forms\Components\TextInput::make('nrp')
                    ->required()
                    ->maxLength(20)
                    ->unique(ignoreRecord: true),
                // Select::make('id_jabatan')
                //     ->relationship('jabatan', 'nama')
                //     ->required()
                Select::make('id_jabatan')
                    ->relationship('jabatan', 'nama')
                    ->createOptionForm([
                        Forms\Components\TextInput::make('nama')->required(),
                    ]),

                Forms\Components\TextInput::make('lokasi_kerja'),

                Forms\Components\TextInput::make('no_hp')
                    ->prefix('+62')
                    ->required()
                    ->maxLength(100),
                Forms\Components\TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(100)
                    ->unique(ignoreRecord: true),
                Forms\Components\DatePicker::make('tanggal_lahir')
                    ->required(),
                Forms\Components\Select::make('jenis_kelamin')
                    ->options([
                        'L' => 'Laki-laki',
                        'P' => 'Perempuan',
                    ])
                    ->required(),

                Select::make('id_status_pernikahan')
                    ->relationship('status_pernikahan', 'nama')
                    ->required(),
                Select::make('id_pendidikan')
                    ->relationship('pendidikan', 'nama')
                    ->required(),

                Select::make('agama')
                    ->options([
                        'Islam' => 'Islam',
                        'Kristen' => 'Kristen',
                        'Hindu' => 'Hindu',
                        'Budha' => 'Budha',
                        'Konghucu' => 'Konghucu',
                        'Lainnya' => 'Lainnya',
                    ])
                    ->required(),

                Select::make('id_kantor')
                    ->label('Under')
                    ->relationship('kantor', 'nama')
                    ->required(),
                Forms\Components\TextInput::make('no_bpjs_tk'),
                Forms\Components\TextInput::make('no_bpjs_kes'),
                Forms\Components\Textarea::make('alamat')
                    ->required(),
                Forms\Components\TextInput::make('kota'),
                Forms\Components\TextInput::make('no_rekening'),
                Forms\Components\Select::make('id_user')
                    ->relationship('user', 'name')
                    ->required()
                    ->preload()
                    ->searchable()
                    ->label('User') // Assuming 'name' is the field in the User model you want to display
                    ->placeholder('Pilih User'),
                Forms\Components\FileUpload::make('foto')
                    ->image()
                    ->disk('public')
                    ->directory('karyawan_fotos')
                    ->nullable(),
                Forms\Components\Toggle::make('is_active')
                    ->default(true),
            ])->columns([
                'lg' => 3,
                'md' => 2,
                'sm' => 1,
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordUrl(null)
            ->columns([


                ImageColumn::make('foto')
                    ->circular()
                    ->label(false)
                    ->defaultImageUrl(asset('/storage/karyawan_fotos/no_image.jpg')),
                // TextColumn::make('nik')
                //     ->sortable(),
                TextColumn::make('id')
                    ->label('No')
                    ->width(10)
                    ->rowIndex(), // Nomor urut otomatis

                TextColumn::make('nama')
                    ->searchable()
                    ->sortable()
                    ->html() // Ini penting untuk render HTML
                    ->formatStateUsing(fn($record) => "
        <div>
            <div><strong>{$record->nama}</strong></div>
            <div style='font-size: 11px; color: #666;'>NIK: {$record->nik}</div>
        </div>
    "),
                TextColumn::make('nrp')
                    ->searchable(),
                TextColumn::make('jabatan.nama')
                    ->searchable(),
                TextColumn::make('lokasi_kerja')
                    ->searchable(),

                TextColumn::make('jenis_kelamin')
                    ->label('L/P')
                    ->icon(fn($state) => $state === 'L' ? 'heroicon-o-user' : 'heroicon-o-user-group')
                    ->color(fn($state) => $state === 'L' ? 'blue' : 'pink'),
                // ->formatStateUsing(fn($state) => $state === 'L' ? 'Laki-Laki' : 'Perempuan'),

                TextColumn::make('status_pernikahan.nama')
                    ->label('SP'),

                TextColumn::make('pendidikan.nama')
                    ->label('Pendidikan'),

                TextColumn::make('agama')
                    ->label('Agama'),

                TextColumn::make('kantor.nama')
                    ->label('Under'),

                TextColumn::make('email')
                    ->sortable(),
                TextColumn::make('no_hp')
                    ->sortable(),
                TextColumn::make('alamat'),
                TextColumn::make('kota'),
                TextColumn::make('tanggal_lahir')
                    ->formatStateUsing(fn($state) => \Carbon\Carbon::parse($state)->format('d/m/Y')),
                TextColumn::make('no_hp'),
                TextColumn::make('no_bpjs_tk'),
                TextColumn::make('no_bpjs_kes'),
                TextColumn::make('no_rekening'),
                TextColumn::make('tanggal_masuk'),


                // BooleanColumn::make('is_active')
                //     ->label(false),
                // TextColumn::make('user.name')->label('User'),
            ])
            ->filters([
                // Filter Nama Karyawan
                Tables\Filters\SelectFilter::make('nama')
                    ->label('Nama Karyawan')
                    ->options(fn() => \App\Models\Karyawan::pluck('nama', 'nama')->toArray())
                    ->searchable()
                    ->query(function ($query, $data) {
                        if ($data['value']) {
                            $query->where('nama', $data['value']);
                        }
                    }),

                Tables\Filters\SelectFilter::make('kantor')
                    ->label('Under')
                    ->options(function () {
                        return \App\Models\Kantor::query()
                            ->pluck('nama', 'nama')
                            ->toArray();
                    })
                    ->attribute('nama')  // ⬅️ Penting agar $value terisi
                    ->query(function ($query, $data) {
                        if ($data['value']) {
                            $query->whereHas('kantor', function ($q) use ($data) {
                                $q->where('nama', $data['value']);
                            });
                        }
                    }),
                // Filter Kota Kantor (asumsi relasi kantor punya field kota)
                Tables\Filters\SelectFilter::make('kota')
                    ->label('Kota Kantor')
                    ->options(function () {
                        return \App\Models\Kantor::query()
                            ->pluck('kota', 'kota')
                            ->toArray();
                    })
                    ->attribute('kota')  // ⬅️ Penting agar $value terisi
                    ->query(function ($query, $data) {
                        if ($data['value']) {
                            $query->whereHas('kantor', function ($q) use ($data) {
                                $q->where('kota', $data['value']);
                            });
                        }
                    }),
                Tables\Filters\SelectFilter::make('jenis_kelamin')
                    ->label('Jenis Kelamin')
                    ->options([
                        'L' => 'Laki-laki',
                        'P' => 'Perempuan',
                    ]),

            ])
            ->actions([
                // Tables\Actions\ViewAction::make()
                //     ->label(false),
                Tables\Actions\EditAction::make()
                    ->label(false),
                // Tables\Actions\DeleteAction::make()
                //     ->label(false),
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
            'index' => Pages\ListKaryawans::route('/'),
            'create' => Pages\CreateKaryawan::route('/create'),
            'edit' => Pages\EditKaryawan::route('/{record}/edit'),
        ];
    }

    // Role & Permission untuk KaryawanResource
    public static function shouldRegisterNavigation(): bool
    {
        return Filament::auth()->user()?->can('view_karyawan');
    }

    // public static function canViewAny(): bool
    // {
    //     return Filament::auth()->user()?->can('view_karyawan');
    // }

    // public static function canCreate(): bool
    // {
    //     return Filament::auth()->user()?->can('create_karyawan');
    // }

    // public static function canEdit(?Model $record = null): bool
    // {
    //     return Filament::auth()->user()?->can('update_karyawan') ?? false;
    // }

    // public static function canDelete(?Model $record = null): bool
    // {
    //     return Filament::auth()->user()?->can('delete_karyawan') ?? false;
    // }
}
