<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PeminjamanBukuResource\Pages;
use App\Models\BukuNonTeks;
use App\Models\PeminjamanBuku;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PeminjamanBukuResource extends Resource
{
    protected static ?string $model = PeminjamanBuku::class;

    protected static ?string $slug = 'peminjaman-buku';

    protected static ?string $navigationIcon = 'heroicon-o-arrows-right-left';

    protected static ?string $navigationLabel = 'Sirkulasi & Peminjaman';

    protected static ?string $modelLabel = 'Peminjaman Buku';

    protected static ?string $pluralModelLabel = 'Peminjaman & Sirkulasi Buku';

    protected static ?string $navigationGroup = 'Pusat Dokumen & E-Library';

    protected static ?int $navigationSort = 3;

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole(['Super Admin', 'Admin Web']) ?? false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi Peminjam')->schema([
                    Grid::make(3)->schema([
                        TextInput::make('kode_transaksi')
                            ->label('Kode Transaksi')
                            ->default(fn () => PeminjamanBuku::generateKodeTransaksi())
                            ->required()
                            ->readOnly(),

                        TextInput::make('nama_peminjam')
                            ->label('Nama Lengkap Peminjam')
                            ->required()
                            ->placeholder('Contoh: Ahmad Rizki'),

                        Select::make('jenis_peminjam')
                            ->label('Kategori Peminjam')
                            ->options([
                                'Siswa' => 'Siswa',
                                'Guru' => 'Guru',
                                'Tenaga Kependidikan' => 'Tenaga Kependidikan',
                                'Umum' => 'Masyarakat / Tamu',
                            ])
                            ->default('Siswa')
                            ->required(),
                    ]),

                    Grid::make(3)->schema([
                        TextInput::make('nomor_identitas')
                            ->label('NISN / NIP / NIK')
                            ->placeholder('Nomor induk identitas peminjam'),

                        TextInput::make('kelas_jurusan')
                            ->label('Kelas / Jabatan')
                            ->placeholder('Contoh: Kelas 7 SMPLB / Guru Kelas'),

                        TextInput::make('no_telepon')
                            ->label('No. WhatsApp / HP')
                            ->tel()
                            ->placeholder('081234567890'),
                    ]),
                ]),

                Section::make('Buku yang Dipinjam')->schema([
                    Grid::make(2)->schema([
                        Select::make('buku_id')
                            ->label('Pilih Buku dari Katalog (Opsional)')
                            ->relationship('buku', 'title')
                            ->searchable()
                            ->preload()
                            ->live()
                            ->afterStateUpdated(function (Set $set, ?int $state) {
                                if ($state) {
                                    $buku = BukuNonTeks::find($state);
                                    if ($buku) {
                                        $set('judul_buku', $buku->title);
                                    }
                                }
                            })
                            ->helperText('Pilih dari katalog atau ketik manual judul buku di sebelah kanan.'),

                        TextInput::make('judul_buku')
                            ->label('Judul Buku')
                            ->required()
                            ->placeholder('Ketik atau pilih judul buku'),
                    ]),
                ]),

                Section::make('Waktu Peminjaman & Status')->schema([
                    Grid::make(3)->schema([
                        DatePicker::make('tanggal_pinjam')
                            ->label('Tanggal Pinjam')
                            ->default(Carbon::today())
                            ->required(),

                        DatePicker::make('tanggal_jatuh_tempo')
                            ->label('Batas Pengembalian (Jatuh Tempo)')
                            ->default(Carbon::today()->addDays(7))
                            ->required()
                            ->helperText('Default: 7 hari sejak tanggal pinjam.'),

                        Select::make('status')
                            ->label('Status Peminjaman')
                            ->options([
                                'dipinjam' => 'Sedang Dipinjam',
                                'dikembalikan' => 'Sudah Dikembalikan',
                                'terlambat' => 'Terlambat',
                                'hilang' => 'Buku Hilang / Rusak',
                            ])
                            ->default('dipinjam')
                            ->required(),
                    ]),

                    Grid::make(3)->schema([
                        DatePicker::make('tanggal_kembali')
                            ->label('Tanggal Kembali Aktual')
                            ->helperText('Diisi saat buku diserahkan kembali.'),

                        TextInput::make('denda')
                            ->label('Denda Keterlambatan')
                            ->numeric()
                            ->prefix('Rp')
                            ->default(0),

                        TextInput::make('petugas')
                            ->label('Petugas Layanan')
                            ->default(fn () => auth()->user()?->name ?? 'Petugas Perpustakaan'),
                    ]),

                    Textarea::make('catatan')
                        ->label('Catatan Peminjaman')
                        ->placeholder('Catatan kondisi buku, paraf, atau keterangan lainnya')
                        ->columnSpanFull(),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kode_transaksi')
                    ->label('Kode')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('bold'),

                TextColumn::make('nama_peminjam')
                    ->label('Peminjam')
                    ->searchable()
                    ->sortable()
                    ->description(fn (PeminjamanBuku $record) => $record->jenis_peminjam . ($record->kelas_jurusan ? ' • ' . $record->kelas_jurusan : '')),

                TextColumn::make('judul_buku')
                    ->label('Buku yang Dipinjam')
                    ->searchable()
                    ->limit(30)
                    ->tooltip(fn (PeminjamanBuku $record) => $record->judul_buku),

                TextColumn::make('tanggal_pinjam')
                    ->label('Tgl Pinjam')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('tanggal_jatuh_tempo')
                    ->label('Jatuh Tempo')
                    ->date('d M Y')
                    ->sortable()
                    ->color(fn (PeminjamanBuku $record) => $record->isOverdue() ? 'danger' : null)
                    ->weight(fn (PeminjamanBuku $record) => $record->isOverdue() ? 'bold' : null),

                TextColumn::make('tanggal_kembali')
                    ->label('Tgl Kembali')
                    ->date('d M Y')
                    ->placeholder('-'),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state, PeminjamanBuku $record): string => match ($state) {
                        'dikembalikan' => 'success',
                        'dipinjam' => $record->isOverdue() ? 'danger' : 'warning',
                        'terlambat' => 'danger',
                        'hilang' => 'gray',
                        default => 'info',
                    })
                    ->formatStateUsing(function (string $state, PeminjamanBuku $record): string {
                        if ($state === 'dipinjam' && $record->isOverdue()) {
                            return 'Terlambat';
                        }
                        return match ($state) {
                            'dipinjam' => 'Dipinjam',
                            'dikembalikan' => 'Dikembalikan',
                            'terlambat' => 'Terlambat',
                            'hilang' => 'Hilang / Rusak',
                            default => ucfirst($state),
                        };
                    }),

                TextColumn::make('denda')
                    ->label('Denda')
                    ->money('IDR', true)
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label('Filter Status')
                    ->options([
                        'dipinjam' => 'Sedang Dipinjam',
                        'dikembalikan' => 'Sudah Dikembalikan',
                        'terlambat' => 'Terlambat',
                        'hilang' => 'Hilang / Rusak',
                    ]),

                SelectFilter::make('jenis_peminjam')
                    ->label('Jenis Peminjam')
                    ->options([
                        'Siswa' => 'Siswa',
                        'Guru' => 'Guru',
                        'Tenaga Kependidikan' => 'Tenaga Kependidikan',
                        'Umum' => 'Masyarakat / Tamu',
                    ]),

                Filter::make('terlambat')
                    ->label('Hanya Yang Terlambat')
                    ->query(fn (Builder $query) => $query->where('status', 'dipinjam')->where('tanggal_jatuh_tempo', '<', Carbon::today())),
            ])
            ->actions([
                Action::make('kembalikan')
                    ->label('Kembalikan')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (PeminjamanBuku $record) => in_array($record->status, ['dipinjam', 'terlambat']))
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi Pengembalian Buku')
                    ->modalDescription(fn (PeminjamanBuku $record) => "Tandai buku '{$record->judul_buku}' yang dipinjam oleh {$record->nama_peminjam} sebagai sudah dikembalikan hari ini?")
                    ->form([
                        DatePicker::make('tanggal_kembali')
                            ->label('Tanggal Pengembalian')
                            ->default(Carbon::today())
                            ->required(),
                        TextInput::make('denda')
                            ->label('Denda Keterlambatan / Ganti Rugi')
                            ->numeric()
                            ->prefix('Rp')
                            ->default(0),
                        TextInput::make('catatan')
                            ->label('Catatan Kondisi Buku')
                            ->placeholder('Contoh: Buku kembali dalam keadaan rapi'),
                    ])
                    ->action(function (PeminjamanBuku $record, array $data) {
                        $record->update([
                            'tanggal_kembali' => $data['tanggal_kembali'] ?? Carbon::today(),
                            'status' => 'dikembalikan',
                            'denda' => $data['denda'] ?? 0,
                            'catatan' => $data['catatan'] ?? $record->catatan,
                        ]);

                        if ($record->buku) {
                            $record->buku->increment('stok_tersedia');
                        }

                        Notification::make()
                            ->success()
                            ->title('Buku Berhasil Dikembalikan')
                            ->body("Buku '{$record->judul_buku}' telah dicatat kembali ke perpustakaan.")
                            ->send();
                    }),

                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManagePeminjamanBukus::route('/'),
        ];
    }
}
