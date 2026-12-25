<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuratNomor extends Model
{
    use HasFactory;

    protected $table = 'surat_nomors';

    protected $fillable = [
        'jenis',
        'kode_klasifikasi',
        'nomor_urut',
        'tahun',
        'nomor_lengkap',
        'tanggal_surat',
        'is_used',
        'keterangan',
        'sumber',
        'surat_riwayat_id',
        'user_id',
        'used_at',
    ];

    protected $casts = [
        'is_used' => 'boolean',
        'nomor_urut' => 'integer',
        'tahun' => 'integer',
        'tanggal_surat' => 'date:Y-m-d',
        'used_at' => 'datetime',
    ];

    public function riwayat(): BelongsTo
    {
        return $this->belongsTo(SuratRiwayat::class, 'surat_riwayat_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
