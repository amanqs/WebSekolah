# BUKU PANDUAN PENGELOLAAN WEBSITE RESMI SEKOLAH
## PANDUAN ADMINISTRATOR & OPERATOR KONTEN (USER MANUAL)
**Sistem Informasi Profil Sekolah, PPDB Online Ramah Disabilitas & Transparansi Publik**

*Dikembangkan oleh: **Jaladhara Digital Studio***

---

```
  ███████╗██╗     ██████╗     ███╗   ██╗███████╗ ██████╗ ███████╗██████╗  ██████╗  ██████╗  █████╗ ███╗   ██╗
  ██╔════╝██║     ██╔══██╗    ████╗  ██║██╔════╝██╔════╝ ██╔════╝██╔══██╗██╔═══██╗██╔════╝ ██╔══██╗████╗  ██║
  ███████╗██║     ██████╔╝    ██╔██╗ ██║█████╗  ██║  ███╗█████╗  ██████╔╝██║   ██║██║  ███╗███████║██╔██╗ ██║
  ╚════██║██║     ██╔══██╗    ██║╚██╗██║██╔══╝  ██║   ██║██╔══╝  ██╔══██╗██║   ██║██║   ██║██╔══██║██║╚██╗██║
  ███████║███████╗██████╔╝    ██║ ╚████║███████╗╚██████╔╝███████╗██║  ██║╚██████╔╝╚██████╔╝██║  ██║██║ ╚████║
  ╚══════╝╚══════╝╚═════╝     ╚═╝  ╚═══╝╚══════╝ ╚═════╝ ╚══════╝╚═╝  ╚═╝ ╚═════╝  ╚═════╝ ╚═╝  ╚═╝╚═╝  ╚═══╝
```

---

## DAFTAR ISI

1. [BAB 1: Akses Sistem & Keamanan Akun](#bab-1-akses-sistem--keamanan-akun)
   * 1.1 Alamat Akses Panel Administrator
   * 1.2 Prosedur Masuk Sistem (Login)
   * 1.3 Tingkatan Hak Akses (Role & Permission)
   * 1.4 Tips Keamanan & Mengganti Kata Sandi
2. [BAB 2: Pengaturan Identitas & Branding Sekolah](#bab-2-pengaturan-identitas--branding-sekolah)
   * 2.1 Identitas Lembaga & Legalitas (NPSN, Akreditasi, Kurikulum)
   * 2.2 Penggantian Logo, Favicon & Sambutan Kepala Sekolah
   * 2.3 Kustomisasi Palet Warna Tema Dinamis (Color Palette)
   * 2.4 Informasi Kontak, WhatsApp Hotline & Peta Lokasi
3. [BAB 3: Modul PPDB Online (Penerimaan Peserta Didik Baru)](#bab-3-modul-ppdb-online-penerimaan-peserta-didik-baru)
   * 3.1 Alur Pendaftaran Calon Siswa Disabilitas
   * 3.2 Verifikasi Berkas & Validasi Dokumen Pendaftar
   * 3.3 Mengubah Status Kelulusan Seleksi (Diterima/Ditolak)
   * 3.4 Cetak Kartu Registrasi Ber-QR Code & Ekspor Data
4. [BAB 4: Modul Pengumuman Kelulusan Siswa (Graduation)](#bab-4-modul-pengumuman-kelulusan-siswa-graduation)
   * 4.1 Memasukkan Data Kelulusan Siswa
   * 4.2 Pengaturan Waktu & Hitung Mundur (Countdown Timer)
   * 4.3 Pengecekan Mandiri oleh Siswa & Wali Murid
5. [BAB 5: Pengelolaan Berita, Agenda & Galeri](#bab-5-pengelolaan-berita-agenda--galeri)
   * 5.1 Menulis & Menerbitkan Berita/Artikel Sekolah
   * 5.2 Mengelola Kalender Agenda Kegiatan
   * 5.3 Galeri Foto & Dokumentasi Keterampilan Vokasi
6. [BAB 6: Direktori Guru & Tenaga Kependidikan (PTK)](#bab-6-direktori-guru--tenaga-kependidikan-ptk)
   * 6.1 Menambahkan Profil Pendidik & Staf
   * 6.2 Pembaruan Data, Foto Resmi & Spesialisasi Layanan
7. [BAB 7: Modul E-Perpustakaan, Sirkulasi & Buku Tamu Kunjungan](#bab-7-modul-e-perpustakaan-sirkulasi--buku-tamu-kunjungan)
   * 7.1 Pengaturan Kategori E-Book & Klasifikasi Bacaan
   * 7.2 Manajemen Koleksi E-Book & Inventaris Buku (Stok & Rak)
   * 7.3 Sirkulasi & Peminjaman Buku (Peminjaman & Pengembalian 1-Klik)
   * 7.4 Buku Tamu Digital Kunjungan Perpustakaan (Presensi & Live Feed)
   * 7.5 Menu Khusus Perpustakaan di Website Publik & Cek Pinjam Mandiri
   * 7.6 Transparansi Publik: Laporan Pertanggungjawaban (LPJ) & Pusat Unduhan
8. [BAB 8: Pemeliharaan Sistem & Bantuan Teknis](#bab-8-pemeliharaan-sistem--bantuan-teknis)
   * 8.1 Membersihkan Cache Sistem (Clear Cache)
   * 8.2 Mengatasi Kendala Upload Gambar / Dokumen
   * 8.3 Kontak Layanan Bantuan Jaladhara Digital

---

## BAB 1: AKSES SISTEM & KEAMANAN AKUN

### 1.1 Alamat Akses Panel Administrator
Panel administrasi menggunakan teknologi **Filament CMS** yang dapat diakses melalui browser komputer, laptop, maupun tablet pada alamat:

🌐 **URL Panel Admin:** `https://domain-anda.sch.id/admin/login` (atau sesuai domain website Anda)

> [!NOTE]
> Pastikan koneksi internet aktif dan browser yang digunakan adalah versi terbaru (disarankan **Google Chrome**, **Mozilla Firefox**, atau **Microsoft Edge**).

### 1.2 Prosedur Masuk Sistem (Login)
1. Buka URL admin di atas pada browser Anda.
2. Masukkan **Alamat Email Resmi** dan **Kata Sandi (Password)** Anda.
3. Klik tombol **Masuk (Sign In)**.
4. Setelah verifikasi berhasil, Anda akan langsung diarahkan ke halaman **Dashboard Utama**.

```mermaid
sequenceDiagram
    autonumber
    actor Admin as Operator / Admin
    participant Browser as Web Browser
    participant Server as Panel Admin (Filament)
    participant DB as Database Sekolah

    Admin->>Browser: Akses /admin/login
    Browser->>Server: Tampilkan Form Login
    Admin->>Browser: Input Email & Password Resmi
    Browser->>Server: Validasi Kredensial & Role
    Server->>DB: Cek Hash Password & Hak Akses
    DB-->>Server: Kredensial Valid
    Server-->>Browser: Berikan Session & Buka Dashboard
    Browser-->>Admin: Tampilan Dashboard Aktif
```

### 1.3 Tingkatan Hak Akses (Role & Permission)
Sistem dilengkapi dengan sistem keamanan bertingkat (*Role-Based Access Control*):
* **Super Admin:** Memiliki hak penuh atas konfigurasi identitas sekolah, pengaturan tema warna, manajemen akun staf, konfigurasi PPDB, kelulusan, dan sistem log.
* **Admin Web:** Berhak membuat dan menyunting berita, agenda sekolah, galeri kegiatan, direktori guru, dan file unduhan.
* **Panitia PPDB:** Diberikan hak khusus untuk melihat pendaftaran masuk, memverifikasi berkas persyaratan, dan mengubah status penerimaan siswa baru.

### 1.4 Pengaturan Akun Pribadi (Ganti Email, Nama & Kata Sandi)
Setiap pengelola sistem (baik **Super Admin**, **Admin Web**, maupun **Panitia PPDB**) dapat memperbarui informasi akun masing-masing secara mandiri:
1. **Cara Mengakses:**
   - Klik menu 📂 **Konfigurasi & Pengguna ➔ Pengaturan Akun** pada bilah menu samping (sidebar kiri).
   - Atau klik foto/nama profil Anda di pojok kanan atas layar ➔ pilih **Pengaturan Akun**.
   - Atau klik tombol pintasan **Pengaturan Akun** di widget *"Pusat Aksi Cepat Administrator"* pada halaman Dashboard.
2. **Mengubah Nama & Alamat Email:**
   - Ubah kolom **Nama Lengkap** atau **Alamat Email Login** Anda.
   - Anda juga dapat mengunggah **Foto Profil (Avatar)** resmi Anda (format JPG/PNG/WEBP, maks 2MB).
3. **Mengubah Kata Sandi (Password):**
   - Masukkan **Kata Sandi Saat Ini** Anda pada kolom verifikasi keamanan.
   - Masukkan **Kata Sandi Baru** (minimal 8 karakter).
   - Ketik ulang kata sandi baru pada kolom **Ulangi Kata Sandi Baru**.
   - *(Jika tidak bermaksud mengganti kata sandi, biarkan kolom kata sandi tetap kosong)*.
4. Klik tombol **Simpan Perubahan Akun**. Notifikasi konfirmasi berhasil akan muncul, dan Anda dapat login menggunakan kredensial baru tersebut.

### 1.5 Tips Keamanan Akun
* Ganti kata sandi bawaan segera setelah pertama kali menerima akun.
* Gunakan kombinasi huruf besar, huruf kecil, angka, dan simbol (minimal 8 karakter).
* **Selalu klik tombol Logout (Keluar)** di pojok kanan atas setelah selesai bekerja, terutama jika menggunakan komputer di ruang tata usaha atau lab komputer sekolah.

---

## BAB 2: PENGATURAN IDENTITAS & BRANDING SEKOLAH

Halaman ini berfungsi sebagai pusat kendali profil sekolah yang dapat diakses melalui menu:  
📂 **Konfigurasi & Pengguna ➔ Pengaturan Sekolah**

```mermaid
graph LR
    SubMenu["Pengaturan Sekolah"] --> Tab1["1. Identitas & Branding"]
    SubMenu --> Tab2["2. Tema & Warna (Color Palette)"]
    SubMenu --> Tab3["3. Sambutan Kepala Sekolah"]
    SubMenu --> Tab4["4. Kontak & Media Sosial"]
    SubMenu --> Tab5["5. Sakelar Modul (Toggles)"]
```

### 2.1 Identitas Lembaga & Legalitas
Pada tab **Identitas & Branding**, operator dapat mengatur:
1. **Nama Resmi Sekolah:** Misal *Sekolah Luar Biasa Unggul*.
2. **NPSN:** Nomor Pokok Sekolah Nasional (8 digit).
3. **Jenjang Sekolah:** Pilih jenjang `SLB (Sekolah Luar Biasa)`.
4. **Motto / Tagline Sekolah:** Kalimat visi sekolah yang akan tampil di header dan footer.
5. **Akreditasi & Kurikulum:** Menentukan status akreditasi (contoh: *Terakreditasi A (Unggul)*), badan akreditasi (*BAN-S/M*), dan kurikulum aktif (*Kurikulum Merdeka*).

### 2.2 Penggantian Logo, Favicon & Sambutan Kepala Sekolah
* **Logo Utama (Light Mode):** Ditampilkan pada navbar bagian atas saat latar belakang terang. Disarankan format **PNG transparan** atau **SVG** dengan resolusi horizontal (tinggi proporsional 40-60 px).
* **Logo Dark Mode:** Ditampilkan pada bagian footer berlatar belakang gelap.
* **Favicon:** Ikon kecil pada tab peramban (browser). Gunakan format `.ico` atau `.png` bujur sangkar (ukuran 32x32 atau 64x64 px).
* **Foto & Sambutan Kepala Sekolah:**
  * Unggah foto resmi kepala sekolah (format potret berlatar belakang formal).
  * Masukkan Nama Lengkap beserta Gelar dan NIP resmi.
  * Tulis teks sambutan pada *Rich Editor* yang tersedia (dapat menggunakan cetak tebal, miring, dan paragraf rapi).

> [!TIP]
> Fitur unggah file logo telah dilengkapi tombol **Open** (buka ukuran penuh) dan **Download** (unduh file asli) untuk memudahkan pengecekan kualitas visual.

### 2.3 Kustomisasi Palet Warna Tema Dinamis (Color Palette)
Website ini dilengkapi fitur **Live Color Palette** pada tab **Tema & Warna**. Operator dapat mengubah nuansa warna seluruh website secara instan tanpa perlu mengubah kode:
* **Primary Color (Warna Utama):** Dipakai pada navbar, tombol utama, dan judul seksi.
* **Secondary Color (Warna Sekunder):** Dipakai pada aksen latar belakang, kartu informasi, dan footer.
* **Accent Color (Warna Aksen):** Dipakai pada badge status, sorotan bintang, dan ikon interaktif.

*Cukup klik kotak warna untuk memilih warna dengan pemilih visual (Color Picker) atau ketikkan kode hexadesimal (misal: `#1e3a8a`).*

### 2.4 Informasi Kontak, WhatsApp Hotline & Peta Lokasi
Pada tab **Kontak & Lokasi**:
* **Nomor WhatsApp Hotline:** Masukkan nomor dengan format diawali `62` (contoh: `6281234567890`). Tombol WhatsApp di website publik akan otomatis membuka percakapan langsung ke nomor ini.
* **Email & Telepon Kantor:** Ditampilkan di header dan footer untuk korespondensi resmi.
* **Alamat Lengkap:** Alamat fisik sekolah beserta kode pos.
* **Google Maps Embed:** Salin kode sematan peta dari Google Maps (cukup ambil URL di dalam atribut `src="..."`) agar peta interaktif lokasi sekolah tampil di halaman Kontak.

---

## BAB 3: MODUL PPDB ONLINE (PENERIMAAN PESERTA DIDIK BARU)

Modul PPDB dirancang khusus untuk memfasilitasi kebutuhan peserta didik berkebutuhan khusus (ABK) dengan formulir yang ramah pengguna.

```mermaid
stateDiagram-v2
    [*] --> Pendaftaran: Wali Murid Mengisi Form & Upload Dokumen
    Pendaftaran --> Menunggu_Verifikasi: Nomor Registrasi Diterbitkan (Cetak PDF)
    Menunggu_Verifikasi --> Dalam_Proses: Panitia Mengecek Keabsahan Berkas
    Dalam_Proses --> Diterima: Berkas Valid & Kuota Tersedia
    Dalam_Proses --> Ditolak: Berkas Tidak Sesuai / Tidak Lengkap
    Dalam_Proses --> Cadangan: Masuk Daftar Tunggu
```

### 3.1 Alur Pendaftaran Calon Siswa Disabilitas
Orang tua/wali murid mengakses menu **PPDB** pada website publik:
1. **Langkah 1 (Jalur & Kekhususan):** Memilih jenjang yang dituju (TKLB, SDLB, SMPLB, SMALB) serta jenis kekhususan (Tuna Rungu, Tuna Netra, Tuna Grahita, Tuna Daksa, Autis, atau Hambatan Majemuk).
2. **Langkah 2 (Identitas Calon Siswa):** Memasukkan NIK, Nama Lengkap, Tempat/Tanggal Lahir, Jenis Kelamin, Agama, dan Alamat Rumah.
3. **Langkah 3 (Data Orang Tua / Wali):** Memasukkan data ayah, ibu, atau wali beserta nomor kontak yang aktif (WhatsApp).
4. **Langkah 4 (Unggah Dokumen):** Mengunggah foto/scan Kartu Keluarga (KK), Akta Kelahiran, dan Surat Keterangan Asesmen Medis/Psikolog (jika ada).
5. **Selesai:** Sistem langsung menerbitkan **Nomor Registrasi Unik** (contoh: `PPDB-2026-0042`) dan tombol **Cetak Bukti Pendaftaran PDF**.

### 3.2 Verifikasi Berkas oleh Panitia PPDB
Panitia membuka menu: 📂 **Modul PPDB ➔ Pendaftaran PPDB**
1. Daftar seluruh pendaftar akan tampil dalam bentuk tabel interaktif.
2. Klik tombol **Lihat (View / Eye Icon)** pada salah satu pendaftar untuk melihat seluruh rincian biodata dan memeriksa scan dokumen persyaratan yang diunggah.
3. Dokumen dapat diperbesar atau diunduh untuk verifikasi keaslian.

### 3.3 Mengubah Status Kelulusan Seleksi
1. Pada baris pendaftar, klik opsi **Ubah Status**:
   * 🟡 **Menunggu Verifikasi (Pending):** Pendaftaran baru masuk belum ditinjau.
   * 🔵 **Sedang Diverifikasi (In Review):** Berkas sedang dalam proses asesmen tim pendidik.
   * 🟢 **Diterima (Accepted):** Calon siswa resmi dinyatakan diterima.
   * 🔴 **Ditolak (Rejected):** Pendaftaran tidak memenuhi kriteria / berkas palsu.
   * ⚪ **Cadangan (Waitlist):** Masuk daftar tunggu kuota rombel.
2. Berikan **Catatan Verifikator** (misal: *"Harap membawa dokumen asli akta kelahiran saat asesmen fisik pada tanggal 12 Juli"*).
3. Simpan perubahan. Orang tua dapat mengecek status ini secara mandiri kapan saja di website utama dengan memasukkan NIK anak.

### 3.4 Cetak Kartu Registrasi Ber-QR Code & Ekspor Data
* **Cetak PDF:** Operator dapat mencetak ulang Kartu Pendaftaran Siswa ber-QR Code resmi untuk arsip fisik sekolah.
* **Ekspor Excel/CSV:** Pada pojok kanan atas tabel pendaftaran, klik tombol **Ekspor** untuk mengunduh seluruh data calon siswa ke dalam format Microsoft Excel untuk keperluan rapat dewan guru atau pelaporan ke Dinas Pendidikan.

---

## BAB 4: MODUL PENGUMUMAN KELULUSAN SISWA (GRADUATION)

Modul ini menjaga privasi siswa dan menghindari kerumunan fisik di sekolah saat hari pengumuman kelulusan.

### 4.1 Memasukkan Data Kelulusan Siswa
Akses menu: 📂 **Kesiswaan & Akademik ➔ Data Kelulusan**
1. Klik tombol **+ Tambah Data Siswa**.
2. Masukkan:
   * **NISN:** Nomor Induk Siswa Nasional (10 digit angka).
   * **Nama Lengkap Siswa.**
   * **Nomor Ujian / Nomor Peserta.**
   * **Jenjang & Kelas:** (misal: *SMALB - Kelas XII B*).
   * **Status Kelulusan:** Pilih `LULUS` atau `TIDAK LULUS`.
   * **Nilai Rata-Rata / Keterangan Tambahan** (opsional).
3. Simpan data.

> [!TIP]
> Anda juga dapat melakukan impor massal (*bulk import*) via template CSV/Excel jika data siswa berjumlah banyak.

### 4.2 Pengaturan Waktu & Hitung Mundur (Countdown Timer)
Akses menu: 📂 **Pengaturan Sekolah ➔ Pengaturan Kelulusan**
1. Aktifkan sakelar **Aktifkan Modul Kelulusan**.
2. Atur **Tahun Ajaran** (contoh: `2025/2026`).
3. Tentukan **Tanggal & Jam Rilis Pengumuman** (misal: `05 Mei 2026 pukul 10:00 WIB`).
4. Sebelum waktu tersebut tiba, halaman kelulusan di website publik akan menampilkan jam hitung mundur yang bergerak otomatis. Setelah waktu tiba, kolom pencarian NISN akan terbuka otomatis.

---

## BAB 5: PENGELOLAAN BERITA, AGENDA & GALERI

```mermaid
flowchart TD
    PostInput["Operator Tulis Berita"] --> SetCategory["Pilih Kategori & Tags"]
    SetCategory --> SetCover["Unggah Gambar Sampul (Cover Image)"]
    SetCover --> SetStatus{"Status Publikasi?"}
    SetStatus -- "Published" --> LiveWeb["Tampil di Beranda & Halaman Berita"]
    SetStatus -- "Draft" --> Hidden["Tersimpan Aman (Belum Terbit)"]
```

### 5.1 Menulis & Menerbitkan Berita/Artikel Sekolah
Akses menu: 📂 **Publikasi & Informasi ➔ Berita & Artikel**
1. Klik **+ Tulis Berita Baru**.
2. **Judul Artikel:** Buat judul yang informatif dan menarik.
3. **Kategori:** Pilih kategori yang sesuai (contoh: *Prestasi, Kegiatan Siswa, Pengumuman Resmi, Info Kurikulum*).
4. **Gambar Sampul (Thumbnail):** Unggah foto utama berita (disarankan resolusi horizontal rasio 16:9, format JPG/PNG, ukuran di bawah 2 MB).
5. **Konten Berita:** Gunakan editor teks untuk menulis isi berita. Anda dapat menyisipkan subjudul (Heading), teks tebal, poin-poin (bullet points), kutipan, maupun gambar tambahan di dalam teks.
6. **Status:**
   * Pilih `Draft` jika tulisan masih ingin disempurnakan.
   * Pilih `Published` agar langsung tayang di website publik.

### 5.2 Mengelola Kalender Agenda Kegiatan
Akses menu: 📂 **Publikasi & Informasi ➔ Agenda Sekolah**
1. Klik **+ Tambah Agenda**.
2. Masukkan **Nama Kegiatan** (contoh: *Peringatan Hari Disabilitas Internasional*).
3. Tentukan **Tanggal Mulai**, **Tanggal Selesai**, dan **Waktu Pelaksanaan**.
4. Masukkan **Tempat/Lokasi** (misal: *Aula Utama Sekolah*).
5. Berikan deskripsi singkat acara atau ketentuan seragam bagi peserta didik.

### 5.3 Galeri Foto & Dokumentasi Keterampilan Vokasi
Akses menu: 📂 **Media ➔ Galeri Foto**
* Modul ini sangat penting untuk menampilkan karya nyata siswa disabilitas (karya seni, produk tata boga, batik ciprat, kriya kayu, kegiatan terapi mandiri, dan lomba O2SN/FLS2N).
* Masukkan judul dokumentasi, pilih kategori, dan unggah foto dokumentasi kegiatan.

---

## BAB 6: DIREKTORI GURU & TENAGA KEPENDIDIKAN (PTK)

Direktori ini menampilkan kredibilitas dan keahlian guru spesialis yang mendidik di sekolah Anda.

Akses menu: 📂 **Kepegawaian ➔ Direktori Guru & Staf**

### 6.1 Menambahkan Profil Pendidik & Staf
1. Klik tombol **+ Tambah Tenaga Pendidik**.
2. Isi data formulir:
   * **Nama Lengkap & Gelar:** Contoh: `Siti Rahmawati, S.Pd.`
   * **NIP:** 18 digit nomor identitas pegawai (atau kosongkan jika non-PNS/GTT).
   * **Jabatan / Tugas Tambahan:** Contoh: *Guru Kelas SDLB, Guru Vokasi Tata Boga, Kepala TU, Terapis Wicara*.
   * **Spesialisasi Hambatan:** Pilih bidang kekhususan pengajaran (misal: *Autis & Tunagrahita*).
   * **Foto Resmi:** Unggah foto setengah badan mengenakan seragam dinas resmi sekolah.
3. Klik **Simpan**.

### 6.2 Pembaruan & Penonaktifan Data
* Jika seorang guru mutasi tugas atau purna tugas (pensiun), ubah status akun guru menjadi `Non-Aktif` agar profilnya tidak lagi ditampilkan di website umum tanpa menghapus data riwayat masa lalunya.

---

## BAB 7: MODUL E-PERPUSTAKAAN, SIRKULASI & BUKU TAMU KUNJUNGAN

Modul Perpustakaan Digital dirancang untuk memfasilitasi budaya literasi, keterbukaan informasi koleksi bacaan, otomasi pencatatan kunjungan pembaca, serta pengelolaan sirkulasi peminjaman buku perpustakaan sekolah secara modern dan terpadu.

### 7.1 Pengaturan Kategori E-Book & Klasifikasi Bacaan
Akses menu: 📂 **Pusat Dokumen & E-Library ➔ Kategori E-Book**

Admin dan pustakawan dapat menambahkan, mengubah, atau menonaktifkan kategori buku dan e-book secara dinamis:
1. Klik **+ Tambah Kategori E-Book**.
2. Masukkan **Nama Kategori** (contoh: *Buku Pengayaan Pengetahuan, Modul Keterampilan Vokasi, Cerita Bergambar ABK, Komik Edukasi*).
3. **Slug URL** akan terisi otomatis.
4. Tulis **Deskripsi Singkat** cakupan kategori dan tentukan **Urutan Tampilan**.
5. Kategori yang dibuat di sini akan langsung muncul sebagai pilihan saat admin menambah e-book baru, sekaligus menjadi filter di halaman katalog website publik.

### 7.2 Manajemen Koleksi E-Book & Inventaris Buku (Stok & Rak)
Akses menu: 📂 **Pusat Dokumen & E-Library ➔ Koleksi E-Book**

Pada modul ini, petugas perpustakaan atau admin mengelola seluruh pustaka digital dan koleksi fisik sekolah:
1. **Kode Buku:** Masukkan kode inventaris unik (contoh: `SLBN-BK-001`).
2. **Judul E-Book / Buku & Kategori:** Pilih kategori dinamis yang telah dibuat (atau buat kategori baru langsung secara instan dari dropdown).
3. **Pengarang, Penerbit, Tahun Terbit & ISBN:** Data bibliografi lengkap.
4. **Stok Total & Stok Tersedia:** Kelola jumlah eksemplar fisik. Saat buku dipinjam atau dikembalikan, stok tersedia akan tersinkronisasi otomatis.
5. **Lokasi Rak:** Catat posisi rak penyimpanan fisik di ruangan perpustakaan (contoh: `Rak A-1`, `Rak Literasi Disabilitas`) agar pembaca atau pustakawan mudah menemukannya.
6. **File E-Book & Cover:** Unggah cover buku dan berkas digital format PDF (buku dapat dibaca langsung atau diunduh oleh siswa/guru).

### 7.3 Sirkulasi & Peminjaman Buku (Peminjaman & Pengembalian 1-Klik)
Akses menu: 📂 **Pusat Dokumen & E-Library ➔ Sirkulasi & Peminjaman**

Modul ini mengelola siklus pinjam-kembali buku oleh siswa, guru, staf, maupun umum:
1. **Pencatatan Peminjaman Baru:**
   * Klik **+ Tambah Peminjaman**.
   * Kode Transaksi (contoh: `PJ-20261123-0001`) akan digenerate otomatis oleh sistem.
   * Pilih buku dari katalog (otomatis terisi judul buku dan mengurangi stok tersedia).
   * Masukkan **Nama Peminjam**, **Nomor Identitas (NISN / NIP)**, **Kategori (Siswa / Guru / Tendik / Umum)**, **Kelas/Jurusan**, dan **No. WhatsApp**.
   * Tentukan **Tanggal Pinjam** dan **Tanggal Jatuh Tempo** (default: 7 hari ke depan).
   * Klik **Simpan**.
2. **Aksi Pengembalian Cepat (1-Klik):**
   * Pada tabel peminjaman buku, cukup klik tombol aksi **"Kembalikan"** pada baris data peminjam.
   * Masukkan denda (bila ada keterlambatan/kerusakan) dan catatan pengembalian.
   * Sistem secara otomatis mengisi **Tanggal Kembali**, merubah status menjadi `Dikembalikan`, dan **menambah stok buku tersedia kembali secara otomatis**.
3. **Filter & Deteksi Terlambat Otomatis:**
   * Tersedia filter cepat untuk melihat buku yang sedang `Dipinjam`, `Terlambat`, atau sudah `Dikembalikan`.
   * Peminjaman yang melewati jatuh tempo akan ditandai dengan badge merah berlabel **Terlambat**.

### 7.4 Buku Tamu Digital Kunjungan Perpustakaan (Presensi & Live Feed)
Akses menu: 📂 **Pusat Dokumen & E-Library ➔ Buku Tamu Kunjungan**
Website publik: `https://slbngrobogan.sch.id/perpustakaan#buku-tamu`

Pengunjung perpustakaan dapat mengisi presensi secara digital langsung melalui komputer/tablet yang tersedia di depan meja perpustakaan atau smartphone mereka:
1. **Formulir Kunjungan Online:**
   * Pengunjung mengisi **Nama Lengkap**, **Kategori (Siswa / Guru / Orang Tua / Umum)**, **NISN/NIP**, **Kelas**, dan **Tujuan Kunjungan** (Membaca Buku, Meminjam Buku, Belajar Bersama, Tugas Literasi).
   * Begitu tombol **Kirim Presensi Kunjungan** ditekan, nama pengunjung langsung tercatat di database dan tampil di **Live Feed "Pengunjung Terkini Hari Ini"**.
2. **Laporan & Rekapitulasi Presensi:**
   * Pustakawan dapat melihat statistik pengunjung hari ini, minggu ini, dan bulan ini pada panel admin.
   * Filter per tanggal atau per tipe pengunjung dapat digunakan untuk menyusun laporan evaluasi literasi bulanan sekolah.

### 7.5 Menu Khusus Perpustakaan di Website Publik & Cek Pinjam Mandiri
Website publik kini menyediakan menu navigasi khusus **"Perpustakaan"** di header navigasi utama (berada di samping menu *Kesiswaan* dan *Informasi*), yang merangkum seluruh akses perpustakaan dalam satu pintu:
* **Portal E-Perpustakaan:** Menampilkan ringkasan statistik koleksi buku, total stok, pengunjung hari ini, dan pencarian cepat.
* **Koleksi E-Book:** Akses langsung ke seluruh koleksi buku digital dan modul literasi yang dapat dibaca atau diunduh.
* **Buku Tamu Kunjungan:** Formulir presensi kehadiran pengunjung perpustakaan.
* **Cek Peminjaman Buku:** Siswa atau guru dapat memasukkan NISN/Kode Transaksi untuk mengecek status buku yang sedang dipinjam secara mandiri.

### 7.6 Transparansi Publik: Laporan Pertanggungjawaban (LPJ) & Pusat Unduhan
Keterbukaan informasi publik adalah kewajiban instansi pendidikan guna mewujudkan akuntabilitas dan predikat zona integritas:
* **Laporan Dana BOS / LPJ:** Akses menu 📂 **Pusat Dokumen & E-Library ➔ Laporan LPJ**. Digunakan untuk mempublikasikan realisasi penggunaan dana BOS, BOP, atau dana komite dalam format PDF resmi.
* **Pusat Unduhan (Downloads):** Akses menu 📂 **Pusat Dokumen & E-Library ➔ Pusat Unduhan**. Digunakan untuk membagikan surat edaran, kalender pendidikan, dan formulir kedinasan.

---

## BAB 8: PEMELIHARAAN SISTEM & BANTUAN TEKNIS

### 8.1 Membersihkan Cache Sistem (Clear Cache)
Jika Anda baru saja memperbarui pengaturan (seperti logo, nomor kontak, atau susunan menu) namun tampilan di browser belum berubah:
1. Masuk ke Panel Admin: 📂 **Sistem & Utilitas ➔ Pemeliharaan Sistem**.
2. Klik tombol **Bersihkan Cache Tampilan (Clear View Cache)** dan **Bersihkan Cache Konfigurasi**.
3. Di browser komputer Anda, lakukan *Hard Refresh* dengan menekan kombinasi tombol keyboard:  
   👉 **Ctrl + F5** (di Windows) atau **Cmd + Shift + R** (di Mac).

### 8.2 Mengatasi Kendala Upload Gambar / Dokumen
Jika muncul pesan error saat mengunggah foto atau dokumen:
* **Periksa Format File:**
  * Gambar/Logo: `.png`, `.jpg`, `.jpeg`, `.webp`, `.svg`.
  * Dokumen: `.pdf`, `.docx`, `.xlsx`.
* **Periksa Ukuran File:**
  * Foto berita/galeri: Maksimal **2 MB** (disarankan di bawah 1 MB agar website cepat dibuka).
  * Dokumen PDF: Maksimal **5 MB**.
  * Jika file terlalu besar, gunakan alat kompresi online (misal: *TinyPNG* atau *IlovePDF*) sebelum mengunggah.

### 8.3 Kontak Layanan Bantuan Jaladhara Digital
Tim teknis **Jaladhara Digital Studio** memberikan pendampingan dan garansi pemeliharaan teknis penuh:

```
  ┌─────────────────────────────────────────────────────────────┐
  │                 JALADHARA DIGITAL STUDIO                    │
  │     Layanan Konsultasi Teknis & Pemeliharaan Sistem         │
  ├─────────────────────────────────────────────────────────────┤
  │  • WhatsApp Bantuan Teknis : Hubungi Tim Jaladhara         │
  │  • Tim Pengembang          : Jaladhara Digital Studio       │
  │  • Jam Layanan Dukungan    : Senin - Sabtu (08.00 - 17.00) │
  │  • Website Resmi           : domainsekolah.sch.id          │
  └─────────────────────────────────────────────────────────────┘
```

---
*Buku panduan ini disusun sebagai dokumen resmi pedoman pengoperasian website sekolah.*  
*Hak Cipta © 2026 Jaladhara Digital Studio. All Rights Reserved.*
