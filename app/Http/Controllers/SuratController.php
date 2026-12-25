<?php

namespace App\Http\Controllers;

use App\Models\SuratNomor;
use App\Models\SuratPegawai;
use App\Models\SuratPengaturan;
use App\Models\SuratPreset;
use App\Models\SuratRiwayat;
use App\Models\Teacher;
use App\Services\SuratAiAssistant;
use App\Services\SuratDocxGenerator;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use ZipArchive;

class SuratController extends Controller
{
    public function __construct(
        protected SuratDocxGenerator $generator,
        protected SuratAiAssistant $aiAssistant,
    ) {
    }

    protected function templateSptPath(): string
    {
        return resource_path('templates/surat/SPT_Template.docx');
    }

    protected function templateSppdPath(): string
    {
        return resource_path('templates/surat/SPPD_Template.docx');
    }

    protected function templatePemberitahuanPath(): string
    {
        return resource_path('templates/surat/PEMBERITAHUAN_Template.docx');
    }

    protected function outputDir(): string
    {
        $dir = storage_path('app/surat/output');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        return $dir;
    }

    protected function slugify(?string $text, int $maxLen = 36): string
    {
        $clean = preg_replace('/[^a-zA-Z0-9]+/', '_', trim((string) $text));
        $clean = trim((string) $clean, '_');
        $clean = substr($clean, 0, $maxLen);

        return $clean !== '' ? $clean : 'Dokumen';
    }

    protected function extractYear(?string $dateStr): int
    {
        try {
            return $dateStr ? Carbon::parse($dateStr)->year : Carbon::today()->year;
        } catch (\Throwable) {
            return Carbon::today()->year;
        }
    }

    protected function extractSeqFromNomor(?string $nomor): ?int
    {
        $nomor = trim((string) $nomor);
        if ($nomor === '') {
            return null;
        }
        $parts = explode('/', $nomor);
        if (count($parts) >= 2 && ctype_digit(trim($parts[1]))) {
            return (int) trim($parts[1]);
        }
        if (ctype_digit($nomor)) {
            return (int) $nomor;
        }

        return null;
    }

    protected function kodeForJenis(string $jenis, SuratPengaturan $pengaturan): string
    {
        return match ($jenis) {
            'SPPD' => $pengaturan->kode_sppd ?: '094',
            'PEMBERITAHUAN' => $pengaturan->kode_pemberitahuan ?: '400.3.5',
            default => $pengaturan->kode_spt ?: '090',
        };
    }

    protected function nomorUrutForJenis(string $jenis, SuratPengaturan $pengaturan): int
    {
        return match ($jenis) {
            'SPPD' => max(1, (int) $pengaturan->nomor_urut_sppd),
            'PEMBERITAHUAN' => max(1, (int) ($pengaturan->nomor_urut_pemberitahuan ?? 1)),
            default => max(1, (int) $pengaturan->nomor_urut_spt),
        };
    }

    protected function formatNomorLengkap(string $jenis, SuratPengaturan $pengaturan, int $seq, ?string $dateStr = null): string
    {
        $dStr = $dateStr ?: Carbon::today()->toDateString();
        $tahun = $this->extractYear($dStr);
        $rom = $this->generator->bulanRomawi($dStr);
        $kode = $this->kodeForJenis($jenis, $pengaturan);

        return "{$kode}/{$seq}/{$rom}/{$tahun}";
    }

    /**
     * Cari urutan nomor berikutnya yang tersedia:
     * 1) Prioritaskan nomor berstatus dibatalkan/tersedia (is_used = false) agar tidak ada celah bolong.
     * 2) Jika tidak ada, lanjutkan dari nomor_urut pengaturan sambil melewati nomor yang sudah is_used = true.
     *
     * @param array<int, int> $excludeSeqs
     * @return array<int, int>
     */
    protected function findNextSequences(
        string $jenis,
        SuratPengaturan $pengaturan,
        int $count = 1,
        ?int $tahun = null,
        array $excludeSeqs = []
    ): array {
        $tahun = $tahun ?? Carbon::today()->year;

        $usedSeqs = SuratNomor::query()
            ->where('jenis', $jenis)
            ->where('tahun', $tahun)
            ->where('is_used', true)
            ->pluck('nomor_urut')
            ->mapWithKeys(fn ($seq) => [(int) $seq => true])
            ->all();

        $cancelledSeqs = SuratNomor::query()
            ->where('jenis', $jenis)
            ->where('tahun', $tahun)
            ->where('is_used', false)
            ->orderBy('nomor_urut')
            ->pluck('nomor_urut')
            ->map(fn ($v) => (int) $v)
            ->unique()
            ->values()
            ->all();

        $result = [];

        foreach ($cancelledSeqs as $seq) {
            if (count($result) >= $count) {
                break;
            }
            if (!isset($usedSeqs[$seq]) && !in_array($seq, $excludeSeqs, true) && !in_array($seq, $result, true)) {
                $result[] = $seq;
            }
        }

        $baseSeq = $this->nomorUrutForJenis($jenis, $pengaturan);
        $candidate = $baseSeq;

        while (count($result) < $count) {
            if (!isset($usedSeqs[$candidate]) && !in_array($candidate, $excludeSeqs, true) && !in_array($candidate, $result, true)) {
                $result[] = $candidate;
            }
            $candidate++;
        }

        return $result;
    }

    protected function syncPengaturanFreshCounters(SuratPengaturan $pengaturan, ?int $tahun = null): void
    {
        $tahun = $tahun ?? Carbon::today()->year;

        foreach (['SPT' => 'nomor_urut_spt', 'SPPD' => 'nomor_urut_sppd', 'PEMBERITAHUAN' => 'nomor_urut_pemberitahuan'] as $jenis => $column) {
            $maxUsed = (int) SuratNomor::query()
                ->where('jenis', $jenis)
                ->where('tahun', $tahun)
                ->where('is_used', true)
                ->max('nomor_urut');

            $current = max(1, (int) $pengaturan->{$column});
            $candidate = max($current, $maxUsed > 0 ? $maxUsed + 1 : 1);

            $usedSeqs = SuratNomor::query()
                ->where('jenis', $jenis)
                ->where('tahun', $tahun)
                ->where('is_used', true)
                ->pluck('nomor_urut')
                ->mapWithKeys(fn ($seq) => [(int) $seq => true])
                ->all();

            while (isset($usedSeqs[$candidate])) {
                $candidate++;
            }

            $pengaturan->{$column} = $candidate;
        }

        $pengaturan->save();
    }

    /**
     * @return array{nomor_spt: string, nomor_sppd: string, nomor_pemberitahuan: string, seq_spt: int, seq_sppd: int, seq_pemberitahuan: int}
     */
    protected function suggestNumbers(SuratPengaturan $pengaturan, ?string $dateStr = null): array
    {
        $dStr = $dateStr ?: Carbon::today()->toDateString();
        $tahun = $this->extractYear($dStr);

        $seqSpt = $this->findNextSequences('SPT', $pengaturan, 1, $tahun)[0];
        $seqSppd = $this->findNextSequences('SPPD', $pengaturan, 1, $tahun)[0];
        $seqPmb = $this->findNextSequences('PEMBERITAHUAN', $pengaturan, 1, $tahun)[0];

        return [
            'nomor_spt' => $this->formatNomorLengkap('SPT', $pengaturan, $seqSpt, $dStr),
            'nomor_sppd' => $this->formatNomorLengkap('SPPD', $pengaturan, $seqSppd, $dStr),
            'nomor_pemberitahuan' => $this->formatNomorLengkap('PEMBERITAHUAN', $pengaturan, $seqPmb, $dStr),
            'seq_spt' => $seqSpt,
            'seq_sppd' => $seqSppd,
            'seq_pemberitahuan' => $seqPmb,
        ];
    }

    protected function serializeNomorList(): array
    {
        return SuratNomor::query()
            ->with('user:id,name')
            ->orderByDesc('tahun')
            ->orderByDesc('nomor_urut')
            ->orderByDesc('id')
            ->take(250)
            ->get()
            ->map(fn (SuratNomor $n) => [
                'id' => $n->id,
                'jenis' => $n->jenis,
                'kode_klasifikasi' => $n->kode_klasifikasi,
                'nomor_urut' => $n->nomor_urut,
                'tahun' => $n->tahun,
                'nomor_lengkap' => $n->nomor_lengkap,
                'tanggal_surat' => $n->tanggal_surat?->format('Y-m-d') ?? '',
                'is_used' => (bool) $n->is_used,
                'keterangan' => $n->keterangan ?? '',
                'sumber' => $n->sumber ?? 'otomatis',
                'surat_riwayat_id' => $n->surat_riwayat_id,
                'user_name' => $n->user?->name ?? ($n->sumber === 'otomatis' ? 'Generator Web' : 'Tata Usaha'),
                'used_at' => $n->used_at?->format('Y-m-d H:i') ?? ($n->created_at?->format('Y-m-d H:i') ?? ''),
            ])
            ->all();
    }

    protected function getLastUsedMap(): array
    {
        $map = [];
        foreach (['SPT', 'SPPD', 'PEMBERITAHUAN'] as $jenis) {
            $row = SuratNomor::query()
                ->where('jenis', $jenis)
                ->where('is_used', true)
                ->orderByDesc('tahun')
                ->orderByDesc('nomor_urut')
                ->orderByDesc('id')
                ->first();

            $map[$jenis] = $row ? [
                'id' => $row->id,
                'nomor_urut' => $row->nomor_urut,
                'nomor_lengkap' => $row->nomor_lengkap,
                'tanggal_surat' => $row->tanggal_surat?->format('Y-m-d') ?? '',
                'keterangan' => $row->keterangan ?? '',
            ] : null;
        }

        return $map;
    }

    protected function getReusableNumbersMap(): array
    {
        $map = [];
        foreach (['SPT', 'SPPD', 'PEMBERITAHUAN'] as $jenis) {
            $map[$jenis] = SuratNomor::query()
                ->where('jenis', $jenis)
                ->where('is_used', false)
                ->orderBy('tahun')
                ->orderBy('nomor_urut')
                ->get(['id', 'nomor_urut', 'nomor_lengkap', 'keterangan', 'tanggal_surat'])
                ->map(fn (SuratNomor $n) => [
                    'id' => $n->id,
                    'nomor_urut' => $n->nomor_urut,
                    'nomor_lengkap' => $n->nomor_lengkap,
                    'keterangan' => $n->keterangan ?? '',
                    'tanggal_surat' => $n->tanggal_surat?->format('Y-m-d') ?? '',
                ])
                ->all();
        }

        return $map;
    }

    protected function buildNomorState(SuratPengaturan $pengaturan, ?string $dateStr = null): array
    {
        return [
            'pengaturan' => $pengaturan->toSafeArray(),
            'suggested_numbers' => $this->suggestNumbers($pengaturan, $dateStr),
            'nomor_list' => $this->serializeNomorList(),
            'last_used' => $this->getLastUsedMap(),
            'reusable_numbers' => $this->getReusableNumbersMap(),
        ];
    }

    protected function serializeRiwayat(): array
    {
        return SuratRiwayat::query()
            ->latest('id')
            ->take(150)
            ->get()
            ->map(fn (SuratRiwayat $row) => [
                'id' => $row->id,
                'created_at' => $row->created_at?->format('Y-m-d H:i:s') ?? '',
                'mode' => $row->mode,
                'nomor_spt' => $row->nomor_spt ?? '',
                'nomor_sppd' => $row->nomor_sppd ?? '',
                'nomor_pemberitahuan' => $row->nomor_pemberitahuan ?? '',
                'hal' => $row->hal ?? '',
                'maksud' => $row->maksud ?? '',
                'tempat_tujuan' => $row->tempat_tujuan ?? '',
                'tanggal_mulai' => $row->tanggal_mulai?->format('Y-m-d') ?? '',
                'tanggal_selesai' => $row->tanggal_selesai?->format('Y-m-d') ?? '',
                'pegawai_ringkas' => $row->pegawai_ringkas ?? '',
                'files' => $row->files ?? [],
                'payload' => $row->payload ?? [],
            ])
            ->all();
    }

    public function index(): View
    {
        $pengaturan = SuratPengaturan::current();
        $pegawaiCount = SuratPegawai::count();
        $riwayatCount = SuratRiwayat::count();
        $lastUsed = $this->getLastUsedMap();

        return view('pages.surat.index', compact('pengaturan', 'pegawaiCount', 'riwayatCount', 'lastUsed'));
    }

    public function init(): JsonResponse
    {
        $pengaturan = SuratPengaturan::current();
        $today = Carbon::today()->toDateString();

        return response()->json(array_merge([
            'pegawai' => SuratPegawai::query()->orderBy('id')->get(),
            'riwayat' => $this->serializeRiwayat(),
            'presets' => SuratPreset::query()->orderBy('id')->get(),
            'today' => $today,
        ], $this->buildNomorState($pengaturan, $today)));
    }

    public function suggestNumbersEndpoint(Request $request): JsonResponse
    {
        $pengaturan = SuratPengaturan::current();

        return response()->json(
            $this->suggestNumbers($pengaturan, $request->query('tanggal'))
        );
    }

    // ---------------- Manajemen Nomor Surat (TU & Terintegrasi) ----------------

    public function storeNomor(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'jenis' => ['required', 'in:SPT,SPPD,PEMBERITAHUAN'],
            'nomor_urut' => ['nullable', 'integer', 'min:1'],
            'nomor_lengkap' => ['nullable', 'string', 'max:120'],
            'tanggal_surat' => ['nullable', 'date'],
            'keterangan' => ['required', 'string', 'max:1000'],
            'is_used' => ['boolean'],
        ], [
            'keterangan.required' => 'Keterangan penggunaan nomor surat wajib diisi.',
        ]);

        $pengaturan = SuratPengaturan::current();
        $jenis = $validated['jenis'];
        $tglSurat = $validated['tanggal_surat'] ?? Carbon::today()->toDateString();
        $tahun = $this->extractYear($tglSurat);
        $isUsed = array_key_exists('is_used', $validated) ? (bool) $validated['is_used'] : true;

        $seq = !empty($validated['nomor_urut'])
            ? (int) $validated['nomor_urut']
            : $this->findNextSequences($jenis, $pengaturan, 1, $tahun)[0];

        $kode = $this->kodeForJenis($jenis, $pengaturan);
        $nomorLengkap = trim((string) ($validated['nomor_lengkap'] ?? ''))
            ?: $this->formatNomorLengkap($jenis, $pengaturan, $seq, $tglSurat);

        $existing = SuratNomor::query()
            ->where('jenis', $jenis)
            ->where('tahun', $tahun)
            ->where('nomor_urut', $seq)
            ->first();

        if ($existing && $existing->is_used && $isUsed) {
            return response()->json([
                'detail' => "Nomor {$jenis} urut {$seq} ({$existing->nomor_lengkap}) sudah tercatat digunakan!",
            ], 422);
        }

        if ($existing) {
            $existing->update([
                'kode_klasifikasi' => $kode,
                'nomor_lengkap' => $nomorLengkap,
                'tanggal_surat' => $tglSurat,
                'is_used' => $isUsed,
                'keterangan' => trim($validated['keterangan']),
                'sumber' => 'manual',
                'user_id' => auth()->id(),
                'used_at' => $isUsed ? now() : null,
            ]);
        } else {
            SuratNomor::create([
                'jenis' => $jenis,
                'kode_klasifikasi' => $kode,
                'nomor_urut' => $seq,
                'tahun' => $tahun,
                'nomor_lengkap' => $nomorLengkap,
                'tanggal_surat' => $tglSurat,
                'is_used' => $isUsed,
                'keterangan' => trim($validated['keterangan']),
                'sumber' => 'manual',
                'user_id' => auth()->id(),
                'used_at' => $isUsed ? now() : null,
            ]);
        }

        $this->syncPengaturanFreshCounters($pengaturan, $tahun);

        return response()->json(array_merge(
            ['status' => 'ok'],
            $this->buildNomorState($pengaturan->fresh(), $tglSurat)
        ));
    }

    public function toggleNomor(Request $request, int $id): JsonResponse
    {
        $row = SuratNomor::find($id);
        if (!$row) {
            return response()->json(['detail' => 'Data nomor surat tidak ditemukan.'], 404);
        }

        $isUsed = (bool) $request->boolean('is_used');
        $keterangan = $request->has('keterangan')
            ? trim((string) $request->input('keterangan'))
            : $row->keterangan;

        $row->update([
            'is_used' => $isUsed,
            'keterangan' => $keterangan,
            'user_id' => auth()->id() ?? $row->user_id,
            'used_at' => $isUsed ? now() : null,
        ]);

        $pengaturan = SuratPengaturan::current();
        if ($isUsed) {
            $this->syncPengaturanFreshCounters($pengaturan, $row->tahun);
        }

        return response()->json(array_merge(
            ['status' => 'ok', 'item' => $row],
            $this->buildNomorState($pengaturan->fresh())
        ));
    }

    public function updateNomor(Request $request, int $id): JsonResponse
    {
        $row = SuratNomor::find($id);
        if (!$row) {
            return response()->json(['detail' => 'Data nomor surat tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'keterangan' => ['required', 'string', 'max:1000'],
            'tanggal_surat' => ['nullable', 'date'],
        ]);

        $row->update([
            'keterangan' => trim($validated['keterangan']),
            'tanggal_surat' => $validated['tanggal_surat'] ?? $row->tanggal_surat,
            'user_id' => auth()->id() ?? $row->user_id,
        ]);

        $pengaturan = SuratPengaturan::current();

        return response()->json(array_merge(
            ['status' => 'ok'],
            $this->buildNomorState($pengaturan)
        ));
    }

    public function destroyNomor(int $id): JsonResponse
    {
        $row = SuratNomor::find($id);
        $tahun = $row?->tahun;
        if ($row) {
            $row->delete();
        }

        $pengaturan = SuratPengaturan::current();
        if ($tahun) {
            $this->syncPengaturanFreshCounters($pengaturan, $tahun);
        }

        return response()->json(array_merge(
            ['status' => 'ok'],
            $this->buildNomorState($pengaturan->fresh())
        ));
    }

    // ---------------- Pegawai CRUD, CSV & Sync ----------------

    public function storePegawai(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nip' => ['nullable', 'string', 'max:60'],
            'pangkat_golongan' => ['nullable', 'string', 'max:120'],
            'jabatan' => ['nullable', 'string', 'max:150'],
            'instansi' => ['nullable', 'string', 'max:200'],
            'is_penandatangan' => ['boolean'],
        ]);

        $item = SuratPegawai::create([
            'nama' => trim($validated['nama']),
            'nip' => trim((string) ($validated['nip'] ?? '')),
            'pangkat_golongan' => trim((string) ($validated['pangkat_golongan'] ?? '')),
            'jabatan' => trim((string) ($validated['jabatan'] ?? 'Guru')) ?: 'Guru',
            'instansi' => trim((string) ($validated['instansi'] ?? 'SLB Negeri Grobogan')) ?: 'SLB Negeri Grobogan',
            'is_penandatangan' => (bool) ($validated['is_penandatangan'] ?? false),
        ]);

        return response()->json([
            'status' => 'ok',
            'item' => $item,
            'pegawai' => SuratPegawai::query()->orderBy('id')->get(),
        ]);
    }

    public function updatePegawai(Request $request, int $id): JsonResponse
    {
        $pegawai = SuratPegawai::find($id);
        if (!$pegawai) {
            return response()->json(['detail' => 'Pegawai tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nip' => ['nullable', 'string', 'max:60'],
            'pangkat_golongan' => ['nullable', 'string', 'max:120'],
            'jabatan' => ['nullable', 'string', 'max:150'],
            'instansi' => ['nullable', 'string', 'max:200'],
            'is_penandatangan' => ['boolean'],
        ]);

        $pegawai->update([
            'nama' => trim($validated['nama']),
            'nip' => trim((string) ($validated['nip'] ?? '')),
            'pangkat_golongan' => trim((string) ($validated['pangkat_golongan'] ?? '')),
            'jabatan' => trim((string) ($validated['jabatan'] ?? 'Guru')) ?: 'Guru',
            'instansi' => trim((string) ($validated['instansi'] ?? 'SLB Negeri Grobogan')) ?: 'SLB Negeri Grobogan',
            'is_penandatangan' => (bool) ($validated['is_penandatangan'] ?? false),
        ]);

        return response()->json([
            'status' => 'ok',
            'pegawai' => SuratPegawai::query()->orderBy('id')->get(),
        ]);
    }

    public function destroyPegawai(int $id): JsonResponse
    {
        SuratPegawai::where('id', $id)->delete();

        return response()->json([
            'status' => 'ok',
            'pegawai' => SuratPegawai::query()->orderBy('id')->get(),
        ]);
    }

    public function exportPegawaiCsv(): StreamedResponse
    {
        $pegawai = SuratPegawai::query()->orderBy('id')->get();
        $pengaturan = SuratPengaturan::current();
        $filename = 'data_pegawai_' . strtolower($this->slugify($pengaturan->nama_singkat ?: 'sekolah', 24)) . '.csv';

        return response()->streamDownload(function () use ($pegawai): void {
            $out = fopen('php://output', 'w');
            if ($out === false) {
                return;
            }
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['nama', 'nip', 'pangkat_golongan', 'jabatan', 'instansi', 'is_penandatangan'], ';');
            foreach ($pegawai as $p) {
                fputcsv($out, [
                    $p->nama,
                    $p->nip ?? '',
                    $p->pangkat_golongan ?? '',
                    $p->jabatan ?? '',
                    $p->instansi ?? '',
                    $p->is_penandatangan ? '1' : '0',
                ], ';');
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function importPegawaiCsv(Request $request): JsonResponse
    {
        $text = (string) ($request->input('csv_text') ?? '');
        $text = preg_replace('/^\xEF\xBB\xBF/', '', $text);
        $text = trim((string) $text);

        if ($text === '') {
            return response()->json(['detail' => 'File CSV kosong'], 400);
        }

        $lines = preg_split('/\r\n|\r|\n/', $text);
        if (!$lines || count($lines) < 2) {
            return response()->json(['detail' => 'Format CSV tidak memiliki data'], 400);
        }

        $headerLine = $lines[0];
        $delimiter = substr_count($headerLine, ';') >= substr_count($headerLine, ',') ? ';' : ',';
        $headers = array_map(fn ($h) => strtolower(trim((string) $h)), str_getcsv($headerLine, $delimiter));

        $existingKeys = SuratPegawai::query()->get()->mapWithKeys(function ($p) {
            $key = strtolower(trim($p->nama)) . '|' . trim((string) ($p->nip ?? ''));

            return [$key => true];
        })->all();

        $pengaturan = SuratPengaturan::current();
        $defaultInstansi = $pengaturan->nama_sekolah ?: 'SLB Negeri Grobogan';
        $added = 0;

        for ($i = 1; $i < count($lines); $i++) {
            $line = trim($lines[$i]);
            if ($line === '') {
                continue;
            }
            $rowValues = str_getcsv($line, $delimiter);
            $norm = [];
            foreach ($headers as $colIdx => $colName) {
                $norm[$colName] = trim((string) ($rowValues[$colIdx] ?? ''));
            }

            $nama = $norm['nama'] ?? ($norm['nama lengkap'] ?? '');
            if ($nama === '') {
                continue;
            }

            $nip = $norm['nip'] ?? '';
            $key = strtolower($nama) . '|' . $nip;
            if (isset($existingKeys[$key])) {
                continue;
            }

            $ttdRaw = strtolower($norm['is_penandatangan'] ?? '');
            $isTtd = in_array($ttdRaw, ['1', 'true', 'ya', 'yes'], true);

            SuratPegawai::create([
                'nama' => $nama,
                'nip' => $nip,
                'pangkat_golongan' => $norm['pangkat_golongan'] ?? ($norm['pangkat/golongan'] ?? ($norm['pangkat'] ?? '')),
                'jabatan' => ($norm['jabatan'] ?? '') !== '' ? $norm['jabatan'] : 'Guru',
                'instansi' => ($norm['instansi'] ?? '') !== '' ? $norm['instansi'] : $defaultInstansi,
                'is_penandatangan' => $isTtd,
            ]);

            $existingKeys[$key] = true;
            $added++;
        }

        return response()->json([
            'status' => 'ok',
            'added' => $added,
            'pegawai' => SuratPegawai::query()->orderBy('id')->get(),
        ]);
    }

    public function syncTeachers(): JsonResponse
    {
        $teachers = Teacher::active()->get();
        $pengaturan = SuratPengaturan::current();
        $defaultInstansi = $pengaturan->nama_sekolah ?: 'SLB Negeri Grobogan';

        $existingKeys = SuratPegawai::query()->get()->mapWithKeys(function ($p) {
            $key = strtolower(trim($p->nama)) . '|' . trim((string) ($p->nip ?? ''));

            return [$key => true];
        })->all();

        $added = 0;
        foreach ($teachers as $teacher) {
            $nama = trim((string) $teacher->name);
            $nip = trim((string) ($teacher->nip ?? ''));
            if ($nama === '') {
                continue;
            }
            $key = strtolower($nama) . '|' . $nip;
            if (isset($existingKeys[$key])) {
                continue;
            }

            $jabatan = trim((string) ($teacher->position ?? '')) ?: 'Guru';
            $isKepsek = str_contains(strtolower($jabatan), 'kepala');

            SuratPegawai::create([
                'nama' => $nama,
                'nip' => $nip,
                'pangkat_golongan' => '',
                'jabatan' => $jabatan,
                'instansi' => $defaultInstansi,
                'is_penandatangan' => $isKepsek,
            ]);

            $existingKeys[$key] = true;
            $added++;
        }

        return response()->json([
            'status' => 'ok',
            'added' => $added,
            'pegawai' => SuratPegawai::query()->orderBy('id')->get(),
        ]);
    }

    // ---------------- Presets ----------------

    public function storePreset(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'mode' => ['nullable', 'in:both,spt,sppd,pemberitahuan'],
            'dasar' => ['nullable', 'string'],
            'maksud' => ['nullable', 'string'],
            'tempat_tujuan' => ['nullable', 'string', 'max:255'],
            'alat_angkut' => ['nullable', 'string', 'max:120'],
            'anggaran_akun' => ['nullable', 'string', 'max:100'],
            'extra' => ['nullable', 'array'],
        ]);

        $item = SuratPreset::create([
            'nama' => trim($validated['nama']),
            'mode' => $validated['mode'] ?? 'both',
            'dasar' => trim((string) ($validated['dasar'] ?? '')),
            'maksud' => trim((string) ($validated['maksud'] ?? '')),
            'tempat_tujuan' => trim((string) ($validated['tempat_tujuan'] ?? '')),
            'alat_angkut' => trim((string) ($validated['alat_angkut'] ?? 'Travel')) ?: 'Travel',
            'anggaran_akun' => trim((string) ($validated['anggaran_akun'] ?? '5.2.2.15.01')) ?: '5.2.2.15.01',
            'extra' => $validated['extra'] ?? null,
        ]);

        return response()->json([
            'status' => 'ok',
            'item' => $item,
            'presets' => SuratPreset::query()->orderBy('id')->get(),
        ]);
    }

    public function destroyPreset(int $id): JsonResponse
    {
        SuratPreset::where('id', $id)->delete();

        return response()->json([
            'status' => 'ok',
            'presets' => SuratPreset::query()->orderBy('id')->get(),
        ]);
    }

    // ---------------- Pengaturan & Generate ----------------

    public function updatePengaturan(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_sekolah' => ['required', 'string', 'max:255'],
            'nama_singkat' => ['required', 'string', 'max:120'],
            'kota_penetapan' => ['required', 'string', 'max:120'],
            'kode_spt' => ['required', 'string', 'max:60'],
            'kode_sppd' => ['required', 'string', 'max:60'],
            'kode_pemberitahuan' => ['nullable', 'string', 'max:60'],
            'nomor_urut_spt' => ['required', 'integer', 'min:1'],
            'nomor_urut_sppd' => ['required', 'integer', 'min:1'],
            'nomor_urut_pemberitahuan' => ['nullable', 'integer', 'min:1'],
            'jabatan_penandatangan' => ['required', 'string', 'max:255'],
            'nama_penandatangan' => ['required', 'string', 'max:255'],
            'nip_penandatangan' => ['required', 'string', 'max:60'],
            'ppk_jabatan' => ['required', 'string', 'max:255'],
            'jabatan_pa_kpa' => ['required', 'string', 'max:255'],
            'anggaran_instansi' => ['nullable', 'string', 'max:255'],
            'anggaran_akun' => ['nullable', 'string', 'max:100'],
            'alat_angkut_default' => ['nullable', 'string', 'max:120'],
            'penutup_spt' => ['nullable', 'string'],
            'penutup_pemberitahuan' => ['nullable', 'string'],
            'ai_provider' => ['nullable', 'in:gemini,openai_compatible'],
            'ai_model' => ['nullable', 'string', 'max:120'],
            'ai_base_url' => ['nullable', 'string', 'max:255'],
            'ai_api_key' => ['nullable', 'string', 'max:500'],
            'clear_ai_api_key' => ['nullable', 'boolean'],
        ]);

        $pengaturan = SuratPengaturan::current();
        $validated['kode_pemberitahuan'] = trim((string) ($validated['kode_pemberitahuan'] ?? '')) ?: ($pengaturan->kode_pemberitahuan ?: '400.3.5');
        $validated['nomor_urut_pemberitahuan'] = !empty($validated['nomor_urut_pemberitahuan']) ? (int) $validated['nomor_urut_pemberitahuan'] : ($pengaturan->nomor_urut_pemberitahuan ?: 1);
        $validated['penutup_pemberitahuan'] = array_key_exists('penutup_pemberitahuan', $validated) && trim((string) $validated['penutup_pemberitahuan']) !== ''
            ? trim((string) $validated['penutup_pemberitahuan'])
            : ($pengaturan->penutup_pemberitahuan ?: 'Demikian pemberitahuan ini kami sampaikan. Atas perhatian dan kerja sama Bapak/Ibu kami ucapkan terima kasih.');

        $provider = $validated['ai_provider'] ?? $pengaturan->resolvedAiProvider();
        $validated['ai_provider'] = $provider;
        $rawModel = trim((string) ($validated['ai_model'] ?? ''));
        $validated['ai_model'] = $rawModel !== ''
            ? $rawModel
            : ($provider === 'gemini' ? SuratAiAssistant::DEFAULT_GEMINI_MODEL : SuratAiAssistant::DEFAULT_OPENAI_MODEL);
        $validated['ai_base_url'] = trim((string) ($validated['ai_base_url'] ?? '')) ?: null;

        $clearAiKey = (bool) ($validated['clear_ai_api_key'] ?? false);
        unset($validated['clear_ai_api_key']);
        $newAiKey = trim((string) ($validated['ai_api_key'] ?? ''));
        if ($clearAiKey) {
            $validated['ai_api_key'] = null;
        } elseif ($newAiKey !== '') {
            $validated['ai_api_key'] = $newAiKey;
        } else {
            unset($validated['ai_api_key']);
        }

        $pengaturan->update($validated);
        $pengaturan->refresh();

        return response()->json(array_merge(
            ['status' => 'ok'],
            $this->buildNomorState($pengaturan)
        ));
    }

    protected function recordNomorUsage(
        string $jenis,
        SuratPengaturan $pengaturan,
        string $nomorLengkap,
        string $tanggalSurat,
        string $keterangan,
        ?int $riwayatId = null
    ): void {
        $tahun = $this->extractYear($tanggalSurat);
        $seq = $this->extractSeqFromNomor($nomorLengkap) ?? $this->findNextSequences($jenis, $pengaturan, 1, $tahun)[0];
        $kode = $this->kodeForJenis($jenis, $pengaturan);

        $existing = SuratNomor::query()
            ->where('jenis', $jenis)
            ->where('tahun', $tahun)
            ->where('nomor_urut', $seq)
            ->first();

        if ($existing) {
            $existing->update([
                'kode_klasifikasi' => $kode,
                'nomor_lengkap' => $nomorLengkap,
                'tanggal_surat' => $tanggalSurat,
                'is_used' => true,
                'keterangan' => $keterangan,
                'sumber' => 'otomatis',
                'surat_riwayat_id' => $riwayatId,
                'user_id' => auth()->id(),
                'used_at' => now(),
            ]);
        } else {
            SuratNomor::create([
                'jenis' => $jenis,
                'kode_klasifikasi' => $kode,
                'nomor_urut' => $seq,
                'tahun' => $tahun,
                'nomor_lengkap' => $nomorLengkap,
                'tanggal_surat' => $tanggalSurat,
                'is_used' => true,
                'keterangan' => $keterangan,
                'sumber' => 'otomatis',
                'surat_riwayat_id' => $riwayatId,
                'user_id' => auth()->id(),
                'used_at' => now(),
            ]);
        }
    }

    public function generate(Request $request): JsonResponse
    {
        $modeInput = $request->input('mode', 'both');
        $rules = [
            'mode' => ['nullable', 'in:both,spt,sppd,pemberitahuan'],
            'sppd_mode' => ['nullable', 'in:per_pegawai,utama_dan_pengikut'],
            'auto_increment' => ['boolean'],
            'cantumkan_spt_di_sppd' => ['boolean'],
        ];
        if ($modeInput === 'pemberitahuan') {
            $rules['pegawai'] = ['nullable', 'array'];
            $rules['hal'] = ['required', 'string', 'max:255'];
            $rules['isi_surat'] = ['required', 'string'];
        } else {
            $rules['pegawai'] = ['required', 'array', 'min:1'];
            $rules['pegawai.*.nama'] = ['required', 'string'];
        }

        $validator = Validator::make($request->all(), $rules, [
            'pegawai.required' => 'Minimal pilih atau isi 1 pegawai.',
            'pegawai.min' => 'Minimal pilih atau isi 1 pegawai.',
            'pegawai.*.nama.required' => 'Nama pegawai wajib diisi.',
            'hal.required' => 'Perihal / Hal surat pemberitahuan wajib diisi.',
            'isi_surat.required' => 'Isi surat pemberitahuan wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'detail' => $validator->errors()->first(),
            ], 400);
        }

        $input = $request->all();
        $mode = $input['mode'] ?? 'both';
        $sppdMode = $input['sppd_mode'] ?? 'per_pegawai';
        $autoIncrement = (bool) ($input['auto_increment'] ?? true);
        $cantumkanSptDiSppd = (bool) ($input['cantumkan_spt_di_sppd'] ?? false);
        $sertakanTtd = (bool) ($input['sertakan_ttd'] ?? false);

        $pegawaiItems = array_map(fn ($p) => [
            'nama' => trim((string) ($p['nama'] ?? '-')) ?: '-',
            'nip' => trim((string) ($p['nip'] ?? '-')) ?: '-',
            'pangkat_golongan' => trim((string) ($p['pangkat_golongan'] ?? '-')) ?: '-',
            'jabatan' => trim((string) ($p['jabatan'] ?? 'Guru')) ?: 'Guru',
            'instansi' => trim((string) ($p['instansi'] ?? 'SLB Negeri Grobogan')) ?: 'SLB Negeri Grobogan',
        ], $input['pegawai'] ?? []);

        $pengaturan = SuratPengaturan::current();
        $today = trim((string) ($input['tanggal_surat'] ?? '')) ?: Carbon::today()->toDateString();
        $tahun = $this->extractYear($today);
        $tglMulai = trim((string) ($input['tanggal_mulai'] ?? '')) ?: ($mode === 'pemberitahuan' ? null : $today);
        $tglSelesai = trim((string) ($input['tanggal_selesai'] ?? '')) ?: $tglMulai;

        [, $lamaAuto] = $this->generator->hitungLamaHari($tglMulai ?? $today, $tglSelesai ?? $today);
        $hariTglAuto = trim((string) ($input['hari_tanggal_spt'] ?? ''))
            ?: ($tglMulai ? $this->generator->formatHariTanggalId($tglMulai, $tglSelesai) : '');

        $stamp = Carbon::now()->format('Ymd_His');
        $generatedFiles = [];

        $suggested = $this->suggestNumbers($pengaturan, $today);
        $nomorSptInput = trim((string) ($input['nomor_spt'] ?? '')) ?: $suggested['nomor_spt'];
        $nomorSppdInput = trim((string) ($input['nomor_sppd'] ?? '')) ?: $suggested['nomor_sppd'];
        $nomorPemberitahuanInput = trim((string) ($input['nomor_pemberitahuan'] ?? '')) ?: $suggested['nomor_pemberitahuan'];

        $basePayload = [
            'mode' => $mode,
            'sppd_mode' => $sppdMode,
            'auto_increment' => $autoIncrement,
            'cantumkan_spt_di_sppd' => $cantumkanSptDiSppd,
            'sertakan_ttd' => $sertakanTtd,
            'signature_path' => resource_path('templates/surat/ttd_kepsek.png'),
            'nomor_spt' => $nomorSptInput,
            'nomor_sppd' => $nomorSppdInput,
            'nomor_pemberitahuan' => $nomorPemberitahuanInput,
            'dasar' => trim((string) ($input['dasar'] ?? '')),
            'pemberi_tugas_kalimat' => trim((string) ($input['pemberi_tugas_kalimat'] ?? '')) ?: 'Kepala SLB Negeri Grobogan menugaskan kepada:',
            'maksud' => trim((string) ($input['maksud'] ?? '')),
            'tempat_tujuan' => trim((string) ($input['tempat_tujuan'] ?? '')),
            'tempat_berangkat' => trim((string) ($input['tempat_berangkat'] ?? '')) ?: ($pengaturan->nama_sekolah ?: 'SLB Negeri Grobogan'),
            'tempat_kedudukan_singkat' => trim((string) ($input['tempat_kedudukan_singkat'] ?? '')) ?: ($pengaturan->nama_singkat ?: 'SLBN Grobogan'),
            'tanggal_surat' => $today,
            'tanggal_surat_text' => $this->generator->formatTanggalId($today),
            'tanggal_mulai' => $tglMulai ?? '',
            'tanggal_selesai' => $tglSelesai ?? '',
            'hari_tanggal_spt' => $hariTglAuto,
            'lama_perjalanan' => trim((string) ($input['lama_perjalanan'] ?? '')) ?: $lamaAuto,
            'alat_angkut' => trim((string) ($input['alat_angkut'] ?? '')) ?: ($pengaturan->alat_angkut_default ?: 'Travel'),
            'tingkat_biaya' => trim((string) ($input['tingkat_biaya'] ?? '')),
            'pengikut_tambahan' => trim((string) ($input['pengikut_tambahan'] ?? '')),
            'anggaran_instansi' => trim((string) ($input['anggaran_instansi'] ?? '')),
            'anggaran_akun' => trim((string) ($input['anggaran_akun'] ?? '')) ?: ($pengaturan->anggaran_akun ?: '5.2.2.15.01'),
            'keterangan_lain' => trim((string) ($input['keterangan_lain'] ?? '')),
            'kota_penetapan' => trim((string) ($input['kota_penetapan'] ?? '')) ?: ($pengaturan->kota_penetapan ?: 'Grobogan'),
            'jabatan_penandatangan' => trim((string) ($input['jabatan_penandatangan'] ?? '')) ?: $pengaturan->jabatan_penandatangan,
            'nama_penandatangan' => trim((string) ($input['nama_penandatangan'] ?? '')) ?: $pengaturan->nama_penandatangan,
            'nip_penandatangan' => trim((string) ($input['nip_penandatangan'] ?? '')) ?: $pengaturan->nip_penandatangan,
            'ppk_jabatan' => trim((string) ($input['ppk_jabatan'] ?? '')) ?: $pengaturan->ppk_jabatan,
            'jabatan_pa_kpa' => trim((string) ($input['jabatan_pa_kpa'] ?? '')) ?: $pengaturan->jabatan_pa_kpa,
            'penutup_spt' => trim((string) ($input['penutup_spt'] ?? '')) ?: ($pengaturan->penutup_spt ?: ''),
            // Pemberitahuan fields
            'sifat' => trim((string) ($input['sifat'] ?? 'Penting')) ?: 'Penting',
            'lampiran' => trim((string) ($input['lampiran'] ?? '-')) ?: '-',
            'hal' => trim((string) ($input['hal'] ?? '')),
            'kepada' => trim((string) ($input['kepada'] ?? 'Bapak/Ibu Wali Murid')) ?: 'Bapak/Ibu Wali Murid',
            'di_tempat' => trim((string) ($input['di_tempat'] ?? 'Tempat')),
            'salam_pembuka' => trim((string) ($input['salam_pembuka'] ?? 'Dengan hormat,')) ?: 'Dengan hormat,',
            'isi_surat' => trim((string) ($input['isi_surat'] ?? '')),
            'hari_tanggal_pemberitahuan' => trim((string) ($input['hari_tanggal_pemberitahuan'] ?? '')),
            'waktu_pelaksanaan' => trim((string) ($input['waktu_pelaksanaan'] ?? '')),
            'rincian_keterangan' => trim((string) ($input['rincian_keterangan'] ?? '')),
            'penutup_pemberitahuan' => trim((string) ($input['penutup_pemberitahuan'] ?? '')) ?: ($pengaturan->penutup_pemberitahuan ?: 'Demikian pemberitahuan ini kami sampaikan. Atas perhatian dan kerja sama Bapak/Ibu kami ucapkan terima kasih.'),
            'tembusan' => trim((string) ($input['tembusan'] ?? '')),
            'pegawai' => $pegawaiItems,
        ];

        if ($cantumkanSptDiSppd && $basePayload['nomor_spt'] !== '') {
            $ketExisting = $basePayload['keterangan_lain'];
            $sptNote = "Berdasarkan SPT Nomor {$basePayload['nomor_spt']}";
            $basePayload['keterangan_lain'] = $ketExisting !== '' ? "{$ketExisting}; {$sptNote}" : $sptNote;
        }

        $outputDir = $this->outputDir();
        $sppdRecordsToLog = [];

        if (in_array($mode, ['both', 'spt'], true)) {
            $noSpt = $basePayload['nomor_spt'];
            $noSptSeq = str_contains($noSpt, '/') ? explode('/', $noSpt)[1] : $noSpt;
            $noSptPart = $this->slugify($noSptSeq, 16);
            $firstName = $this->slugify($pegawaiItems[0]['nama'], 24);
            $sptFilename = "SPT_{$noSptPart}_{$firstName}_{$stamp}.docx";
            $sptPath = $outputDir . DIRECTORY_SEPARATOR . $sptFilename;

            $this->generator->generateSpt($basePayload, $this->templateSptPath(), $sptPath);

            $generatedFiles[] = [
                'jenis' => 'SPT',
                'filename' => $sptFilename,
                'label' => "Surat Perintah Tugas ({$noSpt})",
                'download_url' => route('surat.api.download', ['filename' => $sptFilename]),
            ];
        }

        if (in_array($mode, ['both', 'sppd'], true)) {
            $sppdTargets = [];
            if ($sppdMode === 'utama_dan_pengikut' || count($pegawaiItems) === 1) {
                $pengikutLines = [];
                if (count($pegawaiItems) > 1) {
                    foreach (array_slice($pegawaiItems, 1) as $idx => $pg) {
                        $nipStr = ($pg['nip'] !== '' && $pg['nip'] !== '-') ? " (NIP. {$pg['nip']})" : '';
                        $pengikutLines[] = ($idx + 1) . ". {$pg['nama']}{$nipStr}";
                    }
                }
                if ($basePayload['pengikut_tambahan'] !== '') {
                    $extra = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $basePayload['pengikut_tambahan'])), fn ($v) => $v !== ''));
                    $pengikutLines = array_merge($pengikutLines, $extra);
                }
                $sppdTargets[] = [$pegawaiItems[0], $basePayload['nomor_sppd'], implode("\n", $pengikutLines)];
            } else {
                $firstSeq = $this->extractSeqFromNomor($basePayload['nomor_sppd']);
                $exclude = $firstSeq !== null ? [$firstSeq] : [];
                $extraSeqs = $this->findNextSequences('SPPD', $pengaturan, max(0, count($pegawaiItems) - 1), $tahun, $exclude);

                $parts = explode('/', $basePayload['nomor_sppd']);
                foreach ($pegawaiItems as $idx => $pg) {
                    if ($idx === 0) {
                        $noSppdI = $basePayload['nomor_sppd'];
                    } else {
                        $seqI = $extraSeqs[$idx - 1];
                        if (count($parts) >= 2 && ctype_digit(trim($parts[1]))) {
                            $pCopy = $parts;
                            $pCopy[1] = (string) $seqI;
                            $noSppdI = implode('/', $pCopy);
                        } else {
                            $noSppdI = $this->formatNomorLengkap('SPPD', $pengaturan, $seqI, $today);
                        }
                    }
                    $sppdTargets[] = [$pg, $noSppdI, $basePayload['pengikut_tambahan']];
                }
            }

            foreach ($sppdTargets as [$pegDict, $noSppdI, $pengikutStr]) {
                $sppdPayload = $basePayload;
                $sppdPayload['pegawai_utama'] = $pegDict;
                $sppdPayload['nomor_sppd'] = $noSppdI;
                $sppdPayload['pengikut'] = $pengikutStr;

                $noSppdSeq = str_contains($noSppdI, '/') ? explode('/', $noSppdI)[1] : $noSppdI;
                $noSppdPart = $this->slugify($noSppdSeq, 16);
                $pegSlug = $this->slugify($pegDict['nama'], 24);
                $sppdFilename = "SPPD_{$noSppdPart}_{$pegSlug}_{$stamp}.docx";
                $sppdPath = $outputDir . DIRECTORY_SEPARATOR . $sppdFilename;

                $this->generator->generateSppd($sppdPayload, $this->templateSppdPath(), $sppdPath);

                $generatedFiles[] = [
                    'jenis' => 'SPPD',
                    'filename' => $sppdFilename,
                    'label' => "SPPD - {$pegDict['nama']} ({$noSppdI})",
                    'download_url' => route('surat.api.download', ['filename' => $sppdFilename]),
                ];

                $sppdRecordsToLog[] = [
                    'nomor' => $noSppdI,
                    'pegawai' => $pegDict['nama'],
                ];
            }
        }

        if ($mode === 'pemberitahuan') {
            $noPmb = $basePayload['nomor_pemberitahuan'];
            $noPmbSeq = str_contains($noPmb, '/') ? explode('/', $noPmb)[1] : $noPmb;
            $noPmbPart = $this->slugify($noPmbSeq, 16);
            $halSlug = $this->slugify($basePayload['hal'], 28);
            $pmbFilename = "Pemberitahuan_{$noPmbPart}_{$halSlug}_{$stamp}.docx";
            $pmbPath = $outputDir . DIRECTORY_SEPARATOR . $pmbFilename;

            $this->generator->generatePemberitahuan($basePayload, $this->templatePemberitahuanPath(), $pmbPath);

            $generatedFiles[] = [
                'jenis' => 'PEMBERITAHUAN',
                'filename' => $pmbFilename,
                'label' => "Surat Pemberitahuan ({$noPmb})",
                'download_url' => route('surat.api.download', ['filename' => $pmbFilename]),
            ];
        }

        $pegawaiRingkas = $mode === 'pemberitahuan'
            ? trim('Kepada: ' . str_replace(["\r\n", "\r", "\n"], '; ', $basePayload['kepada']))
            : implode(', ', array_column($pegawaiItems, 'nama'));

        $riwayat = SuratRiwayat::create([
            'user_id' => auth()->id(),
            'mode' => $mode,
            'nomor_spt' => in_array($mode, ['both', 'spt'], true) ? $basePayload['nomor_spt'] : null,
            'nomor_sppd' => in_array($mode, ['both', 'sppd'], true) ? $basePayload['nomor_sppd'] : null,
            'nomor_pemberitahuan' => $mode === 'pemberitahuan' ? $basePayload['nomor_pemberitahuan'] : null,
            'hal' => $mode === 'pemberitahuan' ? $basePayload['hal'] : null,
            'maksud' => $mode === 'pemberitahuan' ? $basePayload['hal'] : $basePayload['maksud'],
            'tempat_tujuan' => $basePayload['tempat_tujuan'],
            'tanggal_mulai' => $tglMulai,
            'tanggal_selesai' => $tglSelesai,
            'pegawai_ringkas' => $pegawaiRingkas,
            'files' => $generatedFiles,
            'payload' => $basePayload,
        ]);

        // Integrate directly into Manajemen Nomor Surat ledger
        if ($autoIncrement) {
            if (in_array($mode, ['both', 'spt'], true) && $basePayload['nomor_spt'] !== '') {
                $ketSpt = trim("{$basePayload['maksud']} ({$pegawaiRingkas})");
                if ($basePayload['tempat_tujuan'] !== '') {
                    $ketSpt .= " — {$basePayload['tempat_tujuan']}";
                }
                $this->recordNomorUsage('SPT', $pengaturan, $basePayload['nomor_spt'], $today, $ketSpt, $riwayat->id);
            }

            if ($mode === 'pemberitahuan' && $basePayload['nomor_pemberitahuan'] !== '') {
                $kepadaFlat = str_replace(["\r\n", "\r", "\n"], ', ', $basePayload['kepada']);
                $ketPmb = trim("{$basePayload['hal']} (Yth. {$kepadaFlat})");
                if ($basePayload['tempat_tujuan'] !== '') {
                    $ketPmb .= " — {$basePayload['tempat_tujuan']}";
                }
                $this->recordNomorUsage('PEMBERITAHUAN', $pengaturan, $basePayload['nomor_pemberitahuan'], $today, $ketPmb, $riwayat->id);
            }

            foreach ($sppdRecordsToLog as $rec) {
                $ketSppd = trim("{$basePayload['maksud']} ({$rec['pegawai']})");
                if ($basePayload['tempat_tujuan'] !== '') {
                    $ketSppd .= " — {$basePayload['tempat_tujuan']}";
                }
                $this->recordNomorUsage('SPPD', $pengaturan, $rec['nomor'], $today, $ketSppd, $riwayat->id);
            }

            $this->syncPengaturanFreshCounters($pengaturan, $tahun);
        }

        $zipUrl = null;
        if (count($generatedFiles) > 1) {
            $names = implode(',', array_column($generatedFiles, 'filename'));
            $zipUrl = route('surat.api.download-zip', ['files' => $names]);
        }

        return response()->json(array_merge([
            'status' => 'ok',
            'files' => $generatedFiles,
            'zip_url' => $zipUrl,
            'riwayat' => $this->serializeRiwayat(),
        ], $this->buildNomorState($pengaturan->fresh(), $today)));
    }

    public function download(string $filename): BinaryFileResponse
    {
        $safeName = basename($filename);
        $baseDir = realpath($this->outputDir());
        $target = $baseDir ? realpath($baseDir . DIRECTORY_SEPARATOR . $safeName) : false;

        if (!$target || !$baseDir || !str_starts_with($target, $baseDir) || !is_file($target)) {
            abort(404, 'File dokumen tidak ditemukan.');
        }

        return response()->download($target, $safeName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ]);
    }

    public function downloadZip(Request $request): BinaryFileResponse
    {
        $filesRaw = (string) $request->query('files', '');
        $names = array_values(array_filter(array_map(fn ($n) => basename(trim($n)), explode(',', $filesRaw))));
        if (empty($names)) {
            abort(400, 'Daftar file kosong.');
        }

        $baseDir = realpath($this->outputDir());
        $zipName = 'SPT_SPPD_' . Carbon::now()->format('Ymd_His') . '.zip';
        $zipPath = $this->outputDir() . DIRECTORY_SEPARATOR . $zipName;

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            abort(500, 'Gagal membuat arsip ZIP.');
        }

        foreach ($names as $name) {
            $target = $baseDir ? realpath($baseDir . DIRECTORY_SEPARATOR . $name) : false;
            if ($target && $baseDir && str_starts_with($target, $baseDir) && is_file($target)) {
                $zip->addFile($target, $name);
            }
        }
        $zip->close();

        return response()->download($zipPath, $zipName, [
            'Content-Type' => 'application/zip',
        ])->deleteFileAfterSend(true);
    }

    public function destroyRiwayat(int $id): JsonResponse
    {
        $row = SuratRiwayat::find($id);
        if ($row) {
            foreach (($row->files ?? []) as $file) {
                $safeName = basename((string) ($file['filename'] ?? ''));
                if ($safeName !== '') {
                    $path = $this->outputDir() . DIRECTORY_SEPARATOR . $safeName;
                    if (is_file($path)) {
                        @unlink($path);
                    }
                }
            }
            $row->delete();
        }

        return response()->json([
            'status' => 'ok',
            'riwayat' => $this->serializeRiwayat(),
        ]);
    }

    // ---------------- Asisten AI Pembuat Surat (Tahap 1 & 2) ----------------

    public function testAiConnection(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ai_provider' => ['nullable', 'in:gemini,openai_compatible'],
            'ai_model' => ['nullable', 'string', 'max:120'],
            'ai_base_url' => ['nullable', 'string', 'max:255'],
            'ai_api_key' => ['nullable', 'string', 'max:500'],
        ]);

        $pengaturan = SuratPengaturan::current();
        $config = $this->aiAssistant->resolveConfig($pengaturan, $validated);

        try {
            $result = $this->aiAssistant->testConnection($config);
            return response()->json(array_merge(['status' => 'ok'], $result));
        } catch (\RuntimeException $e) {
            return response()->json(['detail' => $e->getMessage()], 422);
        }
    }

    public function generateAiDraft(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'target' => ['required', 'in:spt_sppd,pemberitahuan'],
            'prompt' => ['nullable', 'string', 'max:8000'],
            'current_date' => ['nullable', 'date'],
            'current_mode' => ['nullable', 'in:both,spt,sppd'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ], [
            'attachment.mimes' => 'Lampiran harus berupa gambar (JPG, PNG, WEBP) atau file PDF.',
            'attachment.max' => 'Ukuran file lampiran maksimal 5 MB.',
        ]);

        if ($validator->fails()) {
            return response()->json(['detail' => $validator->errors()->first()], 422);
        }

        $validated = $validator->validated();
        $prompt = trim((string) ($validated['prompt'] ?? ''));
        $file = $request->file('attachment');

        if ($prompt === '' && !$file) {
            return response()->json([
                'detail' => 'Tuliskan perintah/teks undangan atau unggah gambar/PDF surat terlebih dahulu.',
            ], 422);
        }

        $attachment = null;
        if ($file) {
            $ext = strtolower($file->getClientOriginalExtension());
            $mimeFallback = match ($ext) {
                'png' => 'image/png',
                'webp' => 'image/webp',
                'pdf' => 'application/pdf',
                default => 'image/jpeg',
            };
            $mime = $file->getMimeType() ?: $mimeFallback;
            if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp', 'application/pdf'], true)) {
                $mime = $mimeFallback;
            }
            $attachment = [
                'mime_type' => $mime,
                'base64' => base64_encode((string) $file->get()),
                'original_name' => $file->getClientOriginalName(),
            ];
        }

        $pengaturan = SuratPengaturan::current();
        $config = $this->aiAssistant->resolveConfig($pengaturan);

        try {
            $result = $this->aiAssistant->generateDraft($config, [
                'target' => $validated['target'],
                'prompt' => $prompt,
                'attachment' => $attachment,
                'today' => $validated['current_date'] ?? Carbon::today()->toDateString(),
                'current_mode' => $validated['current_mode'] ?? 'both',
                'pengaturan' => $pengaturan,
                'pegawai' => SuratPegawai::query()->orderBy('id')->get(['id', 'nama', 'jabatan', 'nip']),
            ]);

            return response()->json(array_merge(['status' => 'ok'], $result));
        } catch (\RuntimeException $e) {
            return response()->json(['detail' => $e->getMessage()], 422);
        }
    }

    public function refineAiText(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'field' => ['required', 'in:dasar,maksud,isi_surat,penutup_pemberitahuan'],
            'text' => ['required', 'string', 'max:8000'],
            'style' => ['nullable', 'in:baku,ringkas,tegas'],
            'context' => ['nullable', 'array'],
        ], [
            'text.required' => 'Teks yang ingin dirapikan masih kosong.',
        ]);

        if ($validator->fails()) {
            return response()->json(['detail' => $validator->errors()->first()], 422);
        }

        $validated = $validator->validated();
        $pengaturan = SuratPengaturan::current();
        $config = $this->aiAssistant->resolveConfig($pengaturan);

        try {
            $result = $this->aiAssistant->refineText($config, [
                'field' => $validated['field'],
                'text' => $validated['text'],
                'style' => $validated['style'] ?? 'baku',
                'context' => $validated['context'] ?? [],
                'pengaturan' => $pengaturan,
            ]);

            return response()->json(array_merge(['status' => 'ok'], $result));
        } catch (\RuntimeException $e) {
            return response()->json(['detail' => $e->getMessage()], 422);
        }
    }
}
