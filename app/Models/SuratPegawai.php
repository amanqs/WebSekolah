<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratPegawai extends Model
{
    use HasFactory;

    protected $table = 'surat_pegawai';

    protected $fillable = [
        'nama',
        'nip',
        'pangkat_golongan',
        'jabatan',
        'instansi',
        'is_penandatangan',
    ];

    protected $casts = [
        'is_penandatangan' => 'boolean',
    ];
}
