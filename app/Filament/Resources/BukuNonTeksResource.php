<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BukuNonTeksResource\Pages;
use App\Models\BukuNonTeks;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class BukuNonTeksResource extends Resource
{
    protected static ?string $model = BukuNonTeks::class;

    protected static ?string $slug = 'ebook';

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationLabel = 'Koleksi E-Book';

    protected static ?string $modelLabel = 'E-Book';

    protected static ?string $pluralModelLabel = 'Koleksi E-Book & Literasi';

    protected static ?string $navigationGroup = 'Pusat Dokumen & E-Library';

    protected static ?int $navigationSort = 1;

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole(['Super Admin', 'Admin Web']) ?? false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi E-Book & Koleksi Buku')->schema([
                    Grid::make(3)->schema([
                        TextInput::make('title')
                            ->label('Judul E-Book / Buku')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state)))
                            ->placeholder('Contoh: Petualangan Sains: Menjelajahi Tata Surya')
                            ->columnSpan(2),

                        TextInput::make('kode_buku')
                            ->label('Kode / No. Induk Buku')
                            ->placeholder('Contoh: BK-001 / BKP-2024'),
                    ]),

                    TextInput::make('slug')
                        ->label('Slug')
                        ->required(),

                    Grid::make(2)->schema([
                        Select::make('category_id')
                            ->label('Kategori E-Book')
                            ->relationship('categoryRelation', 'name')
                            ->searchable()
                            ->preload()
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->label('Nama Kategori E-Book')
                                    ->required()
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state))),
                                TextInput::make('slug')
                                    ->label('Slug URL')
                                    ->required(),
                                Textarea::make('description')
                                    ->label('Deskripsi')
                                    ->rows(2),
                            ])
                            ->afterStateUpdated(function (Set $set, ?int $state) {
                                if ($state) {
                                    $cat = \App\Models\EbookCategory::find($state);
                                    if ($cat) {
                                        $set('category', $cat->name);
                                    }
                                }
                            })
                            ->live(),

                        TextInput::make('category')
                            ->label('Label Kategori (Fallback/Sinkron)')
                            ->helperText('Otomatis terisi dari kategori pilihan atau ketik kustom')
                            ->nullable(),
                    ]),

                    Grid::make(2)->schema([
                        TextInput::make('author')
                            ->label('Penulis / Pengarang')
                            ->placeholder('Nama penulis atau tim penyusun'),

                        TextInput::make('publisher')
                            ->label('Penerbit')
                            ->placeholder('Nama penerbit buku'),
                    ]),

                    Grid::make(2)->schema([
                        TextInput::make('published_year')
                            ->label('Tahun Terbit')
                            ->placeholder('Contoh: 2024'),

                        TextInput::make('isbn')
                            ->label('Nomor ISBN (Opsional)')
                            ->placeholder('978-602-xxx-xxx-x'),
                    ]),

                    Grid::make(3)->schema([
                        TextInput::make('stok')
                            ->label('Total Eksemplar Fisik')
                            ->numeric()
                            ->default(1)
                            ->required(),

                        TextInput::make('stok_tersedia')
                            ->label('Stok Siap Dipinjam')
                            ->numeric()
                            ->default(1)
                            ->required(),

                        TextInput::make('lokasi_rak')
                            ->label('Lokasi Rak / Lemari')
                            ->placeholder('Contoh: Rak A-02 / Lemari Referensi'),
                    ]),

                    Grid::make(2)->schema([
                        FileUpload::make('cover_image')
                            ->label('Cover Buku (JPG / PNG / WebP)')
                            ->directory('buku-cover')
                            ->disk('public')
                            ->visibility('public')
                            ->image()
                            ->maxSize(10240)
                            ->nullable(),

                        FileUpload::make('file_path')
                            ->label('Berkas E-Book Digital (PDF)')
                            ->directory('buku-non-teks')
                            ->disk('public')
                            ->visibility('public')
                            ->acceptedFileTypes(['application/pdf', 'application/epub+zip', 'application/octet-stream'])
                            ->maxSize(65536)
                            ->preserveFilenames()
                            ->helperText('Format PDF atau EPUB (Maksimal 64 MB). Kosongkan jika hanya mencatat buku fisik perpustakaan.')
                            ->nullable(),
                    ]),

                    Textarea::make('synopsis')
                        ->label('Sinopsis / Deskripsi Buku')
                        ->placeholder('Ringkasan isi buku nonteks atau target pembaca...')
                        ->rows(3),

                    Toggle::make('is_active')
                        ->label('Tersedia untuk Publik / Siswa')
                        ->default(true),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('cover_image')
                    ->label('Cover')
                    ->square()
                    ->defaultImageUrl(url('images/default-book.png')),

                TextColumn::make('title')
                    ->label('Judul Buku')
                    ->searchable()
                    ->weight('bold')
                    ->description(fn (BukuNonTeks $record) => ($record->kode_buku ? '[' . $record->kode_buku . '] ' : '') . ($record->lokasi_rak ? 'Rak: ' . $record->lokasi_rak : ''))
                    ->wrap(),

                TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->color('info'),

                TextColumn::make('author')
                    ->label('Penulis')
                    ->searchable(),

                TextColumn::make('stok_tersedia')
                    ->label('Stok Sisa')
                    ->badge()
                    ->color(fn (int $state): string => $state > 0 ? 'success' : 'danger')
                    ->formatStateUsing(fn (BukuNonTeks $record) => $record->stok_tersedia . ' / ' . $record->stok)
                    ->sortable(),

                TextColumn::make('download_count')
                    ->label('Dibaca/Unduh')
                    ->badge()
                    ->color('gray')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                ToggleColumn::make('is_active')
                    ->label('Aktif'),
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageBukuNonTeks::route('/'),
        ];
    }
}

