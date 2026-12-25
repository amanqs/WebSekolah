<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('surat_pegawai')) {
            Schema::create('surat_pegawai', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->string('nip', 60)->nullable();
                $table->string('pangkat_golongan', 120)->nullable();
                $table->string('jabatan', 150)->default('Guru');
                $table->string('instansi', 200)->default('SLB Negeri Grobogan');
                $table->boolean('is_penandatangan')->default(false);
                $table->timestamps();
            });

            DB::table('surat_pegawai')->insert([
                [
                    'nama' => 'Sudarni, S.Pd.',
                    'nip' => '197303262007012008',
                    'pangkat_golongan' => 'Pembina / IV a',
                    'jabatan' => 'Kepala Sekolah',
                    'instansi' => 'SLB Negeri Grobogan',
                    'is_penandatangan' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'nama' => 'Anna Huriyyatul Magfiroh, S.Pd.',
                    'nip' => '198406122023212018',
                    'pangkat_golongan' => 'Penata Muda / III a',
                    'jabatan' => 'Guru',
                    'instansi' => 'SLB Negeri Grobogan',
                    'is_penandatangan' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'nama' => 'Erlinna Wijayanti, S.Pd.',
                    'nip' => '199004122020122008',
                    'pangkat_golongan' => 'Penata Muda Tingkat I / III b',
                    'jabatan' => 'Guru',
                    'instansi' => 'SLB Negeri Grobogan',
                    'is_penandatangan' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        if (!Schema::hasTable('surat_presets')) {
            Schema::create('surat_presets', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->string('mode', 20)->default('both');
                $table->text('dasar')->nullable();
                $table->text('maksud')->nullable();
                $table->string('tempat_tujuan')->nullable();
                $table->string('alat_angkut', 120)->default('Travel');
                $table->string('anggaran_akun', 100)->default('5.2.2.15.01');
                $table->timestamps();
            });

            DB::table('surat_presets')->insert([
                [
                    'nama' => 'Aktivasi PIP (Bank)',
                    'mode' => 'spt',
                    'dasar' => 'PIP.',
                    'maksud' => 'Aktivasi PIP',
                    'tempat_tujuan' => 'BNI Purwodadi',
                    'alat_angkut' => 'Kendaraan Pribadi',
                    'anggaran_akun' => '5.2.2.15.01',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'nama' => 'Rapat Koordinasi Dinas',
                    'mode' => 'both',
                    'dasar' => 'Surat Undangan Dinas Pendidikan Provinsi Jawa Tengah',
                    'maksud' => 'mengikuti kegiatan rapat koordinasi',
                    'tempat_tujuan' => 'Dinas Pendidikan dan Kebudayaan Provinsi Jawa Tengah',
                    'alat_angkut' => 'Travel',
                    'anggaran_akun' => '5.2.2.15.01',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'nama' => 'Pendampingan RGTK / Kinerja',
                    'mode' => 'both',
                    'dasar' => 'Surat Undangan Pendampingan Penetapan Predikat Kinerja Pegawai',
                    'maksud' => 'mengikuti kegiatan pendampingan penetapan predikat kinerja pegawai di RGTK',
                    'tempat_tujuan' => 'Solo',
                    'alat_angkut' => 'Travel',
                    'anggaran_akun' => '5.2.2.15.01',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        if (!Schema::hasTable('surat_pengaturan')) {
            Schema::create('surat_pengaturan', function (Blueprint $table) {
                $table->id();
                $table->string('nama_sekolah');
                $table->string('nama_singkat');
                $table->string('kota_penetapan');
                $table->string('kode_spt', 60);
                $table->string('kode_sppd', 60);
                $table->unsignedInteger('nomor_urut_spt')->default(311);
                $table->unsignedInteger('nomor_urut_sppd')->default(309);
                $table->string('jabatan_penandatangan');
                $table->string('nama_penandatangan');
                $table->string('nip_penandatangan', 60);
                $table->string('ppk_jabatan');
                $table->string('jabatan_pa_kpa');
                $table->string('anggaran_instansi')->nullable();
                $table->string('anggaran_akun', 100)->nullable();
                $table->string('alat_angkut_default', 120)->nullable();
                $table->text('penutup_spt')->nullable();
                $table->timestamps();
            });

            DB::table('surat_pengaturan')->insert([
                'nama_sekolah' => 'SLB Negeri Grobogan',
                'nama_singkat' => 'SLBN Grobogan',
                'kota_penetapan' => 'Grobogan',
                'kode_spt' => '800.1.11.1',
                'kode_sppd' => '000.1.3.3',
                'nomor_urut_spt' => 311,
                'nomor_urut_sppd' => 309,
                'jabatan_penandatangan' => 'Kepala SLB Negeri Grobogan',
                'nama_penandatangan' => 'Sudarni, S.Pd.',
                'nip_penandatangan' => '197303262007012008',
                'ppk_jabatan' => 'Kepala Sekolah',
                'jabatan_pa_kpa' => 'Pengguna Anggaran/Kuasa Pengguna Anggaran',
                'anggaran_instansi' => 'SLB Negeri Grobogan',
                'anggaran_akun' => '5.2.2.15.01',
                'alat_angkut_default' => 'Travel',
                'penutup_spt' => 'Demikian surat tugas ini dibuat agar dilaksanakan dengan sebaik – baiknya dan penuh tanggung jawab.',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        if (!Schema::hasTable('surat_riwayat')) {
            Schema::create('surat_riwayat', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('mode', 20)->default('both');
                $table->string('nomor_spt')->nullable();
                $table->string('nomor_sppd')->nullable();
                $table->text('maksud')->nullable();
                $table->string('tempat_tujuan')->nullable();
                $table->date('tanggal_mulai')->nullable();
                $table->date('tanggal_selesai')->nullable();
                $table->text('pegawai_ringkas')->nullable();
                $table->json('files')->nullable();
                $table->json('payload')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_riwayat');
        Schema::dropIfExists('surat_pengaturan');
        Schema::dropIfExists('surat_presets');
        Schema::dropIfExists('surat_pegawai');
    }
};
