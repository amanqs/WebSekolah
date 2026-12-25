<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KunjunganPerpusResource\Pages;
use App\Models\KunjunganPerpus;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class KunjunganPerpusResource extends Resource
{
    protected static ?string $model = KunjunganPerpus::class;

    protected static ?string $slug = 'kunjungan-perpus';

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static ?string $navigationLabel = 'Buku Tamu Kunjungan';

    protected static ?string $modelLabel = 'Kunjungan Perpustakaan';

    protected static ?string $pluralModelLabel = 'Buku Tamu Kunjungan Perpustakaan';

    protected static ?string $navigationGroup = 'Pusat Dokumen & E-Library';

    protected static ?int $navigationSort = 4;

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole(['Super Admin', 'Admin Web']) ?? false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Catatan Presensi Kunjungan')->schema([
                    Grid::make(2)->schema([
                        DatePicker::make('tanggal_kunjungan')
                            ->label('Tanggal Kunjungan')
                            ->default(Carbon::today())
                            ->required(),

                        TimePicker::make('waktu_kunjungan')
                            ->label('Waktu / Jam Kunjungan')
                            ->default(Carbon::now()->format('H:i'))
                            ->required(),
                    ]),

                    Grid::make(3)->schema([
                        TextInput::make('nama_pengunjung')
                            ->label('Nama Lengkap Pengunjung')
                            ->required()
                            ->placeholder('Contoh: Siti Aisyah'),

                        Select::make('jenis_pengunjung')
                            ->label('Kategori Pengunjung')
                            ->options([
                                'Siswa' => 'Siswa',
                                'Guru' => 'Guru',
                                'Tenaga Kependidikan' => 'Tenaga Kependidikan',
                                'Orang Tua / Wali' => 'Orang Tua / Wali Murid',
                                'Umum' => 'Tamu / Umum',
                            ])
                            ->default('Siswa')
                            ->required(),

                        TextInput::make('nomor_identitas')
                            ->label('NISN / NIP / NIK')
                            ->placeholder('Opsional'),
                    ]),

                    Grid::make(2)->schema([
                        TextInput::make('kelas_instansi')
                            ->label('Kelas / Instansi Asal')
                            ->placeholder('Contoh: Kelas 8 SMPLB / SDN 1 Purwodadi'),

                        Select::make('tujuan_kunjungan')
                            ->label('Tujuan Kunjungan')
                            ->options([
                                'Membaca Buku' => 'Membaca Buku / Literasi',
                                'Meminjam Buku' => 'Meminjam Buku',
                                'Mengembalikan Buku' => 'Mengembalikan Buku',
                                'Mengerjakan Tugas / Belajar' => 'Mengerjakan Tugas / Belajar Mandiri',
                                'Akses Komputer & Internet' => 'Akses Komputer & Perpustakaan Digital',
                                'Kegiatan Literasi' => 'Kegiatan Literasi / Pojok Baca',
                                'Lainnya' => 'Lainnya',
                            ])
                            ->default('Membaca Buku')
                            ->required(),
                    ]),

                    Textarea::make('keperluan')
                        ->label('Keperluan / Catatan Kunjungan')
                        ->placeholder('Catatan atau keterangan kegiatan selama di perpustakaan')
                        ->columnSpanFull(),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tanggal_kunjungan')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('waktu_kunjungan')
                    ->label('Jam')
                    ->time('H:i')
                    ->sortable(),

                TextColumn::make('nama_pengunjung')
                    ->label('Nama Pengunjung')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('jenis_pengunjung')
                    ->label('Kategori')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Siswa' => 'primary',
                        'Guru' => 'success',
                        'Tenaga Kependidikan' => 'info',
                        'Orang Tua / Wali' => 'warning',
                        default => 'gray',
                    }),

                TextColumn::make('kelas_instansi')
                    ->label('Kelas / Instansi')
                    ->searchable()
                    ->placeholder('-'),

                TextColumn::make('tujuan_kunjungan')
                    ->label('Tujuan Kunjungan')
                    ->badge()
                    ->color('secondary'),

                TextColumn::make('keperluan')
                    ->label('Keperluan')
                    ->limit(30)
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                Filter::make('hari_ini')
                    ->label('Kunjungan Hari Ini')
                    ->query(fn (Builder $query) => $query->whereDate('tanggal_kunjungan', Carbon::today())),

                Filter::make('bulan_ini')
                    ->label('Kunjungan Bulan Ini')
                    ->query(fn (Builder $query) => $query->whereMonth('tanggal_kunjungan', Carbon::now()->month)->whereYear('tanggal_kunjungan', Carbon::now()->year)),

                SelectFilter::make('jenis_pengunjung')
                    ->label('Kategori Pengunjung')
                    ->options([
                        'Siswa' => 'Siswa',
                        'Guru' => 'Guru',
                        'Tenaga Kependidikan' => 'Tenaga Kependidikan',
                        'Orang Tua / Wali' => 'Orang Tua / Wali Murid',
                        'Umum' => 'Tamu / Umum',
                    ]),

                SelectFilter::make('tujuan_kunjungan')
                    ->label('Tujuan Kunjungan')
                    ->options([
                        'Membaca Buku' => 'Membaca Buku',
                        'Meminjam Buku' => 'Meminjam Buku',
                        'Mengembalikan Buku' => 'Mengembalikan Buku',
                        'Mengerjakan Tugas / Belajar' => 'Mengerjakan Tugas / Belajar',
                        'Akses Komputer & Internet' => 'Akses Komputer & Internet',
                        'Kegiatan Literasi' => 'Kegiatan Literasi',
                        'Lainnya' => 'Lainnya',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageKunjunganPerpus::route('/'),
        ];
    }
}
