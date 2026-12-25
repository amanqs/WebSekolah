<?php

namespace Tests\Feature;

use App\Filament\Resources\PostResource;
use App\Filament\Resources\PostResource\Pages\CreatePost;
use App\Filament\Resources\PostResource\Pages\EditPost;
use App\Filament\Resources\PostResource\Pages\ListPosts;
use App\Models\Category;
use App\Models\Post;
use App\Models\SuratPengaturan;
use App\Models\Tag;
use App\Models\User;
use App\Services\PostAiAssistant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PostAiAssistantTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->artisan('migrate', ['--path' => 'database/settings']);

        Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'Admin Web', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'Admin PPDB', 'guard_name' => 'web']);
    }

    public function test_sanitize_html_strips_xss_and_keeps_trix_tags(): void
    {
        $assistant = app(PostAiAssistant::class);

        $dirty = '<h1>Judul H1</h1>'
            . '<p onclick="alert(1)" style="color:red">Paragraf <strong>tebal</strong> dan <em>miring</em>.</p>'
            . '<script>window.hack=true;</script>'
            . '<svg onload="alert(2)"></svg>'
            . '<ul><li>Poin pertama</li><li><a href="javascript:alert(3)" onclick="x()">Link Jahat</a></li>'
            . '<li><a href="https://slbngrobogan.sch.id/berita" target="_blank">Link Resmi</a></li></ul>';

        $clean = $assistant->sanitizeHtml($dirty);

        $this->assertStringContainsString('<h2>Judul H1</h2>', $clean);
        $this->assertStringNotContainsString('<h1>', $clean);
        $this->assertStringContainsString('<p>Paragraf <strong>tebal</strong> dan <em>miring</em>.</p>', $clean);
        $this->assertStringContainsString('href="https://slbngrobogan.sch.id/berita"', $clean);
        $this->assertStringNotContainsString('<script', $clean);
        $this->assertStringNotContainsString('window.hack', $clean);
        $this->assertStringNotContainsString('<svg', $clean);
        $this->assertStringNotContainsString('onclick', $clean);
        $this->assertStringNotContainsString('onload', $clean);
        $this->assertStringNotContainsString('style=', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
    }

    public function test_list_posts_pengaturan_ai_saves_encrypted_key_and_respects_role(): void
    {
        $ppdbAdmin = User::create([
            'name' => 'Admin PPDB',
            'email' => 'ppdb_posts@sekolah.sch.id',
            'password' => bcrypt('password'),
        ]);
        $ppdbAdmin->assignRole('Admin PPDB');

        $this->actingAs($ppdbAdmin)
            ->get('/admin/posts')
            ->assertStatus(403);

        $webAdmin = User::create([
            'name' => 'Admin Berita',
            'email' => 'web_posts@sekolah.sch.id',
            'password' => bcrypt('password'),
        ]);
        $webAdmin->assignRole('Admin Web');
        $this->actingAs($webAdmin);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => json_encode(['ok' => true, 'pesan' => 'Gemini Terhubung']),
                        ]],
                    ],
                ]],
            ], 200),
        ]);

        Livewire::test(ListPosts::class)
            ->assertActionExists('pengaturan_ai')
            ->callAction('pengaturan_ai', data: [
                'ai_provider' => 'gemini',
                'ai_model' => 'gemini-2.5-flash',
                'ai_base_url' => '',
                'ai_api_key' => 'AIzaPostSecretKey5678',
                'clear_ai_api_key' => false,
                'uji_koneksi' => true,
            ])
            ->assertHasNoActionErrors()
            ->assertNotified('Pengaturan AI disimpan & terhubung!');

        $cfg = SuratPengaturan::current();
        $this->assertNotEquals('AIzaPostSecretKey5678', $cfg->getRawOriginal('ai_api_key'));
        $this->assertEquals('AIzaPostSecretKey5678', $cfg->decryptedDbAiApiKey());
    }

    public function test_post_resource_ai_draft_vision_polish_and_seo_actions_work(): void
    {
        $admin = User::create([
            'name' => 'Super Editor Berita',
            'email' => 'editor@sekolah.sch.id',
            'password' => bcrypt('password'),
        ]);
        $admin->assignRole('Admin Web');
        $this->actingAs($admin);

        SuratPengaturan::current()->update([
            'ai_provider' => 'gemini',
            'ai_model' => 'gemini-2.5-flash',
            'ai_api_key' => 'AIzaBeritaKey9999',
        ]);

        $catPrestasi = Category::create(['name' => 'Prestasi Siswa', 'slug' => 'prestasi-siswa']);
        $tagFl2sn = Tag::create(['name' => 'FLS2N', 'slug' => 'fls2n']);
        $tagInklusif = Tag::create(['name' => 'Prestasi', 'slug' => 'prestasi']);

        // Existing post to verify unique slug suffix handling
        Post::create([
            'user_id' => $admin->id,
            'category_id' => $catPrestasi->id,
            'title' => 'Siswa SLB Negeri Grobogan Raih Juara FLS2N',
            'slug' => 'siswa-slb-negeri-grobogan-raih-juara-fls2n',
            'content' => '<p>Berita lama.</p>',
            'is_published' => true,
            'published_at' => now(),
        ]);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::sequence()
                // 1. ai_tulis_artikel response
                ->push([
                    'candidates' => [[
                        'content' => [
                            'parts' => [[
                                'text' => json_encode([
                                    'title' => 'Siswa SLB Negeri Grobogan Raih Juara FLS2N',
                                    'excerpt' => 'Prestasi membanggakan diraih peserta didik SLB Negeri Grobogan pada ajang FLS2N tingkat provinsi.',
                                    'content' => '<p>Peserta didik kami kembali menorehkan prestasi membanggakan di Semarang.</p><h2>Dukungan Penuh Sekolah</h2><p onclick="alert(1)">Kepala sekolah menyampaikan apresiasi atas kerja keras siswa dan pembimbing.</p><script>evil()</script>',
                                    'meta_title' => 'Juara FLS2N Provinsi - SLB Negeri Grobogan',
                                    'meta_description' => 'Siswa SLB Negeri Grobogan berhasil meraih juara lomba FLS2N tingkat Provinsi Jawa Tengah.',
                                    'category_id' => $catPrestasi->id,
                                    'tag_ids' => [$tagFl2sn->id, $tagInklusif->id, 99999],
                                    'catatan_ai' => 'Artikel prestasi dan foto berhasil disusun.',
                                ]),
                            ]],
                        ],
                    ]],
                ], 200)
                // 2. ai_rapikan_konten response
                ->push([
                    'candidates' => [[
                        'content' => [
                            'parts' => [[
                                'text' => json_encode([
                                    'content' => '<p>Peserta didik SLB Negeri Grobogan menorehkan prestasi gemilang di ajang FLS2N tingkat Provinsi Jawa Tengah di Semarang.</p><h2>Apresiasi Kepala Sekolah</h2><p>Kepala sekolah menyampaikan rasa bangga dan mengajak seluruh warga sekolah terus berkarya.</p>',
                                    'catatan_ai' => 'Paragraf dan EYD artikel berhasil dirapikan.',
                                ]),
                            ]],
                        ],
                    ]],
                ], 200)
                // 3. ai_optimasi_seo response
                ->push([
                    'candidates' => [[
                        'content' => [
                            'parts' => [[
                                'text' => json_encode([
                                    'excerpt' => 'Ringkasan SEO terbaru untuk berita prestasi FLS2N SLB Negeri Grobogan.',
                                    'meta_title' => 'Prestasi Gemilang FLS2N SLB Negeri Grobogan',
                                    'meta_description' => 'Simak kisah membanggakan peserta didik SLB Negeri Grobogan yang berprestasi di FLS2N Provinsi.',
                                    'tag_ids' => [$tagFl2sn->id],
                                    'catatan_ai' => 'Metadata SEO diperbarui.',
                                ]),
                            ]],
                        ],
                    ]],
                ], 200),
        ]);

        $photo = UploadedFile::fake()->image('piala_fls2n.png', 800, 600);

        $component = Livewire::test(CreatePost::class)
            ->callFormComponentAction('konten-berita', 'ai_tulis_artikel', data: [
                'catatan' => 'Rizky juara FLS2N di Semarang didampingi Ibu Erlinna, diapresiasi Kepsek.',
                'gaya' => 'prestasi',
                'panjang' => 'sedang',
                'gambar_kegiatan' => $photo,
                'pakai_gambar_utama' => true,
                'terapkan_seo' => true,
            ])
            ->assertHasNoFormComponentActionErrors()
            ->assertNotified('Draf artikel AI diisikan ke form')
            ->assertSet('data.title', 'Siswa SLB Negeri Grobogan Raih Juara FLS2N')
            ->assertSet('data.slug', 'siswa-slb-negeri-grobogan-raih-juara-fls2n-2')
            ->assertSet('data.category_id', $catPrestasi->id)
            ->assertSet('data.meta_title', 'Juara FLS2N Provinsi - SLB Negeri Grobogan');

        $filledContent = $component->get('data.content');
        $this->assertStringContainsString('<h2>Dukungan Penuh Sekolah</h2>', $filledContent);
        $this->assertStringNotContainsString('<script>', $filledContent);
        $this->assertStringNotContainsString('onclick=', $filledContent);

        // Now polish existing content via ai_rapikan_konten
        $component->callFormComponentAction('konten-berita', 'ai_rapikan_konten', data: [
            'gaya' => 'baku',
        ])
            ->assertHasNoFormComponentActionErrors()
            ->assertNotified('Isi berita berhasil dirapikan AI');

        $this->assertStringContainsString('<h2>Apresiasi Kepala Sekolah</h2>', $component->get('data.content'));

        // Also test EditPost -> ai_optimasi_seo header action on existing record
        $existing = Post::first();
        Livewire::test(EditPost::class, ['record' => $existing->getRouteKey()])
            ->callFormComponentAction('optimasi-seo-google-medsos', 'ai_optimasi_seo')
            ->assertHasNoFormComponentActionErrors()
            ->assertNotified('Ringkasan & SEO berhasil dibuat AI')
            ->assertSet('data.meta_title', 'Prestasi Gemilang FLS2N SLB Negeri Grobogan')
            ->assertSet('data.excerpt', 'Ringkasan SEO terbaru untuk berita prestasi FLS2N SLB Negeri Grobogan.');

        Http::assertSentCount(3);
    }
}
