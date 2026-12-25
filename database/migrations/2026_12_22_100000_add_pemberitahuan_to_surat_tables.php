<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('surat_pengaturan')) {
            Schema::table('surat_pengaturan', function (Blueprint $table) {
                if (!Schema::hasColumn('surat_pengaturan', 'kode_pemberitahuan')) {
                    $table->string('kode_pemberitahuan', 60)->default('400.3.5')->after('kode_sppd');
                }
                if (!Schema::hasColumn('surat_pengaturan', 'nomor_urut_pemberitahuan')) {
                    $table->unsignedInteger('nomor_urut_pemberitahuan')->default(1)->after('nomor_urut_sppd');
                }
                if (!Schema::hasColumn('surat_pengaturan', 'penutup_pemberitahuan')) {
                    $table->text('penutup_pemberitahuan')->nullable()->after('penutup_spt');
                }
            });

            DB::table('surat_pengaturan')->whereNull('penutup_pemberitahuan')->update([
                'penutup_pemberitahuan' => 'Demikian pemberitahuan ini kami sampaikan. Atas perhatian dan kerja sama Bapak/Ibu kami ucapkan terima kasih.',
            ]);
        }

        if (Schema::hasTable('surat_presets')) {
            Schema::table('surat_presets', function (Blueprint $table) {
                if (!Schema::hasColumn('surat_presets', 'extra')) {
                    $table->json('extra')->nullable()->after('anggaran_akun');
                }
            });

            $hasPemberitahuanPreset = DB::table('surat_presets')->where('mode', 'pemberitahuan')->exists();
            if (!$hasPemberitahuanPreset) {
                DB::table('surat_presets')->insert([
                    [
                        'nama' => 'Pemberitahuan Libur / Rapor',
                        'mode' => 'pemberitahuan',
                        'dasar' => 'Penting',
                        'maksud' => 'Pemberitahuan Penerimaan Rapor & Libur Semester',
                        'tempat_tujuan' => 'SLB Negeri Grobogan',
                        'alat_angkut' => '-',
                        'anggaran_akun' => '-',
                        'extra' => json_encode([
                            'sifat' => 'Penting',
                            'lampiran' => '-',
                            'kepada' => "Bapak/Ibu Orang Tua/Wali Peserta Didik\nSLB Negeri Grobogan",
                            'di_tempat' => 'Tempat',
                            'salam_pembuka' => 'Dengan hormat,',
                            'isi_surat' => "Berdasarkan Kalender Pendidikan Tahun Ajaran berjalan, bersama ini kami beritahukan kepada Bapak/Ibu Orang Tua/Wali Peserta Didik bahwa kegiatan penyerahan buku laporan hasil belajar (rapor) akan dilaksanakan pada:\nSilakan hadir tepat waktu dengan memperhatikan jadwal masing-masing kelas.",
                            'waktu_pelaksanaan' => '08.00 WIB - Selesai',
                            'rincian_keterangan' => 'Pengambilan Buku Rapor Semester',
                            'tembusan' => '',
                        ]),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                    [
                        'nama' => 'Pemberitahuan Rapat Wali Murid',
                        'mode' => 'pemberitahuan',
                        'dasar' => 'Penting',
                        'maksud' => 'Pemberitahuan Rapat Koordinasi Orang Tua / Wali Murid',
                        'tempat_tujuan' => 'Aula SLB Negeri Grobogan',
                        'alat_angkut' => '-',
                        'anggaran_akun' => '-',
                        'extra' => json_encode([
                            'sifat' => 'Penting',
                            'lampiran' => '-',
                            'kepada' => "Bapak/Ibu Orang Tua/Wali Peserta Didik\ndan Pengurus Komite Sekolah",
                            'di_tempat' => 'Tempat',
                            'salam_pembuka' => 'Dengan hormat,',
                            'isi_surat' => "Sehubungan dengan penyampaian program kegiatan pembelajaran dan pembinaan peserta didik semester berjalan, kami mengundang dan memberitahukan kepada Bapak/Ibu untuk hadir pada kegiatan rapat koordinasi pada:",
                            'waktu_pelaksanaan' => '09.00 WIB - 11.30 WIB',
                            'rincian_keterangan' => 'Rapat Koordinasi Program Sekolah & Wali Murid',
                            'tembusan' => "Komite Sekolah SLB Negeri Grobogan\nArsip",
                        ]),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                ]);
            }
        }

        if (Schema::hasTable('surat_riwayat')) {
            Schema::table('surat_riwayat', function (Blueprint $table) {
                if (!Schema::hasColumn('surat_riwayat', 'nomor_pemberitahuan')) {
                    $table->string('nomor_pemberitahuan')->nullable()->after('nomor_sppd');
                }
                if (!Schema::hasColumn('surat_riwayat', 'hal')) {
                    $table->string('hal')->nullable()->after('maksud');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('surat_riwayat')) {
            Schema::table('surat_riwayat', function (Blueprint $table) {
                foreach (['nomor_pemberitahuan', 'hal'] as $col) {
                    if (Schema::hasColumn('surat_riwayat', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('surat_presets')) {
            Schema::table('surat_presets', function (Blueprint $table) {
                if (Schema::hasColumn('surat_presets', 'extra')) {
                    $table->dropColumn('extra');
                }
            });
        }

        if (Schema::hasTable('surat_pengaturan')) {
            Schema::table('surat_pengaturan', function (Blueprint $table) {
                foreach (['kode_pemberitahuan', 'nomor_urut_pemberitahuan', 'penutup_pemberitahuan'] as $col) {
                    if (Schema::hasColumn('surat_pengaturan', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
