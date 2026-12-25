<?php

namespace Tests\Feature;

use App\Models\SuratNomor;
use App\Models\SuratPegawai;
use App\Models\SuratPengaturan;
use App\Models\SuratPreset;
use App\Models\SuratRiwayat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Spatie\Permission\Models\Role;
use Tests\TestCase;
use ZipArchive;

class SuratGeneratorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'Admin Web', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'Admin PPDB', 'guard_name' => 'web']);
    }

    public function test_guest_is_redirected_to_admin_login_when_visiting_surat(): void
    {
        $response = $this->get('/surat');
        $response->assertRedirect('/admin/login');

        $apiResponse = $this->getJson('/surat/api/init');
        $apiResponse->assertStatus(401);
    }

    public function test_admin_ppdb_cannot_access_surat(): void
    {
        $ppdbUser = User::create([
            'name' => 'Admin PPDB',
            'email' => 'ppdb_test@sekolah.sch.id',
            'password' => bcrypt('password'),
        ]);
        $ppdbUser->assignRole('Admin PPDB');

        $response = $this->actingAs($ppdbUser)->get('/surat');
        $response->assertStatus(403);
    }

    public function test_admin_web_and_super_admin_can_access_surat_and_full_workflow(): void
    {
        $admin = User::create([
            'name' => 'Admin Web',
            'email' => 'adminweb_test@sekolah.sch.id',
            'password' => bcrypt('password'),
        ]);
        $admin->assignRole('Admin Web');

        $this->actingAs($admin);

        // 1. Page renders in Bahasa Indonesia with school theme & Manajemen Nomor Surat modal
        $pageRes = $this->get('/surat');
        $pageRes->assertStatus(200);
        $pageRes->assertSee('Generator Surat Tugas');
        $pageRes->assertSee('Manajemen Nomor Surat');
        $pageRes->assertSee('Apakah kamu yakin membatalkan penggunaan nomor surat ini?');
        $pageRes->assertSee('Nomor SPT Terakhir Digunakan');

        // 2. Init endpoint returns seeded data & nomor state
        $initRes = $this->getJson('/surat/api/init');
        $initRes->assertStatus(200)
            ->assertJsonStructure(['pegawai', 'pengaturan', 'riwayat', 'presets', 'today', 'suggested_numbers', 'nomor_list', 'last_used', 'reusable_numbers']);
        $this->assertGreaterThanOrEqual(3, count($initRes->json('pegawai')));

        // 3. Pegawai CRUD + CSV export & import
        $addPg = $this->postJson('/surat/api/pegawai', [
            'nama' => 'Budi Santoso, S.Pd.',
            'nip' => '198801012015011001',
            'pangkat_golongan' => 'Penata / III c',
            'jabatan' => 'Guru',
            'instansi' => 'SLB Negeri Grobogan',
            'is_penandatangan' => false,
        ]);
        $addPg->assertStatus(200);
        $pgId = $addPg->json('item.id');

        $this->putJson("/surat/api/pegawai/{$pgId}", [
            'nama' => 'Budi Santoso, M.Pd.',
            'nip' => '198801012015011001',
            'pangkat_golongan' => 'Penata Tk. I / III d',
            'jabatan' => 'Wakil Kepala Sekolah',
            'instansi' => 'SLB Negeri Grobogan',
            'is_penandatangan' => true,
        ])->assertStatus(200);

        $csvRes = $this->get('/surat/api/pegawai/export');
        $csvRes->assertStatus(200);

        $importRes = $this->postJson('/surat/api/pegawai/import', [
            'csv_text' => "nama;nip;pangkat_golongan;jabatan;instansi;is_penandatangan\nSiti Aminah, S.Pd.;199202022020122002;Penata Muda / III a;Guru;SLB Negeri Grobogan;0",
        ]);
        $importRes->assertStatus(200)->assertJsonPath('added', 1);

        // 4. Preset create & delete
        $preRes = $this->postJson('/surat/api/presets', [
            'nama' => 'Workshop Inklusi',
            'mode' => 'both',
            'dasar' => 'Undangan Dinas',
            'maksud' => 'mengikuti workshop pendidikan inklusif',
            'tempat_tujuan' => 'Semarang',
            'alat_angkut' => 'Travel',
            'anggaran_akun' => '5.2.2.15.01',
        ]);
        $preRes->assertStatus(200);
        $presetId = $preRes->json('item.id');
        $this->deleteJson("/surat/api/presets/{$presetId}")->assertStatus(200);

        // 5. Generate SPT + SPPD (2 pegawai, mode per_pegawai)
        $pengaturanBefore = SuratPengaturan::current();
        $oldUrutSpt = $pengaturanBefore->nomor_urut_spt;
        $oldUrutSppd = $pengaturanBefore->nomor_urut_sppd;

        $genRes = $this->postJson('/surat/api/generate', [
            'mode' => 'both',
            'sppd_mode' => 'per_pegawai',
            'auto_increment' => true,
            'cantumkan_spt_di_sppd' => true,
            'nomor_spt' => "800.1.11.1/{$oldUrutSpt}/XII/2026",
            'nomor_sppd' => "000.1.3.3/{$oldUrutSppd}/XII/2026",
            'dasar' => 'Undangan Uji Coba Sistem',
            'maksud' => 'mengikuti kegiatan rapat koordinasi SLB',
            'tempat_tujuan' => 'Dinas Pendidikan Provinsi Jawa Tengah',
            'tempat_berangkat' => 'SLB Negeri Grobogan',
            'tempat_kedudukan_singkat' => 'SLBN Grobogan',
            'tanggal_surat' => '2026-12-09',
            'tanggal_mulai' => '2026-12-10',
            'tanggal_selesai' => '2026-12-11',
            'alat_angkut' => 'Travel',
            'anggaran_instansi' => 'SLB Negeri Grobogan',
            'anggaran_akun' => '5.2.2.15.01',
            'kota_penetapan' => 'Grobogan',
            'jabatan_penandatangan' => 'Kepala SLB Negeri Grobogan',
            'nama_penandatangan' => 'Sudarni, S.Pd.',
            'nip_penandatangan' => '197303262007012008',
            'ppk_jabatan' => 'Kepala Sekolah',
            'pegawai' => [
                [
                    'nama' => 'Anna Huriyyatul Magfiroh, S.Pd.',
                    'nip' => '198406122023212018',
                    'pangkat_golongan' => 'Penata Muda / III a',
                    'jabatan' => 'Guru',
                    'instansi' => 'SLB Negeri Grobogan',
                ],
                [
                    'nama' => 'Erlinna Wijayanti, S.Pd.',
                    'nip' => '199004122020122008',
                    'pangkat_golongan' => 'Penata Muda Tingkat I / III b',
                    'jabatan' => 'Guru',
                    'instansi' => 'SLB Negeri Grobogan',
                ],
            ],
        ]);

        $genRes->assertStatus(200)
            ->assertJsonPath('status', 'ok');

        $files = $genRes->json('files');
        $this->assertCount(3, $files); // 1 SPT + 2 SPPD

        // Verify auto increment
        $pengaturanAfter = SuratPengaturan::current();
        $this->assertEquals($oldUrutSpt + 1, $pengaturanAfter->nomor_urut_spt);
        $this->assertEquals($oldUrutSppd + 2, $pengaturanAfter->nomor_urut_sppd);

        // Verify DOCX integrity and download endpoints
        foreach ($files as $idx => $file) {
            $path = storage_path('app/surat/output/' . $file['filename']);
            $this->assertFileExists($path);

            $zip = new ZipArchive();
            $this->assertTrue($zip->open($path) === true);
            $xml = $zip->getFromName('word/document.xml');
            $zip->close();

            $this->assertIsString($xml);
            if ($file['jenis'] === 'SPT') {
                $this->assertStringContainsString('Anna Huriyyatul Magfiroh, S.Pd.', $xml);
                $this->assertStringContainsString('Erlinna Wijayanti, S.Pd.', $xml);
                $this->assertStringContainsString('Undangan Uji Coba Sistem', $xml);
            } else {
                $expectedName = $idx === 1 ? 'Anna Huriyyatul Magfiroh, S.Pd.' : 'Erlinna Wijayanti, S.Pd.';
                $this->assertStringContainsString($expectedName, $xml);
                $this->assertStringContainsString('Berdasarkan SPT Nomor', $xml);
            }

            $dl = $this->get('/surat/api/download/' . $file['filename']);
            $dl->assertStatus(200);
        }

        // Verify ZIP bundle endpoint
        $zipUrl = $genRes->json('zip_url');
        $this->assertNotEmpty($zipUrl);
        $zipRes = $this->get($zipUrl);
        $zipRes->assertStatus(200);

        // Cleanup history & generated test files
        $riwayatId = SuratRiwayat::latest('id')->first()->id;
        $this->deleteJson("/surat/api/riwayat/{$riwayatId}")->assertStatus(200);

        foreach ($files as $file) {
            $this->assertFileDoesNotExist(storage_path('app/surat/output/' . $file['filename']));
        }
    }

    public function test_manajemen_nomor_surat_integration_with_buat_surat(): void
    {
        $admin = User::create([
            'name' => 'TU Admin',
            'email' => 'tu_test@sekolah.sch.id',
            'password' => bcrypt('password'),
        ]);
        $admin->assignRole('Admin Web');
        $this->actingAs($admin);

        $pengaturan = SuratPengaturan::current();
        $firstSeq = $pengaturan->nomor_urut_spt; // 311

        // 1. TU manually books SPT #311
        $bookRes = $this->postJson('/surat/api/nomor', [
            'jenis' => 'SPT',
            'nomor_urut' => $firstSeq,
            'tanggal_surat' => date('Y-m-d'),
            'keterangan' => 'Dipakai TU untuk surat undangan komite',
            'is_used' => true,
        ]);
        $bookRes->assertStatus(200)
            ->assertJsonPath('last_used.SPT.nomor_urut', $firstSeq)
            ->assertJsonPath('suggested_numbers.seq_spt', $firstSeq + 1);

        $bookedNomorId = $bookRes->json('last_used.SPT.id');

        // Duplicate booking on active number fails cleanly
        $this->postJson('/surat/api/nomor', [
            'jenis' => 'SPT',
            'nomor_urut' => $firstSeq,
            'tanggal_surat' => date('Y-m-d'),
            'keterangan' => 'Double booking test',
            'is_used' => true,
        ])->assertStatus(422);

        // 2. Uncheck / Cancel #311 -> becomes reusable and auto-suggested again
        $cancelRes = $this->postJson("/surat/api/nomor/{$bookedNomorId}/toggle", [
            'is_used' => false,
        ]);
        $cancelRes->assertStatus(200)
            ->assertJsonPath('suggested_numbers.seq_spt', $firstSeq);
        $this->assertCount(1, $cancelRes->json('reusable_numbers.SPT'));

        // 3. Edit keterangan on the number
        $this->putJson("/surat/api/nomor/{$bookedNomorId}", [
            'keterangan' => 'Dibatalkan karena acara ditunda',
        ])->assertStatus(200);

        // 4. Generate SPT using the auto-suggested cancelled number (#311) without manual typing
        $genRes = $this->postJson('/surat/api/generate', [
            'mode' => 'spt',
            'auto_increment' => true,
            'tanggal_surat' => date('Y-m-d'),
            'tanggal_mulai' => date('Y-m-d'),
            'tanggal_selesai' => date('Y-m-d'),
            'maksud' => 'Rapat Evaluasi Semester',
            'tempat_tujuan' => 'Aula Sekolah',
            'pegawai' => [
                ['nama' => 'Anna Huriyyatul Magfiroh, S.Pd.', 'nip' => '198406122023212018', 'jabatan' => 'Guru'],
            ],
        ]);
        $genRes->assertStatus(200)
            ->assertJsonPath('last_used.SPT.nomor_urut', $firstSeq)
            ->assertJsonPath('suggested_numbers.seq_spt', $firstSeq + 1);

        $reusedRecord = SuratNomor::find($bookedNomorId);
        $this->assertTrue($reusedRecord->is_used);
        $this->assertEquals('otomatis', $reusedRecord->sumber);
        $this->assertStringContainsString('Rapat Evaluasi Semester', $reusedRecord->keterangan);

        // Cleanup generated file
        foreach ($genRes->json('files') as $f) {
            @unlink(storage_path('app/surat/output/' . $f['filename']));
        }
    }

    public function test_sertakan_ttd_embeds_signature_into_docx_when_checked(): void
    {
        $admin = User::create([
            'name' => 'Admin TTD Test',
            'email' => 'ttd_test@sekolah.sch.id',
            'password' => bcrypt('password'),
        ]);
        $admin->assignRole('Admin Web');
        $this->actingAs($admin);

        $res = $this->postJson('/surat/api/generate', [
            'mode' => 'both',
            'auto_increment' => false,
            'sertakan_ttd' => true,
            'tanggal_surat' => date('Y-m-d'),
            'tanggal_mulai' => date('Y-m-d'),
            'tanggal_selesai' => date('Y-m-d'),
            'maksud' => 'Uji Tanda Tangan Scan',
            'tempat_tujuan' => 'Semarang',
            'pegawai' => [
                ['nama' => 'Anna Huriyyatul Magfiroh, S.Pd.', 'nip' => '198406122023212018', 'jabatan' => 'Guru'],
            ],
        ]);

        $res->assertStatus(200);
        $files = $res->json('files');
        $this->assertCount(2, $files);

        foreach ($files as $f) {
            $path = storage_path('app/surat/output/' . $f['filename']);
            $zip = new ZipArchive();
            $this->assertTrue($zip->open($path) === true);

            $media = $zip->getFromName('word/media/ttd_kepsek.png');
            $rels = $zip->getFromName('word/_rels/document.xml.rels');
            $docXml = $zip->getFromName('word/document.xml');
            $zip->close();

            $this->assertNotFalse($media);
            $this->assertStringContainsString('rIdTtdKepsek', $rels);
            $this->assertStringContainsString('r:embed="rIdTtdKepsek"', $docXml);
            $this->assertStringContainsString('TtdKepsek_', $docXml);

            @unlink($path);
        }
    }

    public function test_surat_pemberitahuan_full_workflow_nomor_integration_and_optional_sections(): void
    {
        $admin = User::create([
            'name' => 'Admin Pemberitahuan',
            'email' => 'pmb_test@sekolah.sch.id',
            'password' => bcrypt('password'),
        ]);
        $admin->assignRole('Admin Web');
        $this->actingAs($admin);

        // 1. UI shows Pemberitahuan mode, stats card, and init returns 2 seeded Pemberitahuan presets
        $page = $this->get('/surat');
        $page->assertStatus(200)
            ->assertSee('Nomor Pemberitahuan Terakhir')
            ->assertSee('Pemberitahuan');

        $initRes = $this->getJson('/surat/api/init');
        $initRes->assertStatus(200)
            ->assertJsonPath('pengaturan.kode_pemberitahuan', '400.3.5')
            ->assertJsonPath('suggested_numbers.seq_pemberitahuan', 1);

        $pmbPresets = collect($initRes->json('presets'))->where('mode', 'pemberitahuan');
        $this->assertCount(2, $pmbPresets);

        // 2. Book & cancel PEMBERITAHUAN #1 -> verify reuse on generate
        $bookRes = $this->postJson('/surat/api/nomor', [
            'jenis' => 'PEMBERITAHUAN',
            'nomor_urut' => 1,
            'tanggal_surat' => '2026-12-22',
            'keterangan' => 'Booking awal TU',
            'is_used' => true,
        ]);
        $bookRes->assertStatus(200)
            ->assertJsonPath('last_used.PEMBERITAHUAN.nomor_urut', 1)
            ->assertJsonPath('suggested_numbers.seq_pemberitahuan', 2);

        $nomorId = $bookRes->json('last_used.PEMBERITAHUAN.id');
        $this->postJson("/surat/api/nomor/{$nomorId}/toggle", ['is_used' => false])
            ->assertStatus(200)
            ->assertJsonPath('suggested_numbers.seq_pemberitahuan', 1);

        // 3. Save custom Pemberitahuan preset with extra payload + update Pengaturan
        $preRes = $this->postJson('/surat/api/presets', [
            'nama' => 'Pemberitahuan Ekstra Uji',
            'mode' => 'pemberitahuan',
            'dasar' => 'Segera',
            'maksud' => 'Pemberitahuan Class Meeting',
            'tempat_tujuan' => 'Lapangan Sekolah',
            'extra' => [
                'sifat' => 'Segera',
                'lampiran' => '1 lembar',
                'kepada' => 'Wali Murid Kelas VII - XII',
                'di_tempat' => 'Tempat',
                'isi_surat' => 'Paragraf tester.',
            ],
        ]);
        $preRes->assertStatus(200)
            ->assertJsonPath('item.extra.lampiran', '1 lembar');

        $this->putJson('/surat/api/pengaturan', [
            'nama_sekolah' => 'SLB Negeri Grobogan',
            'nama_singkat' => 'SLBN Grobogan',
            'kota_penetapan' => 'Grobogan',
            'kode_spt' => '800.1.11.1',
            'kode_sppd' => '000.1.3.3',
            'kode_pemberitahuan' => '400.3.5',
            'nomor_urut_spt' => 311,
            'nomor_urut_sppd' => 309,
            'nomor_urut_pemberitahuan' => 1,
            'jabatan_penandatangan' => 'Kepala SLB Negeri Grobogan',
            'nama_penandatangan' => 'Sudarni, S.Pd.',
            'nip_penandatangan' => '197303262007012008',
            'ppk_jabatan' => 'Kepala Sekolah',
            'jabatan_pa_kpa' => 'Pengguna Anggaran/Kuasa Pengguna Anggaran',
            'penutup_pemberitahuan' => 'Demikian pemberitahuan uji ini disampaikan.',
        ])->assertStatus(200);

        // 4. Generate Pemberitahuan WITHOUT pegawai, WITH schedule + tembusan + scan TTD
        $genFull = $this->postJson('/surat/api/generate', [
            'mode' => 'pemberitahuan',
            'auto_increment' => true,
            'sertakan_ttd' => true,
            'tanggal_surat' => '2026-12-22',
            'kota_penetapan' => 'Grobogan',
            'sifat' => 'Penting',
            'lampiran' => '1 (satu) berkas',
            'hal' => 'Pemberitahuan Pembagian Rapor Semester Ganjil',
            'kepada' => "Bapak/Ibu Orang Tua/Wali Peserta Didik\nSLB Negeri Grobogan",
            'di_tempat' => 'Purwodadi',
            'salam_pembuka' => 'Dengan hormat,',
            'isi_surat' => "Sehubungan dengan berakhirnya kegiatan semester ganjil, kami mengundang kehadiran Bapak/Ibu.\nMohon hadir sesuai jadwal di bawah ini.",
            'hari_tanggal_pemberitahuan' => 'Sabtu, 26 Desember 2026',
            'waktu_pelaksanaan' => '08.00 WIB - Selesai',
            'tempat_tujuan' => 'Aula SLB Negeri Grobogan',
            'rincian_keterangan' => 'Pengambilan Buku Rapor',
            'tembusan' => "Komite Sekolah SLB Negeri Grobogan\nArsip",
            'pegawai' => [],
        ]);

        $genFull->assertStatus(200)
            ->assertJsonPath('last_used.PEMBERITAHUAN.nomor_lengkap', '400.3.5/1/XII/2026')
            ->assertJsonPath('suggested_numbers.seq_pemberitahuan', 2);

        $fullFile = $genFull->json('files.0');
        $this->assertEquals('PEMBERITAHUAN', $fullFile['jenis']);
        $fullPath = storage_path('app/surat/output/' . $fullFile['filename']);
        $this->assertFileExists($fullPath);

        $zip1 = new ZipArchive();
        $this->assertTrue($zip1->open($fullPath) === true);
        $xml1 = $zip1->getFromName('word/document.xml');
        $rels1 = $zip1->getFromName('word/_rels/document.xml.rels');
        $media1 = $zip1->getFromName('word/media/ttd_kepsek.png');
        $zip1->close();

        $this->assertNotFalse($media1);
        $this->assertStringContainsString('rIdTtdKepsek', $rels1);
        $this->assertStringContainsString('400.3.5/1/XII/2026', $xml1);
        $this->assertStringContainsString('Grobogan, 22 Desember 2026', $xml1);
        $this->assertStringContainsString('1 (satu) berkas', $xml1);
        $this->assertStringContainsString('Pemberitahuan Pembagian Rapor Semester Ganjil', $xml1);
        $this->assertStringContainsString('Yth. Bapak/Ibu Orang Tua/Wali Peserta Didik', $xml1);
        $this->assertStringContainsString('di Purwodadi', $xml1);
        $this->assertStringContainsString('Mohon hadir sesuai jadwal di bawah ini.', $xml1);
        $this->assertStringContainsString('Sabtu, 26 Desember 2026', $xml1);
        $this->assertStringContainsString('08.00 WIB - Selesai', $xml1);
        $this->assertStringContainsString('Aula SLB Negeri Grobogan', $xml1);
        $this->assertStringContainsString('1. Komite Sekolah SLB Negeri Grobogan', $xml1);
        $this->assertStringContainsString('2. Arsip', $xml1);
        $this->assertStringContainsString('Demikian pemberitahuan uji ini disampaikan.', $xml1);
        $this->assertStringContainsString('TtdKepsek_910006', $xml1);

        @unlink($fullPath);

        // 5. Generate Pemberitahuan WITHOUT schedule, WITHOUT tembusan, WITHOUT TTD
        $genPlain = $this->postJson('/surat/api/generate', [
            'mode' => 'pemberitahuan',
            'auto_increment' => true,
            'sertakan_ttd' => false,
            'tanggal_surat' => '2026-12-22',
            'hal' => 'Pemberitahuan Libur Tahun Baru',
            'kepada' => 'Yth. Bapak/Ibu Wali Murid',
            'di_tempat' => 'Tempat',
            'isi_surat' => 'Diberitahukan bahwa kegiatan belajar mengajar diliburkan pada tanggal merah.',
            'hari_tanggal_pemberitahuan' => '',
            'waktu_pelaksanaan' => '',
            'tempat_tujuan' => '',
            'rincian_keterangan' => '',
            'tembusan' => '',
        ]);

        $genPlain->assertStatus(200)
            ->assertJsonPath('last_used.PEMBERITAHUAN.nomor_lengkap', '400.3.5/2/XII/2026')
            ->assertJsonPath('suggested_numbers.seq_pemberitahuan', 3);

        $plainFile = $genPlain->json('files.0');
        $plainPath = storage_path('app/surat/output/' . $plainFile['filename']);
        $zip2 = new ZipArchive();
        $this->assertTrue($zip2->open($plainPath) === true);
        $xml2 = $zip2->getFromName('word/document.xml');
        $media2 = $zip2->getFromName('word/media/ttd_kepsek.png');
        $zip2->close();

        $this->assertFalse($media2);
        $this->assertStringContainsString('400.3.5/2/XII/2026', $xml2);
        $this->assertStringContainsString('Pemberitahuan Libur Tahun Baru', $xml2);
        $this->assertStringNotContainsString('Hari / Tanggal', $xml2);
        $this->assertStringNotContainsString('Tembusan :', $xml2);
        $this->assertStringNotContainsString('rIdTtdKepsek', $xml2);

        // Verify download & history deletion cleanup
        $this->get('/surat/api/download/' . $plainFile['filename'])->assertStatus(200);
        $rwPlain = SuratRiwayat::latest('id')->first();
        $this->assertEquals('400.3.5/2/XII/2026', $rwPlain->nomor_pemberitahuan);
        $this->deleteJson("/surat/api/riwayat/{$rwPlain->id}")->assertStatus(200);
        $this->assertFileDoesNotExist($plainPath);
    }

    public function test_ai_endpoints_require_surat_admin_authorization(): void
    {
        $this->postJson('/surat/api/ai/test')->assertStatus(401);
        $this->postJson('/surat/api/ai/draft', ['target' => 'spt_sppd', 'prompt' => 'uji'])->assertStatus(401);
        $this->postJson('/surat/api/ai/refine', ['field' => 'maksud', 'text' => 'rapat'])->assertStatus(401);

        $ppdbUser = User::create([
            'name' => 'Admin PPDB AI',
            'email' => 'ppdb_ai@sekolah.sch.id',
            'password' => bcrypt('password'),
        ]);
        $ppdbUser->assignRole('Admin PPDB');

        $this->actingAs($ppdbUser)
            ->postJson('/surat/api/ai/draft', ['target' => 'spt_sppd', 'prompt' => 'uji'])
            ->assertStatus(403);
    }

    public function test_ai_settings_encrypts_key_and_gemini_tahap_1_2_endpoints(): void
    {
        $admin = User::create([
            'name' => 'Admin AI Surat',
            'email' => 'ai_admin@sekolah.sch.id',
            'password' => bcrypt('password'),
        ]);
        $admin->assignRole('Admin Web');
        $this->actingAs($admin);

        // 1. Verify UI renders Tahap 1 & 2 AI controls
        $this->get('/surat')
            ->assertStatus(200)
            ->assertSee('Asisten AI Pembuat SPT')
            ->assertSee('Asisten AI Surat Pemberitahuan')
            ->assertSee('Uji Koneksi AI');

        // 2. Save encrypted Gemini API key & confirm plaintext never leaks in responses or raw DB column
        $saveRes = $this->putJson('/surat/api/pengaturan', [
            'nama_sekolah' => 'SLB Negeri Grobogan',
            'nama_singkat' => 'SLBN Grobogan',
            'kota_penetapan' => 'Grobogan',
            'kode_spt' => '800.1.11.1',
            'kode_sppd' => '000.1.3.3',
            'kode_pemberitahuan' => '400.3.5',
            'nomor_urut_spt' => 311,
            'nomor_urut_sppd' => 309,
            'nomor_urut_pemberitahuan' => 1,
            'jabatan_penandatangan' => 'Kepala SLB Negeri Grobogan',
            'nama_penandatangan' => 'Sudarni, S.Pd.',
            'nip_penandatangan' => '197303262007012008',
            'ppk_jabatan' => 'Kepala Sekolah',
            'jabatan_pa_kpa' => 'Pengguna Anggaran/Kuasa Pengguna Anggaran',
            'ai_provider' => 'gemini',
            'ai_model' => 'gemini-2.5-flash',
            'ai_api_key' => 'AIzaSyTestSecretKey9876',
        ]);

        $saveRes->assertStatus(200)
            ->assertJsonPath('pengaturan.ai_provider', 'gemini')
            ->assertJsonPath('pengaturan.ai_model', 'gemini-2.5-flash')
            ->assertJsonPath('pengaturan.ai_configured', true)
            ->assertJsonPath('pengaturan.ai_source', 'database')
            ->assertJsonPath('pengaturan.ai_api_key_masked', 'AIza••••••••9876');

        $this->assertStringNotContainsString('AIzaSyTestSecretKey9876', $saveRes->getContent());

        $cfgRow = SuratPengaturan::current();
        $this->assertNotEquals('AIzaSyTestSecretKey9876', $cfgRow->getRawOriginal('ai_api_key'));
        $this->assertEquals('AIzaSyTestSecretKey9876', $cfgRow->decryptedDbAiApiKey());

        $initRes = $this->getJson('/surat/api/init');
        $initRes->assertStatus(200)->assertJsonPath('pengaturan.ai_configured', true);
        $this->assertStringNotContainsString('AIzaSyTestSecretKey9876', $initRes->getContent());

        // 3. Test AI Connection (verifies x-goog-api-key header + skips Gemini 2.5 thought parts)
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::sequence()
                ->push([
                    'candidates' => [[
                        'content' => [
                            'parts' => [
                                ['thought' => true, 'text' => 'thinking...'],
                                ['text' => json_encode(['ok' => true, 'pesan' => 'Koneksi Gemini Aktif'])],
                            ],
                        ],
                    ]],
                ], 200)
                ->push([
                    'candidates' => [[
                        'content' => [
                            'parts' => [[
                                'text' => json_encode([
                                    'mode' => 'both',
                                    'dasar' => 'Surat Undangan Kepala Dinas Pendidikan Nomor 421/100/2026 tanggal 20 Desember 2026',
                                    'maksud' => 'mengikuti rapat koordinasi pengelolaan dana BOS tahun anggaran berikutnya',
                                    'tempat_tujuan' => 'Dinas Pendidikan Provinsi Jawa Tengah Semarang',
                                    'tanggal_mulai' => '2026-12-23',
                                    'tanggal_selesai' => '2026-12-24',
                                    'alat_angkut' => 'Travel',
                                    'keterangan_lain' => '',
                                    'pegawai_ids' => [1, 99999],
                                    'sppd_mode' => 'per_pegawai',
                                    'catatan_ai' => 'Ekstraksi foto undangan selesai.',
                                ]),
                            ]],
                        ],
                    ]],
                ], 200)
                ->push([
                    'candidates' => [[
                        'content' => [
                            'parts' => [[
                                'text' => json_encode([
                                    'refined_text' => 'mengikuti kegiatan Rapat Koordinasi Pengelolaan Dana BOS Tahun Anggaran 2027',
                                    'catatan_ai' => 'Ejaan kapital dan diksi dinas telah dirapikan.',
                                ]),
                            ]],
                        ],
                    ]],
                ], 200)
                ->push([
                    'error' => ['message' => 'API key not valid'],
                ], 401),
        ]);

        $this->postJson('/surat/api/ai/test')
            ->assertStatus(200)
            ->assertJsonPath('provider', 'gemini')
            ->assertJsonPath('message', 'Koneksi Gemini Aktif');

        // 4. Tahap 2: Upload PNG invitation screenshot + generate structured SPT+SPPD draft
        $pngUpload = UploadedFile::fake()->image('undangan_dinas.png', 600, 800);
        $draftRes = $this->post('/surat/api/ai/draft', [
            'target' => 'spt_sppd',
            'prompt' => 'Tolong ekstrak surat undangan dinas terlampir untuk Kepala Sekolah',
            'current_date' => '2026-12-22',
            'attachment' => $pngUpload,
        ], ['Accept' => 'application/json']);

        $draftRes->assertStatus(200)
            ->assertJsonPath('draft.mode', 'both')
            ->assertJsonPath('draft.tempat_tujuan', 'Dinas Pendidikan Provinsi Jawa Tengah Semarang')
            ->assertJsonPath('draft.tanggal_mulai', '2026-12-23')
            ->assertJsonPath('draft.tanggal_selesai', '2026-12-24')
            ->assertJsonPath('draft.pegawai_ids', [1]);

        // 5. Tahap 1: Polish Bahasa Dinas
        $refineRes = $this->postJson('/surat/api/ai/refine', [
            'field' => 'maksud',
            'text' => 'ikut rakor bos 2027',
            'style' => 'baku',
        ]);
        $refineRes->assertStatus(200)
            ->assertJsonPath('refined_text', 'mengikuti kegiatan Rapat Koordinasi Pengelolaan Dana BOS Tahun Anggaran 2027');

        // 6. Verify 401 upstream AI key error maps cleanly to readable 422 Indonesian error
        $this->postJson('/surat/api/ai/test')
            ->assertStatus(422)
            ->assertJsonFragment(['detail' => 'API Key Google Gemini tidak valid atau tidak memiliki izin (401). Periksa kembali di Pengaturan AI. Detail: API key not valid']);

        Http::assertSent(function ($req) {
            return str_contains($req->url(), 'generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent')
                && $req->hasHeader('x-goog-api-key', 'AIzaSyTestSecretKey9876');
        });
    }

    public function test_ai_openai_compatible_pemberitahuan_pdf_guard_and_key_clearing(): void
    {
        $admin = User::create([
            'name' => 'Admin OpenAI Test',
            'email' => 'openai_admin@sekolah.sch.id',
            'password' => bcrypt('password'),
        ]);
        $admin->assignRole('Super Admin');
        $this->actingAs($admin);

        $this->putJson('/surat/api/pengaturan', [
            'nama_sekolah' => 'SLB Negeri Grobogan',
            'nama_singkat' => 'SLBN Grobogan',
            'kota_penetapan' => 'Grobogan',
            'kode_spt' => '800.1.11.1',
            'kode_sppd' => '000.1.3.3',
            'kode_pemberitahuan' => '400.3.5',
            'nomor_urut_spt' => 311,
            'nomor_urut_sppd' => 309,
            'nomor_urut_pemberitahuan' => 1,
            'jabatan_penandatangan' => 'Kepala SLB Negeri Grobogan',
            'nama_penandatangan' => 'Sudarni, S.Pd.',
            'nip_penandatangan' => '197303262007012008',
            'ppk_jabatan' => 'Kepala Sekolah',
            'jabatan_pa_kpa' => 'Pengguna Anggaran/Kuasa Pengguna Anggaran',
            'ai_provider' => 'openai_compatible',
            'ai_model' => 'llama-3.3-70b-versatile',
            'ai_base_url' => 'https://api.groq.com/openai/v1',
            'ai_api_key' => 'gsk_secret_token_4321',
        ])->assertStatus(200)
            ->assertJsonPath('pengaturan.ai_provider', 'openai_compatible')
            ->assertJsonPath('pengaturan.ai_api_key_masked', 'gsk_••••••••4321');

        // Confirm saving settings WITHOUT ai_api_key preserves existing encrypted key
        $this->putJson('/surat/api/pengaturan', [
            'nama_sekolah' => 'SLB Negeri Grobogan',
            'nama_singkat' => 'SLBN Grobogan',
            'kota_penetapan' => 'Grobogan',
            'kode_spt' => '800.1.11.1',
            'kode_sppd' => '000.1.3.3',
            'kode_pemberitahuan' => '400.3.5',
            'nomor_urut_spt' => 311,
            'nomor_urut_sppd' => 309,
            'nomor_urut_pemberitahuan' => 1,
            'jabatan_penandatangan' => 'Kepala SLB Negeri Grobogan',
            'nama_penandatangan' => 'Sudarni, S.Pd.',
            'nip_penandatangan' => '197303262007012008',
            'ppk_jabatan' => 'Kepala Sekolah',
            'jabatan_pa_kpa' => 'Pengguna Anggaran/Kuasa Pengguna Anggaran',
            'ai_provider' => 'openai_compatible',
            'ai_model' => 'llama-3.3-70b-versatile',
            'ai_base_url' => 'https://api.groq.com/openai/v1',
        ])->assertStatus(200)
            ->assertJsonPath('pengaturan.ai_configured', true);

        Http::fake([
            'api.groq.com/*' => Http::response([
                'choices' => [[
                    'message' => [
                        'content' => "```json\n" . json_encode([
                            'sifat' => 'Penting',
                            'lampiran' => '-',
                            'hal' => 'Pemberitahuan Rapat Wali Murid',
                            'kepada' => "Bapak/Ibu Orang Tua/Wali Peserta Didik\nSLB Negeri Grobogan",
                            'di_tempat' => 'Tempat',
                            'salam_pembuka' => 'Dengan hormat,',
                            'isi_surat' => 'Sehubungan dengan koordinasi awal semester, kami mengundang kehadiran Bapak/Ibu pada:',
                            'hari_tanggal_pemberitahuan' => 'Sabtu, 26 Desember 2026',
                            'waktu_pelaksanaan' => '09.00 WIB - Selesai',
                            'tempat_tujuan' => 'Aula SLB Negeri Grobogan',
                            'rincian_keterangan' => 'Rapat Koordinasi Semester',
                            'tembusan' => 'Arsip',
                            'catatan_ai' => 'Draf Pemberitahuan selesai disusun.',
                        ]) . "\n```",
                    ],
                ]],
            ], 200),
        ]);

        // PDF attachment with OpenAI-compatible returns clear guidance
        $pdfUpload = UploadedFile::fake()->createWithContent('edaran.pdf', "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF");
        $this->post('/surat/api/ai/draft', [
            'target' => 'pemberitahuan',
            'prompt' => 'Ekstrak surat edaran',
            'attachment' => $pdfUpload,
        ], ['Accept' => 'application/json'])
            ->assertStatus(422)
            ->assertJsonFragment(['detail' => 'Upload file PDF langsung hanya didukung oleh provider Google Gemini. Untuk OpenAI-Compatible, silakan unggah foto/screenshot undangan (JPG/PNG) atau salin teks surat ke kolom instruksi.']);

        // Text prompt succeeds even when model wraps JSON in markdown fence
        $this->postJson('/surat/api/ai/draft', [
            'target' => 'pemberitahuan',
            'prompt' => 'Buat pemberitahuan rapat wali murid hari Sabtu jam 9 di aula',
            'current_date' => '2026-12-22',
        ])->assertStatus(200)
            ->assertJsonPath('draft.hal', 'Pemberitahuan Rapat Wali Murid')
            ->assertJsonPath('draft.waktu_pelaksanaan', '09.00 WIB - Selesai')
            ->assertJsonPath('warnings', []);

        // Clear stored key cleanly
        $this->putJson('/surat/api/pengaturan', [
            'nama_sekolah' => 'SLB Negeri Grobogan',
            'nama_singkat' => 'SLBN Grobogan',
            'kota_penetapan' => 'Grobogan',
            'kode_spt' => '800.1.11.1',
            'kode_sppd' => '000.1.3.3',
            'kode_pemberitahuan' => '400.3.5',
            'nomor_urut_spt' => 311,
            'nomor_urut_sppd' => 309,
            'nomor_urut_pemberitahuan' => 1,
            'jabatan_penandatangan' => 'Kepala SLB Negeri Grobogan',
            'nama_penandatangan' => 'Sudarni, S.Pd.',
            'nip_penandatangan' => '197303262007012008',
            'ppk_jabatan' => 'Kepala Sekolah',
            'jabatan_pa_kpa' => 'Pengguna Anggaran/Kuasa Pengguna Anggaran',
            'clear_ai_api_key' => true,
        ])->assertStatus(200)
            ->assertJsonPath('pengaturan.ai_configured', false)
            ->assertJsonPath('pengaturan.ai_source', 'none');
    }
}
