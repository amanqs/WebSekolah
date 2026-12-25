<?php

namespace App\Http\Controllers;

use App\Models\BukuNonTeks;
use App\Models\KunjunganPerpus;
use App\Models\PeminjamanBuku;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PerpustakaanController extends Controller
{
    public function index(Request $request): View
    {
        // 1. Search & Filter Books Catalog
        $query = BukuNonTeks::active()->latest();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('q')) {
            $searchTerm = '%' . $request->q . '%';
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', $searchTerm)
                  ->orWhere('author', 'like', $searchTerm)
                  ->orWhere('publisher', 'like', $searchTerm)
                  ->orWhere('kode_buku', 'like', $searchTerm)
                  ->orWhere('lokasi_rak', 'like', $searchTerm)
                  ->orWhere('synopsis', 'like', $searchTerm)
                  ->orWhere('isbn', 'like', $searchTerm);
            });
        }

        $books = $query->paginate(12)->withQueryString();

        $categories = BukuNonTeks::active()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->pluck('category');

        // 2. Statistics
        $totalBooks = BukuNonTeks::active()->count();
        $totalStock = BukuNonTeks::active()->sum('stok');
        $visitorsToday = KunjunganPerpus::today()->count();
        $activeLoans = PeminjamanBuku::dipinjam()->count();

        // 3. Cek Status Peminjaman (Self Service Siswa/Guru)
        $loanResults = null;
        if ($request->filled('cek_identitas')) {
            $keyword = trim($request->cek_identitas);
            $loanResults = PeminjamanBuku::where('nomor_identitas', $keyword)
                ->orWhere('kode_transaksi', $keyword)
                ->orWhere('nama_peminjam', 'like', '%' . $keyword . '%')
                ->latest('tanggal_pinjam')
                ->take(10)
                ->get();
        }

        // 4. Daftar Pengunjung Hari Ini (Live feed ringkas)
        $recentVisitors = KunjunganPerpus::today()
            ->latest('id')
            ->take(5)
            ->get();

        return view('pages.perpustakaan.index', compact(
            'books',
            'categories',
            'totalBooks',
            'totalStock',
            'visitorsToday',
            'activeLoans',
            'loanResults',
            'recentVisitors'
        ));
    }

    public function storeKunjungan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pengunjung' => ['required', 'string', 'max:255'],
            'jenis_pengunjung' => ['required', 'string', 'max:50'],
            'nomor_identitas' => ['nullable', 'string', 'max:50'],
            'kelas_instansi' => ['nullable', 'string', 'max:100'],
            'tujuan_kunjungan' => ['required', 'string', 'max:100'],
            'keperluan' => ['nullable', 'string', 'max:500'],
        ], [
            'nama_pengunjung.required' => 'Nama lengkap pengunjung wajib diisi.',
            'jenis_pengunjung.required' => 'Kategori pengunjung wajib dipilih.',
            'tujuan_kunjungan.required' => 'Tujuan kunjungan wajib dipilih.',
        ]);

        KunjunganPerpus::create([
            'tanggal_kunjungan' => Carbon::today(),
            'waktu_kunjungan' => Carbon::now()->format('H:i:s'),
            'nama_pengunjung' => $validated['nama_pengunjung'],
            'nomor_identitas' => $validated['nomor_identitas'] ?? null,
            'jenis_pengunjung' => $validated['jenis_pengunjung'],
            'kelas_instansi' => $validated['kelas_instansi'] ?? null,
            'tujuan_kunjungan' => $validated['tujuan_kunjungan'],
            'keperluan' => $validated['keperluan'] ?? null,
        ]);

        return redirect()->route('perpustakaan.index', ['#presensi-section'])
            ->with('success_kunjungan', 'Terima kasih, ' . $validated['nama_pengunjung'] . '! Presensi kunjungan perpustakaan Anda berhasil dicatat.');
    }
}
