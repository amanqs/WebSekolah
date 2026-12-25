<?php

namespace App\Models;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class SuratPengaturan extends Model
{
    use HasFactory;

    protected $table = 'surat_pengaturan';

    protected $hidden = [
        'ai_api_key',
    ];

    protected $fillable = [
        'nama_sekolah',
        'nama_singkat',
        'kota_penetapan',
        'kode_spt',
        'kode_sppd',
        'kode_pemberitahuan',
        'nomor_urut_spt',
        'nomor_urut_sppd',
        'nomor_urut_pemberitahuan',
        'jabatan_penandatangan',
        'nama_penandatangan',
        'nip_penandatangan',
        'ppk_jabatan',
        'jabatan_pa_kpa',
        'anggaran_instansi',
        'anggaran_akun',
        'alat_angkut_default',
        'penutup_spt',
        'penutup_pemberitahuan',
        'ai_provider',
        'ai_model',
        'ai_base_url',
        'ai_api_key',
    ];

    protected $casts = [
        'nomor_urut_spt' => 'integer',
        'nomor_urut_sppd' => 'integer',
        'nomor_urut_pemberitahuan' => 'integer',
    ];

    public function setAiApiKeyAttribute(?string $value): void
    {
        $clean = trim((string) $value);
        $this->attributes['ai_api_key'] = $clean !== '' ? Crypt::encryptString($clean) : null;
    }

    public function decryptedDbAiApiKey(): ?string
    {
        $raw = $this->attributes['ai_api_key'] ?? null;
        if (!is_string($raw) || trim($raw) === '') {
            return null;
        }

        try {
            $plain = trim(Crypt::decryptString($raw));
            return $plain !== '' ? $plain : null;
        } catch (DecryptException) {
            return null;
        }
    }

    public function resolvedAiProvider(): string
    {
        $provider = strtolower(trim((string) ($this->ai_provider ?: env('SURAT_AI_PROVIDER', 'gemini'))));

        return in_array($provider, ['gemini', 'openai_compatible'], true) ? $provider : 'gemini';
    }

    public function resolvedAiModel(?string $provider = null): string
    {
        $provider ??= $this->resolvedAiProvider();
        $model = trim((string) ($this->ai_model ?: env('SURAT_AI_MODEL', '')));
        if ($model !== '') {
            return $model;
        }

        return $provider === 'gemini' ? 'gemini-2.5-flash' : 'gpt-4o-mini';
    }

    public function resolvedAiApiKey(?string $provider = null): ?string
    {
        $dbKey = $this->decryptedDbAiApiKey();
        if ($dbKey !== null) {
            return $dbKey;
        }

        $provider ??= $this->resolvedAiProvider();
        $envCandidates = $provider === 'gemini'
            ? [env('SURAT_AI_API_KEY'), env('GEMINI_API_KEY')]
            : [env('SURAT_AI_API_KEY'), env('OPENAI_API_KEY')];

        foreach ($envCandidates as $candidate) {
            $clean = trim((string) $candidate);
            if ($clean !== '') {
                return $clean;
            }
        }

        return null;
    }

    public function aiKeySource(?string $provider = null): string
    {
        if ($this->decryptedDbAiApiKey() !== null) {
            return 'database';
        }

        return $this->resolvedAiApiKey($provider) !== null ? 'env' : 'none';
    }

    public static function maskApiKey(?string $key): string
    {
        $clean = trim((string) $key);
        if ($clean === '') {
            return '';
        }

        $len = strlen($clean);
        if ($len <= 8) {
            return str_repeat('•', $len);
        }

        return substr($clean, 0, 4) . '••••••••' . substr($clean, -4);
    }

    public function toSafeArray(): array
    {
        $provider = $this->resolvedAiProvider();
        $resolvedKey = $this->resolvedAiApiKey($provider);

        return array_merge($this->toArray(), [
            'ai_provider' => $provider,
            'ai_model' => $this->resolvedAiModel($provider),
            'ai_base_url' => trim((string) ($this->ai_base_url ?? '')),
            'ai_configured' => $resolvedKey !== null,
            'ai_source' => $this->aiKeySource($provider),
            'ai_api_key_masked' => self::maskApiKey($resolvedKey),
        ]);
    }

    public static function current(): self
    {
        $row = static::query()->first();

        if ($row) {
            return $row;
        }

        return static::create([
            'nama_sekolah' => 'SLB Negeri Grobogan',
            'nama_singkat' => 'SLBN Grobogan',
            'kota_penetapan' => 'Grobogan',
            'kode_spt' => '800.1.11.1',
            'kode_sppd' => '000.1.3.3',
            'kode_pemberitahuan' => '400.3.5',
            'nomor_urut_spt' => 311,
            'nomor_urut_sppd' => 309,
            'nomor_urut_pemberitahuan' => 1,
            'jabatan_penandatangan' => 'Kepala SLB Negeri Grobogan',
            'nama_penandatangan' => 'Sudarni, S.Pd.',
            'nip_penandatangan' => '197303262007012008',
            'ppk_jabatan' => 'Kepala Sekolah',
            'jabatan_pa_kpa' => 'Pengguna Anggaran/Kuasa Pengguna Anggaran',
            'anggaran_instansi' => 'SLB Negeri Grobogan',
            'anggaran_akun' => '5.2.2.15.01',
            'alat_angkut_default' => 'Travel',
            'penutup_spt' => 'Demikian surat tugas ini dibuat agar dilaksanakan dengan sebaik – baiknya dan penuh tanggung jawab.',
            'penutup_pemberitahuan' => 'Demikian pemberitahuan ini kami sampaikan. Atas perhatian dan kerja sama Bapak/Ibu kami ucapkan terima kasih.',
        ]);
    }
}
