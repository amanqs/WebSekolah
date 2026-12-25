<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('surat_nomors')) {
            Schema::create('surat_nomors', function (Blueprint $table) {
                $table->id();
                $table->string('jenis', 20); // SPT, SPPD
                $table->string('kode_klasifikasi', 60);
                $table->unsignedInteger('nomor_urut');
                $table->unsignedSmallInteger('tahun');
                $table->string('nomor_lengkap', 120);
                $table->date('tanggal_surat');
                $table->boolean('is_used')->default(true);
                $table->text('keterangan')->nullable();
                $table->string('sumber', 30)->default('otomatis'); // otomatis, manual
                $table->foreignId('surat_riwayat_id')->nullable()->constrained('surat_riwayat')->nullOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('used_at')->nullable();
                $table->timestamps();

                $table->index(['jenis', 'tahun', 'nomor_urut']);
                $table->index(['jenis', 'is_used']);
            });

            // Seed baseline last-used reference numbers if pengaturan already exists
            $pengaturan = DB::table('surat_pengaturan')->first();
            if ($pengaturan) {
                $now = now();
                $romawi = ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
                $rom = $romawi[(int) date('n')] ?? 'XII';
                $tahun = (int) date('Y');
                $rowsToInsert = [];

                if ((int) $pengaturan->nomor_urut_spt > 1) {
                    $lastSpt = (int) $pengaturan->nomor_urut_spt - 1;
                    $rowsToInsert[] = [
                        'jenis' => 'SPT',
                        'kode_klasifikasi' => $pengaturan->kode_spt,
                        'nomor_urut' => $lastSpt,
                        'tahun' => $tahun,
                        'nomor_lengkap' => "{$pengaturan->kode_spt}/{$lastSpt}/{$rom}/{$tahun}",
                        'tanggal_surat' => date('Y-m-d'),
                        'is_used' => true,
                        'keterangan' => 'Nomor SPT terakhir sebelum integrasi manajemen nomor web',
                        'sumber' => 'manual',
                        'surat_riwayat_id' => null,
                        'user_id' => null,
                        'used_at' => $now,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                if ((int) $pengaturan->nomor_urut_sppd > 1) {
                    $lastSppd = (int) $pengaturan->nomor_urut_sppd - 1;
                    $rowsToInsert[] = [
                        'jenis' => 'SPPD',
                        'kode_klasifikasi' => $pengaturan->kode_sppd,
                        'nomor_urut' => $lastSppd,
                        'tahun' => $tahun,
                        'nomor_lengkap' => "{$pengaturan->kode_sppd}/{$lastSppd}/{$rom}/{$tahun}",
                        'tanggal_surat' => date('Y-m-d'),
                        'is_used' => true,
                        'keterangan' => 'Nomor SPPD terakhir sebelum integrasi manajemen nomor web',
                        'sumber' => 'manual',
                        'surat_riwayat_id' => null,
                        'user_id' => null,
                        'used_at' => $now,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                if (!empty($rowsToInsert)) {
                    DB::table('surat_nomors')->insert($rowsToInsert);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_nomors');
    }
};
