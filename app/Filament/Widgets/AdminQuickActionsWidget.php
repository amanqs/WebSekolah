<?php

namespace App\Filament\Widgets;

use App\Models\BukuNonTeks;
use App\Models\KunjunganPerpus;
use App\Models\Lpj;
use App\Models\PeminjamanBuku;
use App\Models\Post;
use App\Models\PpdbRegistration;
use App\Models\SuratRiwayat;
use App\Models\Teacher;
use Carbon\Carbon;
use Filament\Widgets\Widget;

class AdminQuickActionsWidget extends Widget
{
    protected static string $view = 'filament.widgets.admin-quick-actions-widget';

    protected int | string | array $columnSpan = 'full';

    protected static ?int $sort = 1;

    public function getViewData(): array
    {
        return [
            'pending_ppdb_count' => PpdbRegistration::where('status', 'pending')->count(),
            'total_posts' => Post::count(),
            'total_teachers' => Teacher::count(),
            'total_lpj' => Lpj::count(),
            'total_buku' => BukuNonTeks::count(),
            'total_pinjam_aktif' => PeminjamanBuku::where('status', 'dipinjam')->count(),
            'total_kunjungan_hari_ini' => KunjunganPerpus::whereDate('tanggal_kunjungan', Carbon::today())->count(),
            'total_surat' => \Illuminate\Support\Facades\Schema::hasTable('surat_riwayat') ? SuratRiwayat::count() : 0,
        ];
    }
}

