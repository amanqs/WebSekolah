<?php

namespace App\Services;

use App\Models\SuratPengaturan;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use RuntimeException;

class PostAiAssistant
{
    public function __construct(protected SuratAiAssistant $ai)
    {
    }

    public function isConfigured(?SuratPengaturan $pengaturan = null): bool
    {
        $pengaturan ??= SuratPengaturan::current();

        return $pengaturan->resolvedAiApiKey() !== null;
    }

    public function resolveConfig(?SuratPengaturan $pengaturan = null, array $overrides = []): array
    {
        $pengaturan ??= SuratPengaturan::current();

        return $this->ai->resolveConfig($pengaturan, $overrides);
    }

    /**
     * Generate a full news article draft (+ optional SEO metadata & category/tags match) from notes and/or an event photo.
     */
    public function generateArticle(array $params, ?SuratPengaturan $pengaturan = null): array
    {
        $pengaturan ??= SuratPengaturan::current();
        $config = $this->ai->resolveConfig($pengaturan);

        $notes = trim((string) ($params['notes'] ?? ''));
        $attachment = $params['attachment'] ?? null;
        if ($notes === '' && $attachment === null) {
            throw new RuntimeException('Tuliskan poin-poin kegiatan atau unggah foto kegiatan terlebih dahulu.');
        }

        $schoolName = trim((string) ($params['school_name'] ?? '')) ?: ($pengaturan->nama_sekolah ?: 'SLB Negeri Grobogan');
        $style = (string) ($params['style'] ?? 'jurnalistik');
        $length = (string) ($params['length'] ?? 'sedang');
        $includeSeo = (bool) ($params['include_seo'] ?? true);
        $today = trim((string) ($params['today'] ?? '')) ?: Carbon::today()->toDateString();

        /** @var Collection $categories */
        $categories = $params['categories'] instanceof Collection
            ? $params['categories']
            : collect($params['categories'] ?? []);
        /** @var Collection $tags */
        $tags = $params['tags'] instanceof Collection
            ? $params['tags']
            : collect($params['tags'] ?? []);

        $styleGuide = match ($style) {
            'prestasi' => 'berita apresiasi prestasi siswa/guru yang inspiratif, hangat, dan membanggakan keluarga besar sekolah',
            'pengumuman' => 'pengumuman resmi website sekolah yang jelas, terstruktur, santun, dan mudah dipahami orang tua/wali murid',
            'edukatif' => 'artikel edukatif ringan tentang pendidikan inklusif/khusus dan pendampingan anak berkebutuhan khusus',
            default => 'berita kegiatan resmi sekolah yang informatif, hangat, faktual, dan profesional',
        };

        $lengthGuide = match ($length) {
            'ringkas' => '2 sampai 3 paragraf ringkas dan padat',
            'mendalam' => '5 sampai 7 paragraf lengkap dengan subjudul <h2> atau daftar poin <ul> bila relevan',
            default => '4 sampai 5 paragraf yang enak dibaca dengan 1-2 subjudul <h2> jika cocok',
        };

        $categoryList = $categories->map(fn ($c) => "- ID {$c->id}: {$c->name}")->implode("\n") ?: '(Belum ada kategori)';
        $tagList = $tags->map(fn ($t) => "- ID {$t->id}: {$t->name}")->implode("\n") ?: '(Belum ada tag)';

        $seoInstruction = $includeSeo
            ? 'Sertakan "excerpt" (~140-160 karakter), "meta_title" (maksimal 60 karakter SEO Google), dan "meta_description" (maksimal 155 karakter SEO Google).'
            : 'Tetap sertakan "excerpt" singkat (~140 karakter), sedangkan "meta_title" dan "meta_description" boleh dikosongkan "".';

        $systemPrompt = <<<PROMPT
Kamu adalah humas dan penulis artikel berita resmi website sekolah {$schoolName}.
Tanggal referensi hari ini: {$today}.

Kategori Berita Tersedia di Database (pilih category_id HANYA dari ID ini, atau null jika tidak cocok):
{$categoryList}

Tag / Topik Tersedia di Database (pilih tag_ids HANYA dari ID ini, maksimal 4, atau [] jika tidak cocok):
{$tagList}

Tugasmu menyusun draf artikel berita siap terbit untuk website sekolah berdasarkan poin kegiatan dan/atau foto yang diberikan.
Aturan penulisan:
1. Gaya tulisan: {$styleGuide}.
2. Panjang artikel: {$lengthGuide}.
3. Ejaan baku Bahasa Indonesia (EYD V), ramah untuk wali murid dan masyarakat umum.
4. DILARANG mengarang kutipan langsung tokoh, skor, angka dana, atau nama orang yang tidak disebutkan oleh admin. Jika ada foto kegiatan, gambarkan suasananya secara natural tanpa mengarang nama siswa.
5. Format "content": HTML bersih ramah editor Trix (gunakan hanya tag <p>, <h2>, <h3>, <ul>, <ol>, <li>, <blockquote>, <strong>, <em>). JANGAN memakai <h1>, <script>, atau class/inline style.
6. {$seoInstruction}
7. Balas HANYA JSON valid dengan struktur persis:
{
  "title": "string judul berita menarik tanpa hashtag",
  "excerpt": "string ringkasan singkat untuk kartu berita",
  "content": "<p>...</p>",
  "meta_title": "string",
  "meta_description": "string",
  "category_id": 1,
  "tag_ids": [1, 2],
  "catatan_ai": "string 1 kalimat ringkasan hasil penyusunan"
}
PROMPT;

        $userParts = [];
        if ($attachment !== null) {
            $userParts[] = 'Perhatikan foto kegiatan / dokumentasi terlampir untuk memperkaya deskripsi artikel secara akurat.';
        }
        if ($notes !== '') {
            $userParts[] = "Poin / Catatan Kegiatan dari Admin:\n\"\"\"\n{$notes}\n\"\"\"";
        }
        $userParts[] = 'Kembalikan HANYA JSON valid sesuai schema.';

        $decoded = $this->ai->completeJson($config, $systemPrompt, implode("\n\n", $userParts), $attachment, 55);

        $title = $this->cleanTitle((string) ($decoded['title'] ?? ''));
        $content = $this->sanitizeHtml((string) ($decoded['content'] ?? ''));

        if ($title === '' || trim(strip_tags($content)) === '') {
            throw new RuntimeException('AI tidak menghasilkan judul atau isi artikel yang valid. Silakan coba lagi dengan poin yang lebih jelas.');
        }

        $plainContent = trim(preg_replace('/\s+/', ' ', strip_tags($content)) ?? '');
        $excerpt = $this->limitText((string) ($decoded['excerpt'] ?? ''), 190) ?: Str::limit($plainContent, 160);
        $metaTitle = $includeSeo
            ? ($this->limitText((string) ($decoded['meta_title'] ?? ''), 70) ?: Str::limit($title, 60, ''))
            : '';
        $metaDesc = $includeSeo
            ? ($this->limitText((string) ($decoded['meta_description'] ?? ''), 160) ?: Str::limit($excerpt, 155))
            : '';

        $validCategoryIds = $categories->pluck('id')->map(fn ($id) => (int) $id)->flip()->all();
        $rawCategoryId = $decoded['category_id'] ?? null;
        $categoryId = (is_numeric($rawCategoryId) && isset($validCategoryIds[(int) $rawCategoryId]))
            ? (int) $rawCategoryId
            : null;

        $validTagIds = $tags->pluck('id')->map(fn ($id) => (int) $id)->flip()->all();
        $tagIds = [];
        if (is_array($decoded['tag_ids'] ?? null)) {
            foreach ($decoded['tag_ids'] as $rawTagId) {
                $id = (int) $rawTagId;
                if (isset($validTagIds[$id]) && !in_array($id, $tagIds, true)) {
                    $tagIds[] = $id;
                }
            }
        }

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'excerpt' => $excerpt,
            'content' => $content,
            'meta_title' => $metaTitle,
            'meta_description' => $metaDesc,
            'category_id' => $categoryId,
            'tag_ids' => $tagIds,
            'catatan_ai' => trim((string) ($decoded['catatan_ai'] ?? '')) ?: 'Draf artikel berita berhasil disusun oleh AI.',
            'provider' => $config['provider'],
            'model' => $config['model'],
        ];
    }

    /**
     * Refine existing article HTML content (EYD V, flow, readability) while preserving factual information and links.
     */
    public function polishContent(array $params, ?SuratPengaturan $pengaturan = null): array
    {
        $pengaturan ??= SuratPengaturan::current();
        $config = $this->ai->resolveConfig($pengaturan);

        $rawContent = (string) ($params['content'] ?? '');
        if (trim(strip_tags($rawContent)) === '') {
            throw new RuntimeException('Isi Lengkap Berita masih kosong. Tulis draf terlebih dahulu sebelum dirapikan dengan AI.');
        }

        $title = trim((string) ($params['title'] ?? ''));
        $style = (string) ($params['style'] ?? 'baku');
        $schoolName = trim((string) ($params['school_name'] ?? '')) ?: ($pengaturan->nama_sekolah ?: 'SLB Negeri Grobogan');

        $styleDesc = match ($style) {
            'hangat' => 'lebih mengalir, komunikatif, dan hangat untuk orang tua serta masyarakat tanpa mengurangi kesopanan',
            'ringkas' => 'lebih padat, efektif, mudah dipindai (dengan paragraf pendek/poin), tanpa pengulangan kata',
            default => 'baku sesuai EYD V, rapi struktur paragrafnya, dan layak tayang sebagai berita resmi sekolah',
        };

        $systemPrompt = <<<PROMPT
Kamu adalah editor naskah berita resmi {$schoolName}.
Tugasmu merapikan isi artikel berita agar {$styleDesc}.
Aturan ketat:
1. JANGAN mengubah nama orang, jabatan, tanggal, lokasi, skor, angka, atau fakta asli.
2. Pertahankan tautan <a href="..."> yang sudah ada bila relevan.
3. Gunakan HANYA tag HTML bersih untuk Trix editor: <p>, <h2>, <h3>, <ul>, <ol>, <li>, <blockquote>, <strong>, <em>, <a>. Jangan gunakan <h1> atau <script>.
4. Balas HANYA JSON valid:
{"content": "<p>...</p>", "catatan_ai": "ringkasan 1 kalimat perbaikan"}
PROMPT;

        $titleLine = $title !== '' ? "Judul berita: {$title}\n\n" : '';
        $userPrompt = "{$titleLine}Rapikan isi artikel berikut:\n\"\"\"\n{$rawContent}\n\"\"\"";

        $decoded = $this->ai->completeJson($config, $systemPrompt, $userPrompt, null, 45);
        $cleanHtml = $this->sanitizeHtml((string) ($decoded['content'] ?? ''));

        if (trim(strip_tags($cleanHtml)) === '') {
            throw new RuntimeException('AI tidak mengembalikan isi berita hasil perbaikan yang valid.');
        }

        return [
            'content' => $cleanHtml,
            'catatan_ai' => trim((string) ($decoded['catatan_ai'] ?? '')) ?: 'Bahasa dan struktur berita berhasil dirapikan.',
            'provider' => $config['provider'],
            'model' => $config['model'],
        ];
    }

    /**
     * Generate excerpt, SEO meta title, meta description, and matching tags from existing title & content.
     */
    public function generateSeo(array $params, ?SuratPengaturan $pengaturan = null): array
    {
        $pengaturan ??= SuratPengaturan::current();
        $config = $this->ai->resolveConfig($pengaturan);

        $title = trim((string) ($params['title'] ?? ''));
        $plainContent = trim(preg_replace('/\s+/', ' ', strip_tags((string) ($params['content'] ?? ''))) ?? '');

        if ($title === '' && $plainContent === '') {
            throw new RuntimeException('Isi Judul Berita atau Isi Lengkap Berita terlebih dahulu agar AI dapat membuat ringkasan SEO.');
        }

        $schoolName = trim((string) ($params['school_name'] ?? '')) ?: ($pengaturan->nama_sekolah ?: 'SLB Negeri Grobogan');
        /** @var Collection $tags */
        $tags = $params['tags'] instanceof Collection
            ? $params['tags']
            : collect($params['tags'] ?? []);
        $tagList = $tags->map(fn ($t) => "- ID {$t->id}: {$t->name}")->implode("\n") ?: '(Belum ada tag)';

        $contentSample = Str::limit($plainContent, 3500);

        $systemPrompt = <<<PROMPT
Kamu adalah spesialis SEO website sekolah Indonesia untuk {$schoolName}.
Daftar Tag Tersedia di Database (pilih maksimal 4 tag_ids HANYA dari daftar ini):
{$tagList}

Tugasmu membuat ringkasan berita & metadata SEO Google/WhatsApp dari artikel sekolah.
Aturan:
1. "excerpt": ringkasan menarik 1-2 kalimat (maksimal 180 karakter) untuk daftar berita.
2. "meta_title": judul SEO optimal untuk Google (maksimal 60 karakter).
3. "meta_description": deskripsi menarik & jelas (maksimal 155 karakter).
4. Balas HANYA JSON valid:
{"excerpt": "...", "meta_title": "...", "meta_description": "...", "tag_ids": [1], "catatan_ai": "..."}
PROMPT;

        $userPrompt = "Judul: {$title}\n\nIsi artikel:\n\"\"\"\n{$contentSample}\n\"\"\"";

        $decoded = $this->ai->completeJson($config, $systemPrompt, $userPrompt, null, 35);

        $excerpt = $this->limitText((string) ($decoded['excerpt'] ?? ''), 190) ?: Str::limit($plainContent ?: $title, 160);
        $metaTitle = $this->limitText((string) ($decoded['meta_title'] ?? ''), 70) ?: Str::limit($title ?: $excerpt, 60, '');
        $metaDescription = $this->limitText((string) ($decoded['meta_description'] ?? ''), 160) ?: Str::limit($excerpt, 155);

        $validTagIds = $tags->pluck('id')->map(fn ($id) => (int) $id)->flip()->all();
        $tagIds = [];
        if (is_array($decoded['tag_ids'] ?? null)) {
            foreach ($decoded['tag_ids'] as $rawTagId) {
                $id = (int) $rawTagId;
                if (isset($validTagIds[$id]) && !in_array($id, $tagIds, true)) {
                    $tagIds[] = $id;
                }
            }
        }

        return [
            'excerpt' => $excerpt,
            'meta_title' => $metaTitle,
            'meta_description' => $metaDescription,
            'tag_ids' => $tagIds,
            'catatan_ai' => trim((string) ($decoded['catatan_ai'] ?? '')) ?: 'Ringkasan dan metadata SEO berhasil dibuat.',
            'provider' => $config['provider'],
            'model' => $config['model'],
        ];
    }

    /**
     * Sanitize AI-generated HTML so only Trix-safe formatting tags and safe links remain.
     */
    public function sanitizeHtml(string $html): string
    {
        $clean = trim($html);
        if ($clean === '') {
            return '';
        }

        $clean = preg_replace('/<\s*(script|style|iframe|object|embed|form|svg)\b[^>]*>.*?<\s*\/\s*\1\s*>/is', '', $clean) ?? $clean;
        $clean = preg_replace('/<\s*h1\b([^>]*)>/i', '<h2$1>', $clean) ?? $clean;
        $clean = preg_replace('/<\s*\/\s*h1\s*>/i', '</h2>', $clean) ?? $clean;
        $clean = strip_tags($clean, '<p><br><h2><h3><h4><strong><b><em><i><u><ul><ol><li><blockquote><a>');

        if (trim($clean) === '') {
            return '';
        }

        $dom = new \DOMDocument('1.0', 'UTF-8');
        $prevError = libxml_use_internal_errors(true);
        $wrapped = '<?xml encoding="utf-8" ?><!DOCTYPE html><html><body><div id="ai-root">' . $clean . '</div></body></html>';
        $dom->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($prevError);

        $root = $dom->getElementById('ai-root');
        if (!$root) {
            return trim(strip_tags($clean, '<p><br><h2><h3><strong><b><em><i><u><ul><ol><li><blockquote>'));
        }

        $xpath = new \DOMXPath($dom);
        /** @var \DOMElement $el */
        foreach ($xpath->query('.//*', $root) as $el) {
            $tagName = strtolower($el->tagName);
            $attrs = [];
            foreach ($el->attributes as $attr) {
                $attrs[] = $attr->nodeName;
            }
            foreach ($attrs as $attrName) {
                if ($tagName === 'a' && strtolower($attrName) === 'href') {
                    $href = trim($el->getAttribute($attrName));
                    $safeHref = preg_match('/^(https?:\/\/|\/)/i', $href) === 1;
                    if (!$safeHref) {
                        $el->removeAttribute($attrName);
                    }
                    continue;
                }
                $el->removeAttribute($attrName);
            }
        }

        $out = '';
        foreach ($root->childNodes as $child) {
            $out .= $dom->saveHTML($child);
        }

        $out = trim($out);
        if ($out !== '' && !preg_match('/^<(p|h2|h3|h4|ul|ol|blockquote)\b/i', $out)) {
            $paras = array_values(array_filter(array_map('trim', preg_split('/\R{2,}/', $out) ?: [])));
            if ($paras) {
                $out = implode('', array_map(fn ($p) => "<p>{$p}</p>", $paras));
            } else {
                $out = "<p>{$out}</p>";
            }
        }

        return $out;
    }

    protected function cleanTitle(string $title): string
    {
        $clean = trim(strip_tags($title));
        $clean = preg_replace('/^#+\s*/', '', $clean) ?? $clean;

        return trim($clean, " \t\n\r\0\x0B\"'");
    }

    protected function limitText(string $text, int $maxChars): string
    {
        $clean = trim(preg_replace('/\s+/', ' ', strip_tags($text)) ?? '');
        if ($clean === '') {
            return '';
        }

        return mb_strlen($clean) > $maxChars
            ? rtrim(mb_substr($clean, 0, $maxChars - 3)) . '...'
            : $clean;
    }
}
