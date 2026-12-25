<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PeminjamanBuku extends Model
{
    use HasFactory;

    protected $table = 'peminjaman_bukus';

    protected $fillable = [
        'kode_transaksi',
        'buku_id',
        'judul_buku',
        'nama_peminjam',
        'nomor_identitas',
        'jenis_peminjam',
        'kelas_jurusan',
        'no_telepon',
        'tanggal_pinjam',
        'tanggal_jatuh_tempo',
        'tanggal_kembali',
        'status',
        'denda',
        'catatan',
        'petugas',
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_jatuh_tempo' => 'date',
        'tanggal_kembali' => 'date',
        'denda' => 'integer',
    ];

    public function buku(): BelongsTo
    {
        return $this->belongsTo(BukuNonTeks::class, 'buku_id');
    }

    public static function generateKodeTransaksi(): string
    {
        $prefix = 'PJ-' . date('Ymd');
        $latest = static::where('kode_transaksi', 'like', $prefix . '-%')
            ->orderBy('id', 'desc')
            ->first();

        if ($latest) {
            $parts = explode('-', $latest->kode_transaksi);
            $number = intval(end($parts)) + 1;
        } else {
            $number = 1;
        }

        return $prefix . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    public function isOverdue(): bool
    {
        if ($this->status === 'dikembalikan') {
            return false;
        }

        return $this->tanggal_jatuh_tempo && $this->tanggal_jatuh_tempo->isPast();
    }

    public function kembalikan(?string $catatan = null, int $denda = 0): void
    {
        $this->update([
            'tanggal_kembali' => Carbon::today(),
            'status' => 'dikembalikan',
            'denda' => $denda,
            'catatan' => $catatan ?? $this->catatan,
        ]);

        if ($this->buku) {
            $this->buku->increment('stok_tersedia');
        }
    }

    public function scopeDipinjam(Builder $query): Builder
    {
        return $query->where('status', 'dipinjam');
    }

    public function scopeTerlambat(Builder $query): Builder
    {
        return $query->where('status', 'dipinjam')
            ->where('tanggal_jatuh_tempo', '<', Carbon::today());
    }

    public function scopeDikembalikan(Builder $query): Builder
    {
        return $query->where('status', 'dikembalikan');
    }
}
