<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuratRiwayat extends Model
{
    use HasFactory;

    protected $table = 'surat_riwayat';

    protected $fillable = [
        'user_id',
        'mode',
        'nomor_spt',
        'nomor_sppd',
        'nomor_pemberitahuan',
        'hal',
        'maksud',
        'tempat_tujuan',
        'tanggal_mulai',
        'tanggal_selesai',
        'pegawai_ringkas',
        'files',
        'payload',
    ];

    protected $casts = [
        'files' => 'array',
        'payload' => 'array',
        'tanggal_mulai' => 'date:Y-m-d',
        'tanggal_selesai' => 'date:Y-m-d',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
