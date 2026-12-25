<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KunjunganPerpus extends Model
{
    use HasFactory;

    protected $table = 'kunjungan_perpus';

    protected $fillable = [
        'tanggal_kunjungan',
        'waktu_kunjungan',
        'nama_pengunjung',
        'nomor_identitas',
        'jenis_pengunjung',
        'kelas_instansi',
        'tujuan_kunjungan',
        'keperluan',
    ];

    protected $casts = [
        'tanggal_kunjungan' => 'date',
    ];

    public function scopeToday(Builder $query): Builder
    {
        return $query->whereDate('tanggal_kunjungan', Carbon::today());
    }

    public function scopeThisWeek(Builder $query): Builder
    {
        return $query->whereBetween('tanggal_kunjungan', [
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek(),
        ]);
    }

    public function scopeThisMonth(Builder $query): Builder
    {
        return $query->whereMonth('tanggal_kunjungan', Carbon::now()->month)
            ->whereYear('tanggal_kunjungan', Carbon::now()->year);
    }
}
