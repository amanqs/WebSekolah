<?php

namespace App\Services;

use App\Models\SuratPengaturan;
use Carbon\Carbon;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class SuratAiAssistant
{
    public const DEFAULT_GEMINI_MODEL = 'gemini-2.5-flash';
    public const DEFAULT_OPENAI_MODEL = 'gpt-4o-mini';
    public const DEFAULT_OPENAI_BASE_URL = 'https://api.openai.com/v1';

    /**
     * Resolve effective AI configuration from SuratPengaturan with optional request overrides.
     */
    public function resolveConfig(SuratPengaturan $pengaturan, array $overrides = []): array
    {
        $provider = strtolower(trim((string) ($overrides['ai_provider'] ?? $pengaturan->resolvedAiProvider())));
        if (!in_array($provider, ['gemini', 'openai_compatible'], true)) {
            $provider = 'gemini';
        }

        $model = trim((string) ($overrides['ai_model'] ?? ''));
        if ($model === '') {
            $model = $pengaturan->resolvedAiModel($provider);
        }

        $baseUrl = array_key_exists('ai_base_url', $overrides)
            ? trim((string) ($overrides['ai_base_url'] ?? ''))
            : trim((string) ($pengaturan->ai_base_url ?? ''));

        $overrideKey = trim((string) ($overrides['ai_api_key'] ?? ''));
        $apiKey = $overrideKey !== '' ? $overrideKey : $pengaturan->resolvedAiApiKey($provider);

        return [
            'provider' => $provider,
            'model' => $model,
            'base_url' => $baseUrl,
            'api_key' => $apiKey,
        ];
    }

    /**
     * Test connectivity to the configured AI provider with a lightweight JSON check.
     */
    public function testConnection(array $config): array
    {
        $decoded = $this->completeJson(
            $config,
            'Kamu adalah asisten uji koneksi. Balas HANYA JSON valid berbentuk {"ok": true, "pesan": "Koneksi AI aktif"}.',
            'Lakukan uji koneksi singkat sekarang dan balas dengan JSON.',
            null,
            18
        );

        return [
            'provider' => $config['provider'],
            'model' => $config['model'],
            'message' => trim((string) ($decoded['pesan'] ?? '')) ?: 'Koneksi berhasil! Layanan AI siap digunakan.',
        ];
    }

    /**
     * Send a prompt (+ optional image/PDF attachment) to the configured provider and return decoded JSON object.
     */
    public function completeJson(
        array $config,
        string $systemPrompt,
        string $userPrompt,
        ?array $attachment = null,
        int $timeoutSeconds = 45
    ): array {
        $this->ensureApiKeyConfigured($config);

        $raw = $this->dispatchJsonPrompt($config, $systemPrompt, $userPrompt, $attachment, $timeoutSeconds);

        return $this->extractJsonObject($raw);
    }

    /**
     * Generate structured draft fields for SPT/SPPD or Surat Pemberitahuan from text prompt and/or uploaded invitation file.
     */
    public function generateDraft(array $config, array $params): array
    {
        $this->ensureApiKeyConfigured($config);

        $target = ($params['target'] ?? 'spt_sppd') === 'pemberitahuan' ? 'pemberitahuan' : 'spt_sppd';
        $prompt = trim((string) ($params['prompt'] ?? ''));
        $attachment = $params['attachment'] ?? null;
        $today = trim((string) ($params['today'] ?? '')) ?: Carbon::today()->toDateString();
        $currentMode = trim((string) ($params['current_mode'] ?? 'both')) ?: 'both';
        /** @var SuratPengaturan $pengaturan */
        $pengaturan = $params['pengaturan'];
        /** @var Collection $pegawaiCollection */
        $pegawaiCollection = $params['pegawai'] instanceof Collection
            ? $params['pegawai']
            : collect($params['pegawai'] ?? []);

        if ($prompt === '' && $attachment === null) {
            throw new RuntimeException('Masukkan instruksi/teks undangan atau unggah foto/PDF surat undangan terlebih dahulu.');
        }

        [$systemPrompt, $userPrompt] = $target === 'pemberitahuan'
            ? $this->buildPemberitahuanPrompts($pengaturan, $today, $prompt, $attachment !== null)
            : $this->buildSptSppdPrompts($pengaturan, $pegawaiCollection, $today, $currentMode, $prompt, $attachment !== null);

        $raw = $this->dispatchJsonPrompt($config, $systemPrompt, $userPrompt, $attachment, 50);
        $decoded = $this->extractJsonObject($raw);

        $draft = $target === 'pemberitahuan'
            ? $this->normalizePemberitahuanDraft($decoded, $pengaturan)
            : $this->normalizeSptSppdDraft($decoded, $pegawaiCollection, $pengaturan);

        $warnings = $this->evaluateConsistencyWarnings($target, $draft);

        return [
            'target' => $target,
            'draft' => $draft,
            'warnings' => $warnings,
            'provider' => $config['provider'],
            'model' => $config['model'],
        ];
    }

    /**
     * Polish a specific letter field into formal Indonesian administrative wording (Tata Naskah Dinas / EYD V).
     */
    public function refineText(array $config, array $params): array
    {
        $this->ensureApiKeyConfigured($config);

        $field = trim((string) ($params['field'] ?? 'isi_surat'));
        $text = trim((string) ($params['text'] ?? ''));
        $style = trim((string) ($params['style'] ?? 'baku')) ?: 'baku';
        $context = is_array($params['context'] ?? null) ? $params['context'] : [];
        /** @var SuratPengaturan $pengaturan */
        $pengaturan = $params['pengaturan'];

        if ($text === '') {
            throw new RuntimeException('Teks pada kolom masih kosong. Isi poin atau draf singkat terlebih dahulu sebelum dirapikan.');
        }

        $fieldLabels = [
            'dasar' => 'Dasar Penugasan (SPT)',
            'maksud' => 'Maksud Perjalanan / Uraian Tugas (diawali kata kerja berhuruf kecil karena template SPT menambahkan awalan "Untuk ... pada :", kecuali singkatan/nama acara)',
            'isi_surat' => 'Isi Surat Pemberitahuan Resmi Sekolah (paragraf pembuka yang sopan, jelas, sesuai tata naskah dinas)',
            'penutup_pemberitahuan' => 'Paragraf Penutup Surat Pemberitahuan Resmi Sekolah',
        ];
        $fieldDesc = $fieldLabels[$field] ?? 'Isi Surat Dinas';

        $styleDesc = match ($style) {
            'ringkas' => 'padat, lugas, langsung ke inti, dan tetap baku sesuai EYD V',
            'tegas' => 'resmi, jelas, terstruktur, dan berwibawa sesuai tata naskah dinas pemerintahan',
            default => 'formal, santun, baku sesuai Tata Naskah Dinas Pemerintah Provinsi Jawa Tengah & EYD V',
        };

        $contextSummary = [];
        foreach (['hal' => 'Perihal', 'kepada' => 'Kepada', 'tempat_tujuan' => 'Tempat Tujuan'] as $k => $label) {
            $val = trim((string) ($context[$k] ?? ''));
            if ($val !== '') {
                $contextSummary[] = "{$label}: {$val}";
            }
        }
        $contextBlock = $contextSummary ? ("Konteks surat: " . implode(' | ', $contextSummary) . "\n") : '';

        $systemPrompt = <<<PROMPT
Kamu adalah ahli tata naskah dinas sekolah negeri di Indonesia (Instansi: {$pengaturan->nama_sekolah}, Kota: {$pengaturan->kota_penetapan}).
Tugasmu memperbaiki ejaan (EYD V), diksi resmi, dan struktur kalimat pada teks surat dinas.
Aturan ketat:
1. JANGAN mengubah nomor surat, tanggal, jam, tempat, nama orang, atau angka faktual yang ada pada teks asli.
2. Gaya bahasa harus {$styleDesc}.
3. Untuk kolom "{$field}": {$fieldDesc}.
4. Jangan tambahkan kop surat, nomor surat, atau tanda tangan ke dalam hasil teks.
5. Balas HANYA JSON valid dengan struktur persis:
{"refined_text": "...", "catatan_ai": "ringkasan 1 kalimat hal yang diperbaiki"}
PROMPT;

        $userPrompt = $contextBlock . "Perbaiki teks berikut untuk kolom {$fieldDesc}:\n\"\"\"\n{$text}\n\"\"\"";

        $raw = $this->dispatchJsonPrompt($config, $systemPrompt, $userPrompt, null, 35);
        $decoded = $this->extractJsonObject($raw);

        $refined = trim((string) ($decoded['refined_text'] ?? ''));
        if ($refined === '') {
            throw new RuntimeException('AI tidak mengembalikan teks perbaikan yang valid. Silakan coba lagi.');
        }

        return [
            'field' => $field,
            'refined_text' => $refined,
            'catatan_ai' => trim((string) ($decoded['catatan_ai'] ?? '')) ?: 'Bahasa dinas dan EYD berhasil dirapikan.',
            'provider' => $config['provider'],
            'model' => $config['model'],
        ];
    }

    protected function ensureApiKeyConfigured(array $config): void
    {
        if (trim((string) ($config['api_key'] ?? '')) === '') {
            throw new RuntimeException('API Key AI belum diatur. Silakan isi API Key AI pada tab Riwayat & Pengaturan -> Pengaturan Default terlebih dahulu.');
        }
    }

    protected function formatIndonesianReferenceDate(string $dateStr): string
    {
        try {
            $dt = Carbon::parse($dateStr);
        } catch (\Throwable) {
            $dt = Carbon::today();
        }

        $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $months = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        return "{$days[$dt->dayOfWeek]}, {$dt->day} {$months[$dt->month]} {$dt->year} ({$dt->format('Y-m-d')})";
    }

    /**
     * @return array{0: string, 1: string}
     */
    protected function buildSptSppdPrompts(
        SuratPengaturan $pengaturan,
        Collection $pegawaiCollection,
        string $today,
        string $currentMode,
        string $prompt,
        bool $hasAttachment
    ): array {
        $todayRef = $this->formatIndonesianReferenceDate($today);
        $pegawaiLines = $pegawaiCollection->map(function ($p) {
            $id = is_array($p) ? ($p['id'] ?? null) : ($p->id ?? null);
            $nama = is_array($p) ? ($p['nama'] ?? '') : ($p->nama ?? '');
            $jabatan = is_array($p) ? ($p['jabatan'] ?? '') : ($p->jabatan ?? '');
            return "- ID {$id}: {$nama} ({$jabatan})";
        })->implode("\n");

        if ($pegawaiLines === '') {
            $pegawaiLines = '(Belum ada daftar pegawai)';
        }

        $systemPrompt = <<<PROMPT
Kamu adalah asisten tata usaha (TU) resmi untuk {$pengaturan->nama_sekolah} ({$pengaturan->kota_penetapan}).
Tanggal referensi hari ini: {$todayRef}.
Alat angkut default sekolah: {$pengaturan->alat_angkut_default}.
Mode form saat ini: {$currentMode}.

Daftar Pegawai Resmi di Database Sekolah (PILIH pegawai_ids HANYA dari daftar ini jika cocok dengan konteks/undangan; jangan pernah mengarang ID):
{$pegawaiLines}

Tugasmu membuat draf terstruktur untuk Surat Perintah Tugas (SPT) / SPPD dari perintah singkat atau isi/lampiran surat undangan dinas.
Aturan pengisian:
1. "mode": pilih "both" (SPT + SPPD) bila perjalanan dinas keluar sekolah/luar daerah atau ada undangan resmi instansi luar; pilih "spt" bila penugasan dalam kota/tanpa SPPD atau diminta hanya SPT; pilih "sppd" hanya jika diminta khusus SPPD.
2. "dasar": tulis dasar penugasan secara baku (misal "Surat Undangan Kepala Dinas Pendidikan ... Nomor ... tanggal ... perihal ..." atau jika singkat, "Program Kerja Sekolah").
3. "maksud": tulis uraian tugas baku yang cocok setelah kata "Untuk ..." (diawali huruf kecil seperti "mengikuti kegiatan ...", kecuali diawali akronim).
4. "tanggal_mulai" & "tanggal_selesai": WAJIB format "YYYY-MM-DD" jika dapat ditentukan dari teks/lampiran atau kata relatif seperti "besok", "hari ini", atau isi null jika tidak disebutkan.
5. "pegawai_ids": array integer ID pegawai dari daftar di atas yang paling relevan (kosongkan [] jika tidak jelas siapa yang ditugaskan).
6. "sppd_mode": "per_pegawai" (default jika 1-2 orang atau terpisah) atau "utama_dan_pengikut".
7. Jika ada informasi penting yang belum lengkap, tulis singkat pada "catatan_ai" agar operator TU memeriksa sebelum mencetak.
8. Balas HANYA JSON valid dengan schema persis:
{
  "mode": "both|spt|sppd",
  "dasar": "string",
  "maksud": "string",
  "tempat_tujuan": "string",
  "tanggal_mulai": "YYYY-MM-DD atau null",
  "tanggal_selesai": "YYYY-MM-DD atau null",
  "alat_angkut": "string atau null",
  "keterangan_lain": "string",
  "pegawai_ids": [1],
  "sppd_mode": "per_pegawai|utama_dan_pengikut",
  "catatan_ai": "string singkat"
}
PROMPT;

        $userParts = [];
        if ($hasAttachment) {
            $userParts[] = 'Baca dan ekstrak detail dari lampiran surat undangan/dokumen yang dilampirkan.';
        }
        if ($prompt !== '') {
            $userParts[] = "Instruksi / Teks sumber dari operator TU:\n\"\"\"\n{$prompt}\n\"\"\"";
        }
        $userParts[] = 'Kembalikan hasil HANYA dalam format JSON valid.';

        return [$systemPrompt, implode("\n\n", $userParts)];
    }

    /**
     * @return array{0: string, 1: string}
     */
    protected function buildPemberitahuanPrompts(
        SuratPengaturan $pengaturan,
        string $today,
        string $prompt,
        bool $hasAttachment
    ): array {
        $todayRef = $this->formatIndonesianReferenceDate($today);
        $defaultPenutup = $pengaturan->penutup_pemberitahuan ?: 'Demikian pemberitahuan ini kami sampaikan. Atas perhatian dan kerja sama Bapak/Ibu kami ucapkan terima kasih.';

        $systemPrompt = <<<PROMPT
Kamu adalah asisten tata usaha (TU) resmi untuk {$pengaturan->nama_sekolah} ({$pengaturan->kota_penetapan}).
Tanggal referensi hari ini: {$todayRef}.
Penutup default sekolah: {$defaultPenutup}

Tugasmu membuat draf Surat Pemberitahuan resmi sekolah yang sopan, rapi, dan sesuai EYD V dari perintah singkat atau isi/lampiran edaran dinas.
Aturan pengisian:
1. "sifat": salah satu dari "Penting", "Biasa", "Segera", "Rahasia" (default "Penting").
2. "lampiran": "-" jika tidak ada lampiran, atau misal "1 (satu) berkas".
3. "hal": perihal surat ringkas, jelas, format Title Case (contoh: "Pemberitahuan Pembagian Rapor Semester Ganjil").
4. "kepada": penerima surat tanpa kata "Yth." (karena template otomatis memberi "Yth."). Pisahkan baris jika > 1 baris, contoh: "Bapak/Ibu Orang Tua/Wali Peserta Didik\n{$pengaturan->nama_sekolah}".
5. "di_tempat": "Tempat" atau nama kota tujuan.
6. "salam_pembuka": biasanya "Dengan hormat,".
7. "isi_surat": paragraf pembuka & penjelasan lengkap yang sopan dan baku. Jika dilanjutkan dengan rincian Hari/Tanggal/Waktu/Tempat di kotak rincian, akhiri kalimat pengantar dengan tanda ":" (titik dua) seperti "... akan dilaksanakan pada:". Pisahkan antarparagraf dengan "\n".
8. Kolom rincian jadwal opsional ("hari_tanggal_pemberitahuan", "waktu_pelaksanaan", "tempat_tujuan", "rincian_keterangan"): isi jika pemberitahuan memuat jadwal/kegiatan; kosongkan "" semua jika surat hanya berupa edaran paragraf (misal pemberitahuan libur saja tanpa jam pertemuan).
9. Untuk "hari_tanggal_pemberitahuan", format contoh: "Sabtu, 26 Desember 2026" dan pastikan nama hari sesuai kalender.
10. "tembusan": pihak tembusan (1 per baris, tanpa nomor urut 1. 2. karena template menomori otomatis) atau "" jika tidak perlu.
11. Balas HANYA JSON valid dengan schema persis:
{
  "sifat": "Penting|Biasa|Segera|Rahasia",
  "lampiran": "-",
  "hal": "string",
  "kepada": "string",
  "di_tempat": "Tempat",
  "salam_pembuka": "Dengan hormat,",
  "isi_surat": "string",
  "hari_tanggal_pemberitahuan": "string",
  "waktu_pelaksanaan": "string",
  "tempat_tujuan": "string",
  "rincian_keterangan": "string",
  "penutup_pemberitahuan": "string opsional",
  "tembusan": "string",
  "catatan_ai": "string singkat"
}
PROMPT;

        $userParts = [];
        if ($hasAttachment) {
            $userParts[] = 'Baca dan ekstrak informasi dari lampiran surat edaran/undangan yang diunggah untuk disusun menjadi Surat Pemberitahuan sekolah.';
        }
        if ($prompt !== '') {
            $userParts[] = "Instruksi / Informasi dari operator TU:\n\"\"\"\n{$prompt}\n\"\"\"";
        }
        $userParts[] = 'Kembalikan hasil HANYA dalam format JSON valid.';

        return [$systemPrompt, implode("\n\n", $userParts)];
    }

    protected function normalizeSptSppdDraft(array $decoded, Collection $pegawaiCollection, SuratPengaturan $pengaturan): array
    {
        $validMode = in_array($decoded['mode'] ?? '', ['both', 'spt', 'sppd'], true)
            ? $decoded['mode']
            : 'both';
        $validSppdMode = in_array($decoded['sppd_mode'] ?? '', ['per_pegawai', 'utama_dan_pengikut'], true)
            ? $decoded['sppd_mode']
            : 'per_pegawai';

        $validIds = $pegawaiCollection->map(fn ($p) => (int) (is_array($p) ? ($p['id'] ?? 0) : ($p->id ?? 0)))
            ->filter(fn ($id) => $id > 0)
            ->flip()
            ->all();

        $pegawaiIds = [];
        if (is_array($decoded['pegawai_ids'] ?? null)) {
            foreach ($decoded['pegawai_ids'] as $rawId) {
                $id = (int) $rawId;
                if (isset($validIds[$id]) && !in_array($id, $pegawaiIds, true)) {
                    $pegawaiIds[] = $id;
                }
            }
        }

        $tglMulai = $this->sanitizeDate($decoded['tanggal_mulai'] ?? null);
        $tglSelesai = $this->sanitizeDate($decoded['tanggal_selesai'] ?? null);
        if ($tglMulai !== null && $tglSelesai === null) {
            $tglSelesai = $tglMulai;
        }
        if ($tglMulai !== null && $tglSelesai !== null && $tglSelesai < $tglMulai) {
            $tglSelesai = $tglMulai;
        }

        return [
            'mode' => $validMode,
            'dasar' => trim((string) ($decoded['dasar'] ?? '')),
            'maksud' => trim((string) ($decoded['maksud'] ?? '')),
            'tempat_tujuan' => trim((string) ($decoded['tempat_tujuan'] ?? '')),
            'tanggal_mulai' => $tglMulai,
            'tanggal_selesai' => $tglSelesai,
            'alat_angkut' => trim((string) ($decoded['alat_angkut'] ?? '')) ?: ($pengaturan->alat_angkut_default ?: 'Travel'),
            'keterangan_lain' => trim((string) ($decoded['keterangan_lain'] ?? '')),
            'pegawai_ids' => $pegawaiIds,
            'sppd_mode' => $validSppdMode,
            'catatan_ai' => trim((string) ($decoded['catatan_ai'] ?? '')) ?: 'Draf SPT/SPPD berhasil disusun oleh AI. Periksa kembali sebelum mencetak.',
        ];
    }

    protected function normalizePemberitahuanDraft(array $decoded, SuratPengaturan $pengaturan): array
    {
        $validSifat = in_array($decoded['sifat'] ?? '', ['Penting', 'Biasa', 'Segera', 'Rahasia'], true)
            ? $decoded['sifat']
            : 'Penting';

        $penutup = trim((string) ($decoded['penutup_pemberitahuan'] ?? ''));

        return [
            'sifat' => $validSifat,
            'lampiran' => trim((string) ($decoded['lampiran'] ?? '-')) ?: '-',
            'hal' => trim((string) ($decoded['hal'] ?? '')),
            'kepada' => trim((string) ($decoded['kepada'] ?? "Bapak/Ibu Orang Tua/Wali Peserta Didik\n{$pengaturan->nama_sekolah}")),
            'di_tempat' => trim((string) ($decoded['di_tempat'] ?? 'Tempat')) ?: 'Tempat',
            'salam_pembuka' => trim((string) ($decoded['salam_pembuka'] ?? 'Dengan hormat,')) ?: 'Dengan hormat,',
            'isi_surat' => trim((string) ($decoded['isi_surat'] ?? '')),
            'hari_tanggal_pemberitahuan' => trim((string) ($decoded['hari_tanggal_pemberitahuan'] ?? '')),
            'waktu_pelaksanaan' => trim((string) ($decoded['waktu_pelaksanaan'] ?? '')),
            'tempat_tujuan' => trim((string) ($decoded['tempat_tujuan'] ?? '')),
            'rincian_keterangan' => trim((string) ($decoded['rincian_keterangan'] ?? '')),
            'penutup_pemberitahuan' => $penutup,
            'tembusan' => trim((string) ($decoded['tembusan'] ?? '')),
            'catatan_ai' => trim((string) ($decoded['catatan_ai'] ?? '')) ?: 'Draf Surat Pemberitahuan berhasil disusun oleh AI. Periksa kembali di pratinjau.',
        ];
    }

    protected function evaluateConsistencyWarnings(string $target, array $draft): array
    {
        $warnings = [];

        foreach ($draft as $k => $v) {
            if (is_string($v) && preg_match('/\[[^\]\r\n]{2,40}\]/', $v)) {
                $warnings[] = "Masih terdapat placeholder [...] pada kolom {$k}; lengkapi sebelum mencetak.";
                break;
            }
        }

        if ($target === 'spt_sppd') {
            if (empty($draft['pegawai_ids'])) {
                $warnings[] = 'Pegawai belum dipilih otomatis oleh AI — silakan pilih pegawai yang ditugaskan secara manual.';
            }
            if (($draft['mode'] ?? '') === 'spt' && $this->looksLikeOutOfTown($draft['tempat_tujuan'] ?? '')) {
                $warnings[] = 'Tujuan tampak di luar daerah; pertimbangkan memakai mode SPT + SPPD bila diperlukan.';
            }
        } else {
            $hasAnySchedule = ($draft['hari_tanggal_pemberitahuan'] ?? '') !== ''
                || ($draft['waktu_pelaksanaan'] ?? '') !== ''
                || ($draft['tempat_tujuan'] ?? '') !== ''
                || ($draft['rincian_keterangan'] ?? '') !== '';

            if ($hasAnySchedule && (($draft['hari_tanggal_pemberitahuan'] ?? '') === '' || ($draft['waktu_pelaksanaan'] ?? '') === '')) {
                $warnings[] = 'Sebagian rincian jadwal terisi; periksa kembali kelengkapan Hari/Tanggal dan Waktu.';
            }
        }

        return $warnings;
    }

    protected function looksLikeOutOfTown(string $tujuan): bool
    {
        $lower = strtolower($tujuan);
        foreach (['semarang', 'solo', 'surakarta', 'yogyakarta', 'jogja', 'jakarta', 'surabaya', 'bandung', 'ungaran', 'salatiga', 'magelang', 'kudus', 'pati', 'jepara', 'provinsi'] as $city) {
            if (str_contains($lower, $city)) {
                return true;
            }
        }

        return false;
    }

    protected function sanitizeDate(mixed $val): ?string
    {
        $str = trim((string) ($val ?? ''));
        if ($str === '' || strtolower($str) === 'null') {
            return null;
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $str)) {
            return null;
        }
        try {
            return Carbon::createFromFormat('Y-m-d', $str)->format('Y-m-d');
        } catch (\Throwable) {
            return null;
        }
    }

    protected function dispatchJsonPrompt(
        array $config,
        string $systemPrompt,
        string $userPrompt,
        ?array $attachment,
        int $timeoutSeconds = 45
    ): string {
        if ($config['provider'] === 'openai_compatible') {
            return $this->callOpenAiCompatible($config, $systemPrompt, $userPrompt, $attachment, $timeoutSeconds);
        }

        return $this->callGemini($config, $systemPrompt, $userPrompt, $attachment, $timeoutSeconds);
    }

    protected function callGemini(
        array $config,
        string $systemPrompt,
        string $userPrompt,
        ?array $attachment,
        int $timeoutSeconds
    ): string {
        $model = trim((string) ($config['model'] ?? '')) ?: self::DEFAULT_GEMINI_MODEL;
        $baseUrl = rtrim(trim((string) ($config['base_url'] ?? '')), '/');
        $endpoint = $baseUrl !== ''
            ? (str_contains($baseUrl, ':generateContent') ? $baseUrl : "{$baseUrl}/models/{$model}:generateContent")
            : "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";

        $this->assertSafeExternalUrl($endpoint);

        $parts = [['text' => $userPrompt]];
        if ($attachment !== null) {
            $parts[] = [
                'inline_data' => [
                    'mime_type' => $attachment['mime_type'],
                    'data' => $attachment['base64'],
                ],
            ];
        }

        $body = [
            'systemInstruction' => [
                'parts' => [['text' => $systemPrompt]],
            ],
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => $parts,
                ],
            ],
            'generationConfig' => [
                'temperature' => 0.2,
                'responseMimeType' => 'application/json',
            ],
        ];

        try {
            $response = Http::timeout($timeoutSeconds)
                ->connectTimeout(12)
                ->withHeaders([
                    'x-goog-api-key' => $config['api_key'],
                    'Content-Type' => 'application/json',
                ])
                ->post($endpoint, $body);
        } catch (ConnectionException) {
            throw new RuntimeException('Gagal terhubung ke layanan Google Gemini (koneksi timeout/terputus). Periksa koneksi internet server.');
        }

        $this->throwIfHttpFailed($response, 'Google Gemini');

        $candidates = $response->json('candidates');
        $candidateParts = is_array($candidates) ? ($candidates[0]['content']['parts'] ?? []) : [];

        $textChunks = [];
        foreach ($candidateParts as $part) {
            if (!empty($part['thought'])) {
                continue;
            }
            if (isset($part['text']) && is_string($part['text'])) {
                $textChunks[] = $part['text'];
            }
        }

        $combined = trim(implode("\n", $textChunks));
        if ($combined === '') {
            $blockReason = $response->json('candidates.0.finishReason') ?: $response->json('promptFeedback.blockReason');
            $suffix = $blockReason ? " ({$blockReason})" : '';
            throw new RuntimeException("Layanan Gemini tidak menghasilkan teks respons{$suffix}.");
        }

        return $combined;
    }

    protected function callOpenAiCompatible(
        array $config,
        string $systemPrompt,
        string $userPrompt,
        ?array $attachment,
        int $timeoutSeconds
    ): string {
        $model = trim((string) ($config['model'] ?? '')) ?: self::DEFAULT_OPENAI_MODEL;
        $baseUrl = rtrim(trim((string) ($config['base_url'] ?? '')) ?: self::DEFAULT_OPENAI_BASE_URL, '/');
        $endpoint = str_ends_with($baseUrl, '/chat/completions') ? $baseUrl : "{$baseUrl}/chat/completions";

        $this->assertSafeExternalUrl($endpoint);

        $userContent = $userPrompt;
        if ($attachment !== null) {
            if ($attachment['mime_type'] === 'application/pdf') {
                throw new RuntimeException('Upload file PDF langsung hanya didukung oleh provider Google Gemini. Untuk OpenAI-Compatible, silakan unggah foto/screenshot undangan (JPG/PNG) atau salin teks surat ke kolom instruksi.');
            }
            $userContent = [
                ['type' => 'text', 'text' => $userPrompt],
                [
                    'type' => 'image_url',
                    'image_url' => [
                        'url' => "data:{$attachment['mime_type']};base64,{$attachment['base64']}",
                    ],
                ],
            ];
        }

        $body = [
            'model' => $model,
            'temperature' => 0.2,
            'messages' => [
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => $userContent],
            ],
        ];

        try {
            $response = Http::timeout($timeoutSeconds)
                ->connectTimeout(12)
                ->withToken($config['api_key'])
                ->acceptJson()
                ->post($endpoint, $body);
        } catch (ConnectionException) {
            throw new RuntimeException('Gagal terhubung ke layanan AI OpenAI-Compatible (koneksi timeout/terputus).');
        }

        $this->throwIfHttpFailed($response, 'AI');

        $content = $response->json('choices.0.message.content');
        if (is_array($content)) {
            $texts = [];
            foreach ($content as $item) {
                if (isset($item['text']) && is_string($item['text'])) {
                    $texts[] = $item['text'];
                }
            }
            $content = implode("\n", $texts);
        }

        $trimmed = trim((string) $content);
        if ($trimmed === '') {
            throw new RuntimeException('Layanan AI tidak mengembalikan teks jawaban.');
        }

        return $trimmed;
    }

    protected function assertSafeExternalUrl(string $url): void
    {
        $parts = parse_url($url);
        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host = strtolower((string) ($parts['host'] ?? ''));

        if (!in_array($scheme, ['https', 'http'], true) || $host === '') {
            throw new RuntimeException('URL Base AI tidak valid. Gunakan format https://...');
        }

        if ($host === '169.254.169.254' || $host === 'metadata.google.internal') {
            throw new RuntimeException('URL tujuan AI tidak diizinkan.');
        }
    }

    protected function throwIfHttpFailed(Response $response, string $providerLabel): void
    {
        if ($response->successful()) {
            return;
        }

        $status = $response->status();
        $upstreamMsg = trim((string) ($response->json('error.message') ?? $response->json('message') ?? ''));
        $detail = $upstreamMsg !== '' ? " Detail: {$upstreamMsg}" : '';

        $friendly = match (true) {
            $status === 400 => "Permintaan ke {$providerLabel} ditolak (400).{$detail}",
            $status === 401 || $status === 403 => "API Key {$providerLabel} tidak valid atau tidak memiliki izin ({$status}). Periksa kembali di Pengaturan AI.{$detail}",
            $status === 404 => "Model atau endpoint {$providerLabel} tidak ditemukan (404). Periksa nama model pada Pengaturan AI.{$detail}",
            $status === 429 => "Batas kuota / rate limit {$providerLabel} tercapai sementara (429). Coba lagi beberapa saat lagi.{$detail}",
            default => "Layanan {$providerLabel} merespons error HTTP {$status}.{$detail}",
        };

        throw new RuntimeException($friendly);
    }

    protected function extractJsonObject(string $raw): array
    {
        $clean = trim($raw);
        if (preg_match('/^```(?:json)?\s*(.*?)\s*```$/is', $clean, $m)) {
            $clean = trim($m[1]);
        }

        $decoded = json_decode($clean, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        $firstBrace = strpos($clean, '{');
        $lastBrace = strrpos($clean, '}');
        if ($firstBrace !== false && $lastBrace !== false && $lastBrace > $firstBrace) {
            $slice = substr($clean, $firstBrace, $lastBrace - $firstBrace + 1);
            $decodedSlice = json_decode($slice, true);
            if (is_array($decodedSlice)) {
                return $decodedSlice;
            }
        }

        throw new RuntimeException('Format jawaban AI tidak berupa JSON valid. Silakan coba klik ulang.');
    }
}
