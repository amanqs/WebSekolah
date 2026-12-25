# PANDUAN INSTALASI & SERAH TERIMA SISTEM WEBSITE SEKOLAH
## JALADHARA DIGITAL STUDIO
*Paket Siap Pakai (Production Ready) — CMS Sekolah & PPDB Online Disabilitas*

---

Selamat atas kepemilikan paket sistem website sekolah resmi ini. Dokumen ini memandu Anda melakukan instalasi di server hosting (cPanel/DirectAdmin/VPS) maupun komputer lokal (Laragon/XAMPP).

---

## 1. INFORMASI AKUN DEFAULT ADMINISTRATOR

Setelah database berhasil di-import, Anda dapat langsung masuk ke Panel Admin menggunakan akun berikut:

* **URL Panel Admin:** `https://domainanda.sch.id/admin` (atau `http://localhost/namaprojek/public/admin`)
* **Email Super Admin:** `admin@sekolah.sch.id`
* **Kata Sandi Default:** `password`

> **Sangat Disarankan:** Segera ganti email & kata sandi pada menu **Pengguna (Users)** setelah pertama kali berhasil login!

---

## 2. KELENGKAPAN BERKAS DALAM PAKET

1. **Source Code Lengkap:** Framework Laravel 11 & Filament PHP 8.3 (termasuk folder `vendor` sehingga tidak wajib menjalankan `composer install` di server).
2. **Database Siap Pakai:** File `database_fresh.sql` (berisi skema tabel utuh, akun admin, serta contoh data awal).
3. **Buku Panduan Pengelolaan (User Manual):** File `BUKU_PANDUAN_PENGELOLAAN_WEBSITE.md` (panduan lengkap 8 bab untuk operator sekolah).
4. **Environment Template:** File `.env.example` dan `.env.example.production`.

---

## 3. CARA INSTALASI DI CPANEL / HOSTING

### Langkah 1: Ekstrak Source Code di File Manager
1. Login ke **cPanel** hosting Anda.
2. Buka menu **File Manager**.
3. Buat folder di luar `public_html` (misalnya: `/home/user/WebsiteSekolah`), lalu unggah dan ekstrak seluruh berkas ZIP ini ke dalamnya.
4. Pindahkan isi folder `public/*` ke dalam folder `public_html` (atau atur Document Root domain utama Anda ke folder `WebsiteSekolah/public`).
5. Jika memisahkan folder `public` ke `public_html`, sesuaikan file `public_html/index.php`:
   ```php
   require __DIR__.'/../WebsiteSekolah/vendor/autoload.php';
   $app = require_once __DIR__.'/../WebsiteSekolah/bootstrap/app.php';
   ```

### Langkah 2: Buat Database & Import File SQL
1. Masuk ke cPanel ➔ **MySQL Databases**.
2. Buat database baru (misal: `user_sekolah`).
3. Buat user database baru dan beri hak akses penuh (**ALL PRIVILEGES**).
4. Buka **phpMyAdmin** ➔ pilih database yang baru dibuat ➔ klik tab **Import**.
5. Pilih file `database_fresh.sql` yang ada dalam paket ini, lalu klik **Import / Go**.

### Langkah 3: Konfigurasi File `.env`
1. Di File Manager, buat/salin file `.env` dari `.env.example`.
2. Sesuaikan konfigurasi database Anda:
   ```env
   APP_NAME="Nama Sekolah Anda"
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://domainanda.sch.id

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nama_database_anda
   DB_USERNAME=user_database_anda
   DB_PASSWORD=password_database_anda
   ```

### Langkah 4: Tautkan Storage (Storage Symlink)
Pastikan folder upload terhubung dengan menjalankan perintah terminal (via cPanel Terminal):
```bash
php artisan storage:link
```
*(Atau buat symlink manual dari folder `storage/app/public` ke `public/storage`).*

---

## 4. CARA INSTALASI DI LOCALHOST (LARAGON / XAMPP)

1. Ekstrak folder ini ke dalam direktori root lokal:
   * Laragon: `C:\laragon\www\WebsiteSekolah`
   * XAMPP: `C:\xampp\htdocs\WebsiteSekolah`
2. Buka **phpMyAdmin** lokal (`http://localhost/phpmyadmin`).
3. Buat database baru bernama `db_sekolah`.
4. Import file `database_fresh.sql` ke dalam database `db_sekolah`.
5. Salin `.env.example` menjadi `.env`, lalu pastikan konfigurasi database:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_sekolah
   DB_USERNAME=root
   DB_PASSWORD=
   ```
6. Buka terminal proyek dan jalankan symlink:
   ```bash
   php artisan storage:link
   ```
7. Buka browser: `http://localhost/WebsiteSekolah/public` (atau `http://websitesekolah.test` jika menggunakan Laragon).

---

## 5. FITUR-FITUR UTAMA SISTEM

* **Identitas & Branding Dinamis:** Ganti logo, tagline, warna tema (navy/gold/sky), kontak WhatsApp, dan sambutan kepala sekolah langsung dari panel admin.
* **Fitur Aksesibilitas Disabilitas:** Toolbar ramah disabilitas (Font Scaler, Dyslexia Font, Mode Kontras Tinggi, Grayscale, Mode Balik Warna).
* **PPDB Online Ramah Disabilitas:** Formulir bertahap (wizard), cetak kartu bukti pendaftaran PDF otomatis ber-QR Code, dan verifikasi status berkas.
* **Cek Kelulusan Siswa (NISN):** Pengecekan status kelulusan mandiri bagi siswa & orang tua murid.
* **Transparansi LPJ & BOS:** Modul publikasi laporan pertanggungjawaban anggaran sekolah dan komite.
* **Pustaka Digital Buku Nonteks:** Modul publikasi e-book literasi, modul ajar inklusi, dan buku bacaan pengayaan.
* **Pusat Unduhan & Agenda:** Kalender pendidikan, formulir administrasi, dan galeri dokumentasi kegiatan.
* **SEO & Performa:** Sitemap XML otomatis (`/sitemap.xml`) dan `robots.txt` ramah mesin pencari Google.

---

### BANTUAN TEKNIS & DUKUNGAN
Dikembangkan dengan standar industri oleh **Jaladhara Digital Studio**.  
Untuk pertanyaan dan asistensi teknis, hubungi kontak pengembang pada proposal dan buku manual sistem.

