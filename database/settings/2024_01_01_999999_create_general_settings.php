<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        // School Identity
        $this->migrator->add('general.school_name', 'Nama Sekolah');
        $this->migrator->add('general.npsn', '12345678');
        $this->migrator->add('general.school_level', 'SLB');
        $this->migrator->add('general.tagline', 'Mewujudkan Peserta Didik yang Beriman, Mandiri, Terampil, dan Berakhlak Mulia');
        $this->migrator->add('general.principal_name', 'Drs. H. Ahmad Fauzi, M.Pd');
        $this->migrator->add('general.principal_nip', '19800101 200501 1 001');
        $this->migrator->add('general.principal_speech', '<p>Selamat datang di situs resmi sekolah kami. Kami berkomitmen untuk menyelenggarakan pendidikan berkualitas yang mengedepankan pembinaan karakter, kecerdasan intelektual, kemandirian, serta keterampilan hidup peserta didik.</p><p>Melalui portal ini, kami berharap dapat memberikan kemudahan akses informasi bagi seluruh peserta didik, orang tua/wali murid, alumni, dan masyarakat luas.</p>');
        $this->migrator->add('general.principal_photo', null);
        $this->migrator->add('general.logo_light', 'branding/logo_school.png');
        $this->migrator->add('general.logo_dark', 'branding/logo_school.png');
        $this->migrator->add('general.favicon', 'branding/favicon.png');

        // Color Palette (Professional Blue: Biru Edukasi & Instansi)
        $this->migrator->add('general.primary_color', '#1E3A8A'); // Royal Navy Blue
        $this->migrator->add('general.secondary_color', '#0284C7'); // Electric / Sky Blue
        $this->migrator->add('general.accent_color', '#F59E0B'); // Soft Gold / Amber

        // Contact Info
        $this->migrator->add('general.address', 'Jl. Pendidikan No. 123, Kota Anda, Indonesia');
        $this->migrator->add('general.phone', '(021) 1234567');
        $this->migrator->add('general.whatsapp', '6281234567890');
        $this->migrator->add('general.email', 'info@sekolah.sch.id');
        $this->migrator->add('general.maps_embed', '');

        // Social Media
        $this->migrator->add('general.facebook_url', 'https://facebook.com');
        $this->migrator->add('general.instagram_url', 'https://instagram.com');
        $this->migrator->add('general.youtube_url', 'https://youtube.com');
        $this->migrator->add('general.tiktok_url', 'https://tiktok.com');

        // Section Toggles
        $this->migrator->add('general.enable_hero_slider', true);
        $this->migrator->add('general.enable_principal_speech', true);
        $this->migrator->add('general.enable_school_stats', true);
        $this->migrator->add('general.enable_latest_posts', true);
        $this->migrator->add('general.enable_extracurriculars', true);
        $this->migrator->add('general.enable_gallery', true);
        $this->migrator->add('general.enable_testimonials', true);
        $this->migrator->add('general.enable_faq', true);

        // PPDB & Kelulusan
        $this->migrator->add('general.ppdb_is_active', true);
        $this->migrator->add('general.ppdb_academic_year', '2026/2027');
        $this->migrator->add('general.ppdb_start_date', '2026-05-01');
        $this->migrator->add('general.ppdb_end_date', '2026-07-15');
        $this->migrator->add('general.ppdb_announcement', 'Pendaftaran PPDB Jalur Zonasi, Afirmasi, dan Prestasi telah dibuka!');

        $this->migrator->add('general.graduation_is_active', true);
        $this->migrator->add('general.graduation_academic_year', '2025/2026');
        $this->migrator->add('general.graduation_announcement_datetime', '2026-05-05 10:00:00');
    }
};

