<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratPreset extends Model
{
    use HasFactory;

    protected $table = 'surat_presets';

    protected $fillable = [
        'nama',
        'mode',
        'dasar',
        'maksud',
        'tempat_tujuan',
        'alat_angkut',
        'anggaran_akun',
        'extra',
    ];

    protected $casts = [
        'extra' => 'array',
    ];
}
