<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\BukuNonTeksController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\ExtracurricularController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\GraduationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LpjController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PpdbController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

// Public Website Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Profile & Dynamic Static Pages (Sejarah, Visi-Misi, Fasilitas, etc.)
Route::get('/halaman/{slug}', [PageController::class, 'show'])->name('pages.show');

// News, Articles & Announcements
Route::get('/berita', [PostController::class, 'index'])->name('posts.index');
Route::get('/berita/{slug}', [PostController::class, 'show'])->name('posts.show');

// Teachers & Staff Directory
Route::get('/guru-staf', [TeacherController::class, 'index'])->name('teachers.index');
Route::permanentRedirect('/guru-staff', '/guru-staf');

// Extracurriculars
Route::get('/ekstrakurikuler', [ExtracurricularController::class, 'index'])->name('extracurriculars.index');

// School Calendar / Events
Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda.index');

// Photo & Video Gallery
Route::get('/galeri', [GalleryController::class, 'index'])->name('gallery.index');

// Digital Downloads Center
Route::get('/unduhan', [DownloadController::class, 'index'])->name('downloads.index');
Route::get('/unduhan/{slug}/download', [DownloadController::class, 'download'])->name('downloads.file');

// LPJ (Laporan Pertanggungjawaban Sekolah: BOS, Komite, dll)
Route::get('/lpj', [LpjController::class, 'index'])->name('lpj.index');
Route::get('/lpj/{slug}/download', [LpjController::class, 'download'])->name('lpj.download');

// Buku Nonteks Pelajaran (Pengayaan & Literasi)
Route::get('/buku-non-teks', [BukuNonTeksController::class, 'index'])->name('buku-non-teks.index');
Route::get('/buku-non-teks/{slug}/download', [BukuNonTeksController::class, 'download'])->name('buku-non-teks.download');

// Contact & Location
Route::get('/kontak', [ContactController::class, 'index'])->name('contact');

// PPDB Online Module
Route::get('/ppdb', [PpdbController::class, 'index'])->name('ppdb.index');
Route::get('/ppdb/{registrationNumber}/cetak-kartu', [PpdbController::class, 'printCard'])->name('ppdb.print-card');

// Graduation / Kelulusan NISN Check Module
Route::get('/kelulusan', [GraduationController::class, 'index'])->name('kelulusan.index');

// E-Kwitansi Digital Verification & Print Portal
Route::get('/e-kwitansi', function () {
    return view('pages.e-kwitansi');
})->name('e-kwitansi');

// Dynamic XML Sitemap for Google Search Indexing
Route::get('/sitemap.xml', function () {
    $posts = \App\Models\Post::published()->latest('published_at')->get();
    $pages = \App\Models\Page::active()->get();

    $xml = '<?xml version="1.0" encoding="UTF-8"?>';
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

    $staticUrls = [
        ['loc' => url('/'), 'priority' => '1.0', 'changefreq' => 'daily'],
        ['loc' => url('/berita'), 'priority' => '0.9', 'changefreq' => 'daily'],
        ['loc' => url('/guru-staf'), 'priority' => '0.8', 'changefreq' => 'weekly'],
        ['loc' => url('/ekstrakurikuler'), 'priority' => '0.7', 'changefreq' => 'monthly'],
        ['loc' => url('/agenda'), 'priority' => '0.8', 'changefreq' => 'weekly'],
        ['loc' => url('/galeri'), 'priority' => '0.7', 'changefreq' => 'weekly'],
        ['loc' => url('/unduhan'), 'priority' => '0.7', 'changefreq' => 'weekly'],
        ['loc' => url('/lpj'), 'priority' => '0.7', 'changefreq' => 'monthly'],
        ['loc' => url('/buku-non-teks'), 'priority' => '0.7', 'changefreq' => 'monthly'],
        ['loc' => url('/kontak'), 'priority' => '0.6', 'changefreq' => 'monthly'],
        ['loc' => url('/ppdb'), 'priority' => '0.9', 'changefreq' => 'weekly'],
        ['loc' => url('/kelulusan'), 'priority' => '0.8', 'changefreq' => 'monthly'],
    ];

    foreach ($staticUrls as $u) {
        $xml .= '<url><loc>' . htmlspecialchars($u['loc']) . '</loc><priority>' . $u['priority'] . '</priority><changefreq>' . $u['changefreq'] . '</changefreq></url>';
    }

    foreach ($posts as $post) {
        $lastmod = $post->updated_at ? $post->updated_at->toAtomString() : now()->toAtomString();
        $xml .= '<url><loc>' . htmlspecialchars(url('/berita/' . $post->slug)) . '</loc><lastmod>' . $lastmod . '</lastmod><priority>0.8</priority><changefreq>weekly</changefreq></url>';
    }

    foreach ($pages as $p) {
        $lastmod = $p->updated_at ? $p->updated_at->toAtomString() : now()->toAtomString();
        $xml .= '<url><loc>' . htmlspecialchars(url('/halaman/' . $p->slug)) . '</loc><lastmod>' . $lastmod . '</lastmod><priority>0.7</priority><changefreq>monthly</changefreq></url>';
    }

    $xml .= '</urlset>';

    return response($xml, 200, ['Content-Type' => 'application/xml']);
})->name('sitemap');

