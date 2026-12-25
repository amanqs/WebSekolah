<x-filament-widgets::widget>
    @php
        $stats = $this->getViewData();
    @endphp

    <x-filament::section icon="heroicon-o-bolt">
        <x-slot name="heading">
            Pusat Aksi Cepat Administrator
        </x-slot>

        <x-slot name="description">
            Pintasan praktis untuk mengelola operasional dan konten harian sekolah
        </x-slot>

        <x-slot name="headerEnd">
            <x-filament::button
                :href="route('home')"
                tag="a"
                target="_blank"
                color="gray"
                size="sm"
                icon="heroicon-m-arrow-top-right-on-square"
                icon-position="after"
            >
                Website Publik
            </x-filament::button>
        </x-slot>

        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-8 mt-2">
            <!-- 1. Tulis Berita -->
            <a href="{{ \App\Filament\Resources\PostResource::getUrl('create') }}"
               class="group flex flex-col items-center justify-center p-3.5 rounded-xl border border-gray-200 dark:border-white/10 bg-gray-50/70 dark:bg-white/5 hover:bg-blue-50/70 dark:hover:bg-blue-950/40 hover:border-blue-400 dark:hover:border-blue-500 transition text-center">
                <div class="w-10 h-10 rounded-xl bg-blue-100 dark:bg-blue-900/60 text-blue-600 dark:text-blue-300 flex items-center justify-center text-lg group-hover:scale-110 transition-transform">
                    ✍️
                </div>
                <span class="text-xs font-bold text-gray-900 dark:text-white mt-2 group-hover:text-blue-600 dark:group-hover:text-blue-400">Tulis Berita</span>
                <span class="text-[10px] text-gray-500 dark:text-gray-400 mt-0.5">{{ $stats['total_posts'] }} Artikel</span>
            </a>

            <!-- 2. Pendaftar PPDB -->
            <a href="{{ \App\Filament\Resources\PpdbRegistrationResource::getUrl('index') }}"
               class="group flex flex-col items-center justify-center p-3.5 rounded-xl border border-gray-200 dark:border-white/10 bg-gray-50/70 dark:bg-white/5 hover:bg-amber-50/70 dark:hover:bg-amber-950/40 hover:border-amber-400 dark:hover:border-amber-500 transition text-center relative">
                @if($stats['pending_ppdb_count'] > 0)
                    <span class="absolute top-2 right-2 px-1.5 py-0.5 rounded-full bg-amber-500 text-white font-black text-[9px] animate-pulse">
                        {{ $stats['pending_ppdb_count'] }}
                    </span>
                @endif
                <div class="w-10 h-10 rounded-xl bg-amber-100 dark:bg-amber-900/60 text-amber-600 dark:text-amber-300 flex items-center justify-center text-lg group-hover:scale-110 transition-transform">
                    🎓
                </div>
                <span class="text-xs font-bold text-gray-900 dark:text-white mt-2 group-hover:text-amber-600 dark:group-hover:text-amber-400">Pendaftar PPDB</span>
                <span class="text-[10px] text-gray-500 dark:text-gray-400 mt-0.5">{{ $stats['pending_ppdb_count'] > 0 ? $stats['pending_ppdb_count'] . ' Menunggu' : 'Terverifikasi' }}</span>
            </a>

            <!-- 3. Guru & Tendik -->
            <a href="{{ \App\Filament\Resources\TeacherResource::getUrl('index') }}"
               class="group flex flex-col items-center justify-center p-3.5 rounded-xl border border-gray-200 dark:border-white/10 bg-gray-50/70 dark:bg-white/5 hover:bg-emerald-50/70 dark:hover:bg-emerald-950/40 hover:border-emerald-400 dark:hover:border-emerald-500 transition text-center">
                <div class="w-10 h-10 rounded-xl bg-emerald-100 dark:bg-emerald-900/60 text-emerald-600 dark:text-emerald-300 flex items-center justify-center text-lg group-hover:scale-110 transition-transform">
                    👨‍🏫
                </div>
                <span class="text-xs font-bold text-gray-900 dark:text-white mt-2 group-hover:text-emerald-600 dark:group-hover:text-emerald-400">Guru & Tendik</span>
                <span class="text-[10px] text-gray-500 dark:text-gray-400 mt-0.5">{{ $stats['total_teachers'] }} Pengajar</span>
            </a>

            <!-- 4. Koleksi E-Book -->
            <a href="{{ \App\Filament\Resources\BukuNonTeksResource::getUrl('index') }}"
               class="group flex flex-col items-center justify-center p-3.5 rounded-xl border border-gray-200 dark:border-white/10 bg-gray-50/70 dark:bg-white/5 hover:bg-teal-50/70 dark:hover:bg-teal-950/40 hover:border-teal-400 dark:hover:border-teal-500 transition text-center">
                <div class="w-10 h-10 rounded-xl bg-teal-100 dark:bg-teal-900/60 text-teal-600 dark:text-teal-300 flex items-center justify-center text-lg group-hover:scale-110 transition-transform">
                    📚
                </div>
                <span class="text-xs font-bold text-gray-900 dark:text-white mt-2 group-hover:text-teal-600 dark:group-hover:text-teal-400">Koleksi E-Book</span>
                <span class="text-[10px] text-gray-500 dark:text-gray-400 mt-0.5">{{ $stats['total_buku'] }} Judul</span>
            </a>

            <!-- 5. Sirkulasi Peminjaman Buku -->
            <a href="{{ \App\Filament\Resources\PeminjamanBukuResource::getUrl('index') }}"
               class="group flex flex-col items-center justify-center p-3.5 rounded-xl border border-gray-200 dark:border-white/10 bg-gray-50/70 dark:bg-white/5 hover:bg-rose-50/70 dark:hover:bg-rose-950/40 hover:border-rose-400 dark:hover:border-rose-500 transition text-center relative">
                @if(($stats['total_pinjam_aktif'] ?? 0) > 0)
                    <span class="absolute top-2 right-2 px-1.5 py-0.5 rounded-full bg-rose-500 text-white font-black text-[9px]">
                        {{ $stats['total_pinjam_aktif'] }}
                    </span>
                @endif
                <div class="w-10 h-10 rounded-xl bg-rose-100 dark:bg-rose-900/60 text-rose-600 dark:text-rose-300 flex items-center justify-center text-lg group-hover:scale-110 transition-transform">
                    📖
                </div>
                <span class="text-xs font-bold text-gray-900 dark:text-white mt-2 group-hover:text-rose-600 dark:group-hover:text-rose-400">Pinjam Buku</span>
                <span class="text-[10px] text-gray-500 dark:text-gray-400 mt-0.5">{{ $stats['total_pinjam_aktif'] ?? 0 }} Dipinjam</span>
            </a>

            <!-- 6. Buku Tamu Kunjungan Perpus -->
            <a href="{{ \App\Filament\Resources\KunjunganPerpusResource::getUrl('index') }}"
               class="group flex flex-col items-center justify-center p-3.5 rounded-xl border border-gray-200 dark:border-white/10 bg-gray-50/70 dark:bg-white/5 hover:bg-sky-50/70 dark:hover:bg-sky-950/40 hover:border-sky-400 dark:hover:border-sky-500 transition text-center">
                <div class="w-10 h-10 rounded-xl bg-sky-100 dark:bg-sky-900/60 text-sky-600 dark:text-sky-300 flex items-center justify-center text-lg group-hover:scale-110 transition-transform">
                    📋
                </div>
                <span class="text-xs font-bold text-gray-900 dark:text-white mt-2 group-hover:text-sky-600 dark:group-hover:text-sky-400">Kunjungan Perpus</span>
                <span class="text-[10px] text-gray-500 dark:text-gray-400 mt-0.5">{{ $stats['total_kunjungan_hari_ini'] ?? 0 }} Hari Ini</span>
            </a>

            <!-- 7. Generator SPT & SPPD -->
            @if(auth()->user()?->hasAnyRole(['Super Admin', 'Admin Web']))
            <a href="{{ route('surat.index') }}"
               class="group flex flex-col items-center justify-center p-3.5 rounded-xl border border-gray-200 dark:border-white/10 bg-gray-50/70 dark:bg-white/5 hover:bg-blue-50/70 dark:hover:bg-blue-950/40 hover:border-blue-400 dark:hover:border-blue-500 transition text-center">
                <div class="w-10 h-10 rounded-xl bg-blue-100 dark:bg-blue-900/60 text-blue-600 dark:text-blue-300 flex items-center justify-center text-lg group-hover:scale-110 transition-transform">
                    📄
                </div>
                <span class="text-xs font-bold text-gray-900 dark:text-white mt-2 group-hover:text-blue-600 dark:group-hover:text-blue-400">SPT & SPPD</span>
                <span class="text-[10px] text-gray-500 dark:text-gray-400 mt-0.5">{{ $stats['total_surat'] ?? 0 }} Surat</span>
            </a>
            @endif

            <!-- 8. Pengaturan Sekolah -->
            @if(auth()->user()?->hasAnyRole(['Super Admin', 'Admin Web']))
            <a href="{{ \App\Filament\Pages\ManageSchoolSettings::getUrl() }}"
               class="group flex flex-col items-center justify-center p-3.5 rounded-xl border border-gray-200 dark:border-white/10 bg-gray-50/70 dark:bg-white/5 hover:bg-gray-100 dark:hover:bg-white/10 hover:border-gray-400 dark:hover:border-white/20 transition text-center">
                <div class="w-10 h-10 rounded-xl bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 flex items-center justify-center text-lg group-hover:scale-110 transition-transform">
                    ⚙️
                </div>
                <span class="text-xs font-bold text-gray-900 dark:text-white mt-2 group-hover:text-primary-600 dark:group-hover:text-primary-400">Pengaturan Web</span>
                <span class="text-[10px] text-gray-500 dark:text-gray-400 mt-0.5">Identitas & Warna</span>
            </a>
            @endif

            <!-- 8. Pengaturan Akun (Untuk Semua Admin) -->
            <a href="{{ \App\Filament\Pages\AccountSettings::getUrl() }}"
               class="group flex flex-col items-center justify-center p-3.5 rounded-xl border border-gray-200 dark:border-white/10 bg-gray-50/70 dark:bg-white/5 hover:bg-indigo-50/70 dark:hover:bg-indigo-950/40 hover:border-indigo-400 dark:hover:border-indigo-500 transition text-center">
                <div class="w-10 h-10 rounded-xl bg-indigo-100 dark:bg-indigo-900/60 text-indigo-600 dark:text-indigo-300 flex items-center justify-center text-lg group-hover:scale-110 transition-transform">
                    👤
                </div>
                <span class="text-xs font-bold text-gray-900 dark:text-white mt-2 group-hover:text-indigo-600 dark:group-hover:text-indigo-400">Pengaturan Akun</span>
                <span class="text-[10px] text-gray-500 dark:text-gray-400 mt-0.5">Email & Password</span>
            </a>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
