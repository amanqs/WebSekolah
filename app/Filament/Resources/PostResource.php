<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Models\Category;
use App\Models\Post;
use App\Models\SuratPengaturan;
use App\Models\Tag;
use App\Services\PostAiAssistant;
use App\Settings\GeneralSettings;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $navigationLabel = 'Berita & Pengumuman';

    protected static ?string $navigationGroup = 'Portal Berita & Publikasi';

    protected static ?int $navigationSort = 1;

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole(['Super Admin', 'Admin Web']) ?? false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(3)->schema([
                    // Main column (span 2)
                    Section::make('Konten Berita')
                        ->headerActions([
                            Action::make('ai_tulis_artikel')
                                ->label('Tulis Artikel AI')
                                ->icon('heroicon-o-sparkles')
                                ->color('primary')
                                ->visible(fn () => static::canAccess())
                                ->modalHeading('Asisten AI Penulis Berita Sekolah')
                                ->modalDescription('Tuliskan poin kegiatan dan/atau unggah foto kegiatan. AI akan menyusun judul, paragraf berita, ringkasan, dan metadata SEO ke dalam form.')
                                ->modalSubmitActionLabel('Buat Draf ke Form')
                                ->form([
                                    static::aiNotConfiguredPlaceholder(),
                                    Textarea::make('catatan')
                                        ->label('Poin Kegiatan / Catatan Singkat')
                                        ->rows(4)
                                        ->placeholder("Contoh:\n- Siswa meraih Juara 2 FLS2N Menyanyi Solo Tingkat Jawa Tengah\n- Dilaksanakan di Semarang, pendamping Ibu Erlinna\n- Pesan Kepsek Ibu Sudarni: terus berkarya tanpa batas"),
                                    Grid::make(2)->schema([
                                        Select::make('gaya')
                                            ->label('Gaya Penulisan')
                                            ->options([
                                                'jurnalistik' => 'Berita Kegiatan Resmi (Informatif & Hangat)',
                                                'prestasi' => 'Apresiasi Prestasi / Kejuaraan (Inspiratif)',
                                                'pengumuman' => 'Pengumuman Resmi Sekolah / Wali Murid',
                                                'edukatif' => 'Artikel Edukatif / Pendidikan Khusus',
                                            ])
                                            ->default('jurnalistik')
                                            ->required(),
                                        Select::make('panjang')
                                            ->label('Panjang Artikel')
                                            ->options([
                                                'ringkas' => 'Ringkas (2-3 paragraf)',
                                                'sedang' => 'Sedang (4-5 paragraf + subjudul)',
                                                'mendalam' => 'Lengkap (5-7 paragraf terstruktur)',
                                            ])
                                            ->default('sedang')
                                            ->required(),
                                    ]),
                                    FileUpload::make('gambar_kegiatan')
                                        ->label('Foto Kegiatan / Sertifikat / Brosur (Opsional)')
                                        ->image()
                                        ->maxSize(5120)
                                        ->storeFiles(false)
                                        ->helperText('Unggah foto acara bila ingin AI ikut menggambarkan suasana foto.'),
                                    Toggle::make('pakai_gambar_utama')
                                        ->label('Jika foto di atas kosong, gunakan Gambar Utama di panel kanan (bila sudah diisi)')
                                        ->default(true),
                                    Toggle::make('terapkan_seo')
                                        ->label('Sekalian buat Ringkasan (Excerpt), Meta SEO & rekomendasi Kategori/Tag')
                                        ->default(true),
                                ])
                                ->action(function (array $data, Set $set, Get $get, ?Post $record): void {
                                    $assistant = app(PostAiAssistant::class);
                                    $attachment = static::resolveImageAttachment(
                                        $data['gambar_kegiatan'] ?? null,
                                        !empty($data['pakai_gambar_utama']) ? $get('featured_image') : null
                                    );

                                    try {
                                        $result = $assistant->generateArticle([
                                            'notes' => $data['catatan'] ?? '',
                                            'style' => $data['gaya'] ?? 'jurnalistik',
                                            'length' => $data['panjang'] ?? 'sedang',
                                            'include_seo' => (bool) ($data['terapkan_seo'] ?? true),
                                            'attachment' => $attachment,
                                            'school_name' => static::resolveSchoolName(),
                                            'categories' => Category::query()->orderBy('id')->get(['id', 'name']),
                                            'tags' => Tag::query()->orderBy('id')->get(['id', 'name']),
                                            'today' => now()->toDateString(),
                                        ]);
                                    } catch (\RuntimeException $e) {
                                        Notification::make()
                                            ->title('Gagal membuat draf berita AI')
                                            ->body($e->getMessage())
                                            ->danger()
                                            ->send();

                                        return;
                                    }

                                    $set('title', $result['title']);
                                    $set('slug', static::uniquePostSlug($result['title'], $record));
                                    $set('excerpt', $result['excerpt']);
                                    $set('content', $result['content']);

                                    if (!empty($data['terapkan_seo'])) {
                                        $set('meta_title', $result['meta_title']);
                                        $set('meta_description', $result['meta_description']);
                                        if (empty($get('category_id')) && $result['category_id'] !== null) {
                                            $set('category_id', $result['category_id']);
                                        }
                                        if (empty($get('tags')) && !empty($result['tag_ids'])) {
                                            $set('tags', $result['tag_ids']);
                                        }
                                    }

                                    Notification::make()
                                        ->title('Draf artikel AI diisikan ke form')
                                        ->body($result['catatan_ai'] . ' Silakan tinjau kembali sebelum menyimpan.')
                                        ->success()
                                        ->send();
                                }),
                            Action::make('ai_rapikan_konten')
                                ->label('Rapikan Bahasa')
                                ->icon('heroicon-o-language')
                                ->color('gray')
                                ->visible(fn () => static::canAccess())
                                ->modalHeading('Rapikan Bahasa & Struktur Berita (EYD V)')
                                ->modalDescription('AI akan memperbaiki ejaan, alur paragraf, dan kerapian HTML isi berita saat ini tanpa mengubah nama, tanggal, atau angka faktual.')
                                ->modalSubmitActionLabel('Rapikan Isi Berita')
                                ->form([
                                    static::aiNotConfiguredPlaceholder(),
                                    Select::make('gaya')
                                        ->label('Nada & Gaya Bahasa')
                                        ->options([
                                            'baku' => 'Baku Tata Bahasa Indonesia (EYD V)',
                                            'hangat' => 'Lebih Hangat & Komunikatif untuk Wali Murid',
                                            'ringkas' => 'Lebih Padat & Mudah Dipindai',
                                        ])
                                        ->default('baku')
                                        ->required(),
                                ])
                                ->action(function (array $data, Set $set, Get $get): void {
                                    $assistant = app(PostAiAssistant::class);

                                    try {
                                        $result = $assistant->polishContent([
                                            'content' => (string) ($get('content') ?? ''),
                                            'title' => (string) ($get('title') ?? ''),
                                            'style' => $data['gaya'] ?? 'baku',
                                            'school_name' => static::resolveSchoolName(),
                                        ]);
                                    } catch (\RuntimeException $e) {
                                        Notification::make()
                                            ->title('Gagal merapikan isi berita')
                                            ->body($e->getMessage())
                                            ->danger()
                                            ->send();

                                        return;
                                    }

                                    $set('content', $result['content']);

                                    Notification::make()
                                        ->title('Isi berita berhasil dirapikan AI')
                                        ->body($result['catatan_ai'])
                                        ->success()
                                        ->send();
                                }),
                        ])
                        ->schema([
                            TextInput::make('title')
                                ->label('Judul Berita')
                                ->required()
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state)))
                                ->placeholder('Contoh: Prestasi Membanggakan Siswa di Olimpiade Sains'),
                            TextInput::make('slug')
                                ->label('Slug URL')
                                ->required()
                                ->unique(Post::class, 'slug', ignoreRecord: true),
                            Textarea::make('excerpt')
                                ->label('Ringkasan / Kutipan')
                                ->rows(3)
                                ->placeholder('Ringkasan singkat yang memikat untuk cuplikan berita...'),
                            RichEditor::make('content')
                                ->label('Isi Lengkap Berita')
                                ->required()
                                ->fileAttachmentsDirectory('posts/attachments'),
                        ])->columnSpan(2),

                    // Sidebar column (span 1)
                    Section::make('Publikasi & Meta')
                        ->schema([
                            FileUpload::make('featured_image')
                                ->label('Gambar Utama')
                                ->image()
                                ->directory('posts')
                                ->imageEditor(),
                            Select::make('category_id')
                                ->label('Kategori')
                                ->relationship('category', 'name')
                                ->searchable()
                                ->preload()
                                ->required()
                                ->createOptionForm([
                                    TextInput::make('name')->required(),
                                    TextInput::make('slug')->required(),
                                ]),
                            Select::make('tags')
                                ->label('Tag / Topik')
                                ->relationship('tags', 'name')
                                ->multiple()
                                ->preload(),
                            DateTimePicker::make('published_at')
                                ->label('Waktu Publikasi')
                                ->default(now())
                                ->required(),
                            Toggle::make('is_published')
                                ->label('Terbitkan Berita')
                                ->default(true),
                            Section::make('Optimasi SEO (Google & Medsos)')
                                ->headerActions([
                                    Action::make('ai_optimasi_seo')
                                        ->label('Buat SEO AI')
                                        ->icon('heroicon-o-sparkles')
                                        ->color('info')
                                        ->visible(fn () => static::canAccess())
                                        ->requiresConfirmation()
                                        ->modalHeading('Buat Ringkasan & Metadata SEO Otomatis?')
                                        ->modalDescription('AI akan membaca Judul & Isi Berita saat ini untuk mengisi Ringkasan (Excerpt), Meta Title SEO, Meta Description, dan menyarankan Tag yang sesuai.')
                                        ->modalSubmitActionLabel('Generate SEO')
                                        ->action(function (Set $set, Get $get): void {
                                            $assistant = app(PostAiAssistant::class);

                                            try {
                                                $result = $assistant->generateSeo([
                                                    'title' => (string) ($get('title') ?? ''),
                                                    'content' => (string) ($get('content') ?? ''),
                                                    'school_name' => static::resolveSchoolName(),
                                                    'tags' => Tag::query()->orderBy('id')->get(['id', 'name']),
                                                ]);
                                            } catch (\RuntimeException $e) {
                                                Notification::make()
                                                    ->title('Gagal membuat SEO AI')
                                                    ->body($e->getMessage())
                                                    ->danger()
                                                    ->send();

                                                return;
                                            }

                                            $set('excerpt', $result['excerpt']);
                                            $set('meta_title', $result['meta_title']);
                                            $set('meta_description', $result['meta_description']);
                                            if (empty($get('tags')) && !empty($result['tag_ids'])) {
                                                $set('tags', $result['tag_ids']);
                                            }

                                            Notification::make()
                                                ->title('Ringkasan & SEO berhasil dibuat AI')
                                                ->body($result['catatan_ai'])
                                                ->success()
                                                ->send();
                                        }),
                                ])
                                ->collapsed()
                                ->schema([
                                    TextInput::make('meta_title')->label('Meta Title SEO'),
                                    Textarea::make('meta_description')->label('Meta Description')->rows(2),
                                ]),
                            Select::make('user_id')
                                ->label('Penulis')
                                ->relationship('user', 'name')
                                ->default(auth()->id())
                                ->required(),
                        ])->columnSpan(1),
                ]),
            ]);
    }

    protected static function aiNotConfiguredPlaceholder(): Placeholder
    {
        return Placeholder::make('ai_warning')
            ->hidden(fn () => app(PostAiAssistant::class)->isConfigured())
            ->label('')
            ->content(new HtmlString(
                '<div class="rounded-lg border border-amber-300 bg-amber-50 px-3 py-2 text-xs text-amber-800">'
                . '<strong>API Key AI belum diatur.</strong> Klik tombol <strong>Pengaturan AI</strong> di halaman Daftar Berita atau atur di menu <code>/surat</code> terlebih dahulu.'
                . '</div>'
            ));
    }

    protected static function resolveSchoolName(): string
    {
        try {
            $name = trim((string) (app(GeneralSettings::class)->school_name ?? ''));
            if ($name !== '') {
                return $name;
            }
        } catch (\Throwable) {
        }

        return SuratPengaturan::current()->nama_sekolah ?: 'SLB Negeri Grobogan';
    }

    protected static function uniquePostSlug(string $title, ?Post $record): string
    {
        $base = Str::slug($title);
        if ($base === '') {
            $base = 'berita-' . now()->format('YmdHis');
        }

        $candidate = $base;
        $suffix = 2;
        while (Post::query()
            ->when($record, fn ($q) => $q->where('id', '!=', $record->id))
            ->where('slug', $candidate)
            ->exists()) {
            $candidate = "{$base}-{$suffix}";
            $suffix++;
        }

        return $candidate;
    }

    /**
     * Resolve optional image from either the modal upload (temporary) or sidebar featured_image.
     *
     * @return array{mime_type: string, base64: string}|null
     */
    protected static function resolveImageAttachment(mixed $modalImage, mixed $sidebarImage): ?array
    {
        $modalCandidate = static::extractFirstFileCandidate($modalImage);
        if ($modalCandidate !== null) {
            $resolved = static::readImageCandidate($modalCandidate, deleteAfterRead: true);
            if ($resolved !== null) {
                return $resolved;
            }
        }

        $sidebarCandidate = static::extractFirstFileCandidate($sidebarImage);
        if ($sidebarCandidate !== null) {
            return static::readImageCandidate($sidebarCandidate, deleteAfterRead: false);
        }

        return null;
    }

    protected static function extractFirstFileCandidate(mixed $raw): mixed
    {
        if ($raw instanceof TemporaryUploadedFile) {
            return $raw;
        }
        if (is_string($raw) && trim($raw) !== '') {
            return trim($raw);
        }
        if (is_array($raw) && $raw !== []) {
            return static::extractFirstFileCandidate(Arr::first($raw));
        }

        return null;
    }

    /**
     * @return array{mime_type: string, base64: string}|null
     */
    protected static function readImageCandidate(mixed $candidate, bool $deleteAfterRead): ?array
    {
        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];

        if ($candidate instanceof TemporaryUploadedFile) {
            $bytes = (string) $candidate->get();
            $mime = (string) ($candidate->getMimeType() ?: 'image/jpeg');
            if ($deleteAfterRead) {
                try {
                    $candidate->delete();
                } catch (\Throwable) {
                }
            }
            if ($bytes === '' || !in_array($mime, $allowedMimes, true)) {
                return null;
            }

            return [
                'mime_type' => $mime,
                'base64' => base64_encode($bytes),
            ];
        }

        if (is_string($candidate) && Storage::disk('public')->exists($candidate)) {
            $bytes = (string) Storage::disk('public')->get($candidate);
            $mime = (string) (Storage::disk('public')->mimeType($candidate) ?: 'image/jpeg');
            if ($bytes === '' || !in_array($mime, $allowedMimes, true)) {
                return null;
            }

            return [
                'mime_type' => $mime,
                'base64' => base64_encode($bytes),
            ];
        }

        return null;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('featured_image')->label('Foto')->circular(false)->width(70)->height(50),
                TextColumn::make('title')->label('Judul')->searchable()->sortable()->weight('bold')->limit(45),
                TextColumn::make('category.name')->label('Kategori')->badge()->color('info'),
                TextColumn::make('view_count')->label('Dilihat')->badge()->color('gray')->sortable(),
                TextColumn::make('published_at')->label('Tanggal')->date('d M Y')->sortable(),
                ToggleColumn::make('is_published')->label('Tayang'),
            ])
            ->defaultSort('published_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name'),
                Tables\Filters\TernaryFilter::make('is_published')
                    ->label('Status Publikasi'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}

