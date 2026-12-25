@extends('layouts.app')

@section('title', 'Perpustakaan & Sirkulasi Buku - ' . ($settings->school_name ?? 'Website Sekolah'))

@section('content')
    <!-- Banner Header Perpustakaan -->
    <div class="py-14 sm:py-18 bg-[#0B1528] text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(#ffffff12_1px,transparent_1px)] [background-size:24px_24px] pointer-events-none"></div>
        <div class="absolute -top-24 -left-24 w-80 h-80 rounded-full bg-violet-600/20 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -right-24 w-80 h-80 rounded-full bg-sky-500/20 blur-3xl pointer-events-none"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 z-10 text-center">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-blue-900/70 border border-sky-400/30 text-amber-300 text-xs font-bold uppercase tracking-wider mb-4 shadow-xs">
                <span class="w-2 h-2 rounded-full bg-amber-400 animate-ping"></span>
                <span>Layanan Perpustakaan & Literasi Digital</span>
            </span>
            <h1 class="font-display text-3xl sm:text-5xl font-black tracking-tight text-white">
                Perpustakaan & Pojok Baca
            </h1>
            <p class="text-slate-300 text-xs sm:text-sm max-w-2xl mx-auto font-normal mt-3 leading-relaxed">
                Pusat sirkulasi peminjaman buku, buku tamu digital pengunjung, serta katalog literasi inklusif bagi seluruh peserta didik dan pengajar {{ $settings->school_name ?? 'sekolah' }}.
            </p>

            <!-- Quick Stats Badges -->
            <div class="mt-8 grid grid-cols-2 sm:grid-cols-4 gap-3 max-w-4xl mx-auto text-xs">
                <div class="p-3 rounded-2xl bg-white/10 backdrop-blur-sm border border-white/10 text-slate-200 flex flex-col items-center">
                    <span class="text-xl sm:text-2xl font-black text-white">{{ number_format($totalBooks) }}</span>
                    <span class="text-[11px] text-slate-400 mt-0.5">Judul Buku</span>
                </div>
                <div class="p-3 rounded-2xl bg-white/10 backdrop-blur-sm border border-white/10 text-slate-200 flex flex-col items-center">
                    <span class="text-xl sm:text-2xl font-black text-amber-400">{{ number_format($totalStock) }}</span>
                    <span class="text-[11px] text-slate-400 mt-0.5">Eksemplar Fisik</span>
                </div>
                <div class="p-3 rounded-2xl bg-white/10 backdrop-blur-sm border border-white/10 text-slate-200 flex flex-col items-center">
                    <span class="text-xl sm:text-2xl font-black text-emerald-400">{{ number_format($visitorsToday) }}</span>
                    <span class="text-[11px] text-slate-400 mt-0.5">Pengunjung Hari Ini</span>
                </div>
                <div class="p-3 rounded-2xl bg-white/10 backdrop-blur-sm border border-white/10 text-slate-200 flex flex-col items-center">
                    <span class="text-xl sm:text-2xl font-black text-sky-400">{{ number_format($activeLoans) }}</span>
                    <span class="text-[11px] text-slate-400 mt-0.5">Buku Sedang Dipinjam</span>
                </div>
            </div>

            <!-- Quick Action Links -->
            <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                <a href="#presensi-section"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs transition shadow-lg shadow-amber-500/20">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    <span>Isi Buku Tamu Kunjungan</span>
                </a>
                <a href="#cek-pinjam-section"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold text-xs transition">
                    <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <span>Cek Status Peminjaman</span>
                </a>
                <a href="#katalog-section"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold text-xs transition">
                    <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    <span>Katalog Buku</span>
                </a>
            </div>
        </div>
    </div>

    <!-- MAIN BODY -->
    <div class="py-12 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">

            <!-- SECTION 1: BUKU TAMU KUNJUNGAN DIGITAL -->
            <section id="presensi-section" class="scroll-mt-24">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                    
                    <!-- Left: Form Input Presensi Kunjungan -->
                    <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center text-lg shrink-0">
                                📝
                            </div>
                            <div>
                                <h2 class="font-display text-xl sm:text-2xl font-black text-slate-900">Buku Tamu Kunjungan Perpustakaan</h2>
                                <p class="text-xs text-slate-500">Silakan catat kehadiran Anda saat berkunjung ke perpustakaan sekolah</p>
                            </div>
                        </div>

                        @if(session('success_kunjungan'))
                            <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-start gap-3 text-emerald-800 text-xs">
                                <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <div>
                                    <p class="font-bold">{{ session('success_kunjungan') }}</p>
                                    <p class="text-emerald-700 mt-0.5">Selamat menikmati waktu membaca dan belajar di perpustakaan!</p>
                                </div>
                            </div>
                        @endif

                        <form action="{{ route('perpustakaan.kunjungan.store') }}" method="POST" class="space-y-4">
                            @csrf

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap Pengunjung <span class="text-rose-500">*</span></label>
                                <input type="text" name="nama_pengunjung" value="{{ old('nama_pengunjung') }}" required
                                       placeholder="Ketik nama lengkap Anda..."
                                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                @error('nama_pengunjung') <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori Pengunjung <span class="text-rose-500">*</span></label>
                                    <select name="jenis_pengunjung" required
                                            class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                        <option value="Siswa" {{ old('jenis_pengunjung') === 'Siswa' ? 'selected' : '' }}>Siswa / Peserta Didik</option>
                                        <option value="Guru" {{ old('jenis_pengunjung') === 'Guru' ? 'selected' : '' }}>Guru / Tenaga Pendidik</option>
                                        <option value="Tenaga Kependidikan" {{ old('jenis_pengunjung') === 'Tenaga Kependidikan' ? 'selected' : '' }}>Tenaga Kependidikan / Staf TU</option>
                                        <option value="Orang Tua / Wali" {{ old('jenis_pengunjung') === 'Orang Tua / Wali' ? 'selected' : '' }}>Orang Tua / Wali Murid</option>
                                        <option value="Umum" {{ old('jenis_pengunjung') === 'Umum' ? 'selected' : '' }}>Tamu / Umum</option>
                                    </select>
                                    @error('jenis_pengunjung') <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">NISN / NIP (Opsional)</label>
                                    <input type="text" name="nomor_identitas" value="{{ old('nomor_identitas') }}"
                                           placeholder="Nomor induk / NISN..."
                                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kelas / Bagian Asal</label>
                                    <input type="text" name="kelas_instansi" value="{{ old('kelas_instansi') }}"
                                           placeholder="Contoh: Kelas 8 SMPLB / Guru Kelas"
                                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Tujuan Kunjungan <span class="text-rose-500">*</span></label>
                                    <select name="tujuan_kunjungan" required
                                            class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                        <option value="Membaca Buku" {{ old('tujuan_kunjungan') === 'Membaca Buku' ? 'selected' : '' }}>Membaca Buku / Literasi</option>
                                        <option value="Meminjam Buku" {{ old('tujuan_kunjungan') === 'Meminjam Buku' ? 'selected' : '' }}>Meminjam Buku</option>
                                        <option value="Mengembalikan Buku" {{ old('tujuan_kunjungan') === 'Mengembalikan Buku' ? 'selected' : '' }}>Mengembalikan Buku</option>
                                        <option value="Mengerjakan Tugas / Belajar" {{ old('tujuan_kunjungan') === 'Mengerjakan Tugas / Belajar' ? 'selected' : '' }}>Mengerjakan Tugas / Belajar Mandiri</option>
                                        <option value="Akses Komputer & Internet" {{ old('tujuan_kunjungan') === 'Akses Komputer & Internet' ? 'selected' : '' }}>Akses Komputer & E-Library</option>
                                        <option value="Kegiatan Literasi" {{ old('tujuan_kunjungan') === 'Kegiatan Literasi' ? 'selected' : '' }}>Kegiatan Literasi / Pojok Baca</option>
                                        <option value="Lainnya" {{ old('tujuan_kunjungan') === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                    </select>
                                    @error('tujuan_kunjungan') <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Keperluan / Keterangan Tambahan (Opsional)</label>
                                <textarea name="keperluan" rows="2"
                                          placeholder="Tuliskan catatan singkat jika ada..."
                                          class="w-full px-4 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">{{ old('keperluan') }}</textarea>
                            </div>

                            <button type="submit"
                                    class="w-full py-3 rounded-xl bg-blue-900 hover:bg-blue-800 text-white font-bold text-xs transition shadow-md shadow-blue-900/20 flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>Kirim Presensi Kehadiran</span>
                            </button>
                        </form>
                    </div>

                    <!-- Right: Info Layanan & Live Feed Pengunjung -->
                    <div class="lg:col-span-5 space-y-6">
                        <!-- Card Jam Layanan -->
                        <div class="bg-gradient-to-br from-blue-900 to-indigo-950 text-white rounded-3xl p-6 sm:p-7 shadow-sm">
                            <h3 class="font-display font-black text-lg text-white mb-2 flex items-center gap-2">
                                <span>🕒</span> Jam Operasional Layanan
                            </h3>
                            <div class="space-y-2 text-xs text-slate-200 mt-4">
                                <div class="flex justify-between py-1.5 border-b border-white/10">
                                    <span>Senin - Kamis</span>
                                    <span class="font-bold text-amber-300">07.30 - 14.30 WIB</span>
                                </div>
                                <div class="flex justify-between py-1.5 border-b border-white/10">
                                    <span>Jumat</span>
                                    <span class="font-bold text-amber-300">07.30 - 11.30 WIB</span>
                                </div>
                                <div class="flex justify-between py-1.5">
                                    <span>Sabtu, Minggu & Libur</span>
                                    <span class="font-bold text-rose-300">Tutup</span>
                                </div>
                            </div>
                            <div class="mt-5 p-3 rounded-2xl bg-white/10 text-[11px] text-slate-300 flex items-start gap-2">
                                <span>💡</span>
                                <p>Siswa dapat meminjam maksimal <strong>2 buku</strong> selama <strong>7 hari</strong> kalender dan dapat diperpanjang satu kali.</p>
                            </div>
                        </div>

                        <!-- Card Live Pengunjung Hari Ini -->
                        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
                            <h3 class="font-display font-black text-sm text-slate-900 mb-3 flex items-center justify-between">
                                <span class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                    <span>Pengunjung Terkini Hari Ini</span>
                                </span>
                                <span class="text-xs text-slate-500 font-normal">{{ $visitorsToday }} Orang</span>
                            </h3>

                            @if($recentVisitors->count() > 0)
                                <div class="divide-y divide-slate-100 text-xs">
                                    @foreach($recentVisitors as $visitor)
                                        <div class="py-2.5 flex items-center justify-between">
                                            <div>
                                                <p class="font-bold text-slate-800">{{ $visitor->nama_pengunjung }}</p>
                                                <p class="text-[10px] text-slate-400">{{ $visitor->kelas_instansi ?? $visitor->jenis_pengunjung }} • {{ $visitor->tujuan_kunjungan }}</p>
                                            </div>
                                            <span class="text-[10px] font-mono px-2 py-0.5 rounded-md bg-slate-100 text-slate-600">
                                                {{ substr($visitor->waktu_kunjungan, 0, 5) }} WIB
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-6 text-xs text-slate-400">
                                    Belum ada catatan pengunjung hari ini. Jadilah yang pertama!
                                </div>
                            @endif
                        </div>
                    </div>

                </div>
            </section>

            <!-- SECTION 2: CEK STATUS PEMINJAMAN BUKU -->
            <section id="cek-pinjam-section" class="scroll-mt-24">
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm">
                    <div class="max-w-2xl mx-auto text-center mb-6">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sky-100 text-sky-800 text-[11px] font-bold mb-2">
                            <span>🔍</span> Layanan Mandiri Peminjam
                        </span>
                        <h2 class="font-display text-2xl font-black text-slate-900">Cek Status Peminjaman Buku</h2>
                        <p class="text-xs text-slate-500 mt-1">Ketikkan NISN, NIP, Nomor Transaksi, atau Nama Lengkap untuk mengecek buku yang sedang Anda pinjam</p>

                        <form action="{{ route('perpustakaan.index') }}#cek-pinjam-section" method="GET" class="mt-5 flex gap-2">
                            <input type="text" name="cek_identitas" value="{{ request('cek_identitas') }}" required
                                   placeholder="Masukkan NISN / NIP / Nama Lengkap..."
                                   class="flex-1 px-4 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <button type="submit"
                                    class="px-5 py-2.5 rounded-xl bg-blue-900 hover:bg-blue-800 text-white font-bold text-xs transition shrink-0">
                                Cek Riwayat
                            </button>
                        </form>
                    </div>

                    @if(request()->filled('cek_identitas'))
                        <div class="mt-8 pt-6 border-t border-slate-100">
                            <h3 class="text-xs font-bold text-slate-700 mb-3">
                                Hasil Pencarian untuk: <span class="text-blue-900 font-black">"{{ request('cek_identitas') }}"</span>
                            </h3>

                            @if($loanResults && $loanResults->count() > 0)
                                <div class="overflow-x-auto">
                                    <table class="w-full text-left text-xs">
                                        <thead>
                                            <tr class="bg-slate-50 text-slate-600 font-bold border-b border-slate-200">
                                                <th class="py-3 px-3">Kode Pinjam</th>
                                                <th class="py-3 px-3">Judul Buku</th>
                                                <th class="py-3 px-3">Peminjam</th>
                                                <th class="py-3 px-3">Tgl Pinjam</th>
                                                <th class="py-3 px-3">Jatuh Tempo</th>
                                                <th class="py-3 px-3">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100">
                                            @foreach($loanResults as $loan)
                                                <tr class="hover:bg-slate-50/70">
                                                    <td class="py-3 px-3 font-mono font-bold text-slate-800">{{ $loan->kode_transaksi }}</td>
                                                    <td class="py-3 px-3 font-medium text-slate-900">{{ $loan->judul_buku }}</td>
                                                    <td class="py-3 px-3">{{ $loan->nama_peminjam }} ({{ $loan->kelas_jurusan ?? '-' }})</td>
                                                    <td class="py-3 px-3 text-slate-600">{{ $loan->tanggal_pinjam?->format('d M Y') }}</td>
                                                    <td class="py-3 px-3 {{ $loan->isOverdue() ? 'font-bold text-rose-600' : 'text-slate-600' }}">
                                                        {{ $loan->tanggal_jatuh_tempo?->format('d M Y') }}
                                                        @if($loan->isOverdue())
                                                            <span class="block text-[10px] text-rose-500 font-normal">Harap segera dikembalikan!</span>
                                                        @endif
                                                    </td>
                                                    <td class="py-3 px-3">
                                                        @if($loan->status === 'dikembalikan')
                                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Sudah Kembali</span>
                                                        @elseif($loan->isOverdue())
                                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800 animate-pulse">Terlambat</span>
                                                        @else
                                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">Sedang Dipinjam</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="p-6 text-center text-xs text-slate-500 bg-slate-50 rounded-2xl">
                                    Tidak ditemukan catatan peminjaman dengan kata kunci tersebut.
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </section>

            <!-- SECTION 3: KATALOG KOLEKSI BUKU -->
            <section id="katalog-section" class="scroll-mt-24">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                    <div>
                        <span class="text-xs font-bold text-blue-900 tracking-wider uppercase">Koleksi Literasi</span>
                        <h2 class="font-display text-2xl sm:text-3xl font-black text-slate-900 mt-1">Katalog Buku Perpustakaan</h2>
                    </div>

                    <!-- Search Form -->
                    <form action="{{ route('perpustakaan.index') }}#katalog-section" method="GET" class="flex gap-2">
                        @if(request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul, pengarang, rak..."
                               class="px-4 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-blue-500">
                        <button type="submit" class="px-4 py-2 rounded-xl bg-blue-900 text-white font-bold text-xs hover:bg-blue-800">
                            Cari
                        </button>
                    </form>
                </div>

                <!-- Category Pills -->
                <div class="flex flex-wrap items-center gap-2 mb-8">
                    <a href="{{ route('perpustakaan.index', array_filter(['q' => request('q')])) }}#katalog-section"
                       class="px-3.5 py-2 rounded-xl text-xs font-bold transition {{ !request('category') ? 'bg-blue-900 text-white shadow-sm' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200' }}">
                        Semua Kategori
                    </a>
                    @foreach($categories as $cat)
                        <a href="{{ route('perpustakaan.index', array_filter(['category' => $cat, 'q' => request('q')])) }}#katalog-section"
                           class="px-3.5 py-2 rounded-xl text-xs font-bold transition {{ request('category') === $cat ? 'bg-blue-900 text-white shadow-sm' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200' }}">
                            {{ $cat }}
                        </a>
                    @endforeach
                </div>

                <!-- Book Cards Grid -->
                @if($books->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                        @foreach($books as $book)
                            <div class="bg-white rounded-3xl p-4 border border-slate-200/80 shadow-xs hover:shadow-md transition flex flex-col justify-between group">
                                <div>
                                    <!-- Cover Image -->
                                    <div class="aspect-[3/4] w-full rounded-2xl bg-slate-100 overflow-hidden relative mb-3.5">
                                        @if($book->cover_image)
                                            <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}"
                                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                        @else
                                            <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-blue-950 to-slate-900 text-white p-4 text-center">
                                                <span class="text-3xl mb-2">📖</span>
                                                <span class="text-xs font-bold line-clamp-3">{{ $book->title }}</span>
                                            </div>
                                        @endif

                                        @if($book->lokasi_rak)
                                            <span class="absolute top-2.5 left-2.5 px-2.5 py-1 rounded-lg bg-black/70 backdrop-blur-md text-[10px] font-bold text-white flex items-center gap-1">
                                                <span>📍</span> {{ $book->lokasi_rak }}
                                            </span>
                                        @endif
                                    </div>

                                    <span class="px-2.5 py-0.5 rounded-md bg-blue-50 text-blue-900 font-bold text-[10px] mb-2 inline-block">
                                        {{ $book->category }}
                                    </span>

                                    <h3 class="font-display font-bold text-sm text-slate-900 line-clamp-2 leading-snug group-hover:text-blue-900 transition">
                                        {{ $book->title }}
                                    </h3>

                                    <p class="text-[11px] text-slate-500 mt-1">
                                        {{ $book->author ?? 'Penulis tidak disebutkan' }} {{ $book->published_year ? ' (' . $book->published_year . ')' : '' }}
                                    </p>
                                </div>

                                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between">
                                    <div class="text-[10px]">
                                        <span class="text-slate-400">Stok:</span>
                                        <span class="font-bold {{ $book->stok_tersedia > 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                            {{ $book->stok_tersedia }} Tersedia
                                        </span>
                                    </div>

                                    @if($book->file_path)
                                        <a href="{{ route('buku-non-teks.download', $book->slug) }}"
                                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-blue-900 text-white text-[11px] font-bold hover:bg-blue-800 transition">
                                            <span>Baca Digital</span>
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                        </a>
                                    @else
                                        <span class="text-[10px] text-slate-400 font-medium italic">
                                            Fisik di Rak
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-8">
                        {{ $books->links() }}
                    </div>
                @else
                    <div class="text-center py-12 bg-white rounded-3xl border border-slate-200">
                        <span class="text-4xl">📚</span>
                        <h3 class="font-bold text-sm text-slate-800 mt-2">Belum ada buku pada pencarian ini</h3>
                        <p class="text-xs text-slate-400 mt-1">Silakan coba kata kunci lain atau pilih semua kategori.</p>
                    </div>
                @endif
            </section>

        </div>
    </div>
@endsection
