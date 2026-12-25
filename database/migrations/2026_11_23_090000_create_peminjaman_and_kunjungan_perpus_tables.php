<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Add library catalog & inventory columns to buku_non_teks if not existing
        if (Schema::hasTable('buku_non_teks')) {
            Schema::table('buku_non_teks', function (Blueprint $table) {
                if (!Schema::hasColumn('buku_non_teks', 'kode_buku')) {
                    $table->string('kode_buku', 50)->nullable()->after('slug');
                }
                if (!Schema::hasColumn('buku_non_teks', 'stok')) {
                    $table->unsignedInteger('stok')->default(1)->after('download_count');
                }
                if (!Schema::hasColumn('buku_non_teks', 'stok_tersedia')) {
                    $table->unsignedInteger('stok_tersedia')->default(1)->after('stok');
                }
                if (!Schema::hasColumn('buku_non_teks', 'lokasi_rak')) {
                    $table->string('lokasi_rak', 100)->nullable()->after('stok_tersedia');
                }
            });
        }

        // 2. Table peminjaman_bukus (Sirkulasi & Peminjaman Buku)
        if (!Schema::hasTable('peminjaman_bukus')) {
            Schema::create('peminjaman_bukus', function (Blueprint $table) {
                $table->id();
                $table->string('kode_transaksi', 50)->unique();
                $table->foreignId('buku_id')->nullable()->constrained('buku_non_teks')->nullOnDelete();
                $table->string('judul_buku');
                $table->string('nama_peminjam');
                $table->string('nomor_identitas', 50)->nullable(); // NISN / NIP / NIK
                $table->string('jenis_peminjam', 30)->default('Siswa'); // Siswa, Guru, Tenaga Kependidikan, Umum
                $table->string('kelas_jurusan', 100)->nullable(); // e.g. Kelas 8 SMPLB, Guru Kelas
                $table->string('no_telepon', 30)->nullable();
                $table->date('tanggal_pinjam');
                $table->date('tanggal_jatuh_tempo');
                $table->date('tanggal_kembali')->nullable();
                $table->string('status', 30)->default('dipinjam'); // dipinjam, dikembalikan, terlambat, hilang
                $table->unsignedInteger('denda')->default(0);
                $table->text('catatan')->nullable();
                $table->string('petugas')->nullable();
                $table->timestamps();
            });
        }

        // 3. Table kunjungan_perpus (Buku Tamu Presensi Pengunjung Perpustakaan)
        if (!Schema::hasTable('kunjungan_perpus')) {
            Schema::create('kunjungan_perpus', function (Blueprint $table) {
                $table->id();
                $table->date('tanggal_kunjungan');
                $table->time('waktu_kunjungan');
                $table->string('nama_pengunjung');
                $table->string('nomor_identitas', 50)->nullable(); // NISN / NIP
                $table->string('jenis_pengunjung', 30)->default('Siswa'); // Siswa, Guru, Tenaga Kependidikan, Orang Tua / Wali, Umum
                $table->string('kelas_instansi', 100)->nullable();
                $table->string('tujuan_kunjungan', 100)->default('Membaca Buku');
                $table->text('keperluan')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('kunjungan_perpus');
        Schema::dropIfExists('peminjaman_bukus');

        if (Schema::hasTable('buku_non_teks')) {
            Schema::table('buku_non_teks', function (Blueprint $table) {
                $cols = ['kode_buku', 'stok', 'stok_tersedia', 'lokasi_rak'];
                foreach ($cols as $c) {
                    if (Schema::hasColumn('buku_non_teks', $c)) {
                        $table->dropColumn($c);
                    }
                }
            });
        }
    }
};
