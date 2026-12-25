@extends('layouts.app')

@section('title', 'Generator SPT, SPPD & Pemberitahuan - ' . ($settings->school_name ?? 'Website Sekolah'))

@section('content')
<style>
    /* Scoped Official Document Paper Preview Styling */
    .surat-paper {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 0.75rem;
        padding: 22px 24px;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 12px;
        color: #000000;
        box-shadow: inset 0 0 0 1px #f1f5f9;
        max-height: 76vh;
        overflow-y: auto;
        line-height: 1.45;
    }

    .surat-kop-wrap {
        display: grid;
        grid-template-columns: 54px 1fr 54px;
        align-items: center;
        gap: 8px;
        border-bottom: 3px double #000000;
        padding-bottom: 8px;
        margin-bottom: 12px;
    }

    .surat-kop-logo {
        width: 50px;
        height: 54px;
        object-fit: contain;
    }

    .surat-kop-text {
        text-align: center;
    }

    .surat-kop-text .k1 { font-size: 11.5px; font-weight: 700; }
    .surat-kop-text .k2 { font-size: 12.5px; font-weight: 700; }
    .surat-kop-text .k3 { font-size: 14.5px; font-weight: 700; }
    .surat-kop-text .k4 { font-size: 9px; line-height: 1.3; }

    .surat-doc-title {
        text-align: center;
        font-weight: 700;
        font-size: 14px;
        text-decoration: underline;
        margin-top: 4px;
    }

    .surat-doc-nomor {
        text-align: center;
        font-size: 11.5px;
        margin-bottom: 14px;
    }

    .surat-table-plain {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 10px;
    }

    .surat-table-plain td {
        vertical-align: top;
        padding: 2px 4px;
        font-size: 11.5px;
    }

    .surat-sppd-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 12px;
    }

    .surat-sppd-table td {
        border: 1px solid #000000;
        padding: 4px 6px;
        vertical-align: top;
        font-size: 10.2px;
    }

    .surat-ttd-wrap {
        display: flex;
        justify-content: flex-end;
        margin-top: 14px;
    }

    .surat-ttd-box {
        width: 245px;
        font-size: 11.5px;
    }

    .surat-ttd-space {
        height: 44px;
    }

    @media print {
        body * {
            visibility: hidden !important;
        }
        .surat-print-target, .surat-print-target * {
            visibility: visible !important;
        }
        .surat-print-target {
            position: fixed !important;
            left: 0 !important;
            top: 0 !important;
            width: 100% !important;
            max-height: none !important;
            overflow: visible !important;
            border: none !important;
            box-shadow: none !important;
            padding: 10mm !important;
            margin: 0 !important;
            background: #ffffff !important;
        }
    }
</style>

<!-- Banner Header Generator Surat -->
<div class="py-12 sm:py-16 bg-[#0B1528] text-white relative overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(#ffffff12_1px,transparent_1px)] [background-size:24px_24px] pointer-events-none"></div>
    <div class="absolute -top-24 -left-24 w-80 h-80 rounded-full bg-blue-600/20 blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-24 -right-24 w-80 h-80 rounded-full bg-amber-500/15 blur-3xl pointer-events-none"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 z-10">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div>
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-blue-900/70 border border-sky-400/30 text-amber-300 text-xs font-bold uppercase tracking-wider mb-3 shadow-xs">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Administrasi Persuratan Dinas • Mode Admin</span>
                </div>
                <h1 class="font-display text-3xl sm:text-4xl font-black tracking-tight text-white">
                    Generator Surat Tugas & Perjalanan Dinas
                </h1>
                <p class="text-slate-300 text-xs sm:text-sm max-w-2xl font-normal mt-2 leading-relaxed">
                    {{ $pengaturan->nama_sekolah ?: ($settings->school_name ?? 'SLB Negeri Grobogan') }} — Buat dokumen SPT &amp; SPPD (.docx) sesuai template resmi dalam hitungan detik.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <span class="px-3 py-2 rounded-xl bg-white/10 border border-white/15 text-xs text-slate-200 font-semibold inline-flex items-center gap-2">
                    <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span>{{ auth()->user()->name }}</span>
                </span>
                <a href="{{ url('/admin') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs transition shadow-lg shadow-amber-500/20">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Kembali ke Panel Admin</span>
                </a>
            </div>
        </div>

        <!-- Quick Stats Badges -->
        <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
            <div class="p-3.5 rounded-2xl bg-white/10 backdrop-blur-sm border border-white/10 text-slate-200 flex flex-col">
                <span class="text-[11px] text-slate-400 font-semibold">Nomor SPT Terakhir Digunakan</span>
                <strong id="statLastSpt" class="text-sm sm:text-base font-black text-white font-mono mt-0.5 truncate">{{ $lastUsed['SPT']['nomor_lengkap'] ?? 'Belum ada' }}</strong>
                <span class="text-[11px] text-sky-300 mt-1">Berikutnya siap pakai: <strong id="statUrutSpt" class="text-white">#{{ $pengaturan->nomor_urut_spt }}</strong></span>
            </div>
            <div class="p-3.5 rounded-2xl bg-white/10 backdrop-blur-sm border border-white/10 text-slate-200 flex flex-col">
                <span class="text-[11px] text-slate-400 font-semibold">Nomor SPPD Terakhir Digunakan</span>
                <strong id="statLastSppd" class="text-sm sm:text-base font-black text-amber-300 font-mono mt-0.5 truncate">{{ $lastUsed['SPPD']['nomor_lengkap'] ?? 'Belum ada' }}</strong>
                <span class="text-[11px] text-sky-300 mt-1">Berikutnya siap pakai: <strong id="statUrutSppd" class="text-amber-300">#{{ $pengaturan->nomor_urut_sppd }}</strong></span>
            </div>
            <div class="p-3.5 rounded-2xl bg-white/10 backdrop-blur-sm border border-white/10 text-slate-200 flex flex-col justify-center">
                <span class="text-[11px] text-slate-400 font-semibold">Pegawai Tersimpan</span>
                <strong id="statPegawai" class="text-xl sm:text-2xl font-black text-emerald-400 mt-0.5">{{ $pegawaiCount }}</strong>
            </div>
            <div class="p-3.5 rounded-2xl bg-white/10 backdrop-blur-sm border border-white/10 text-slate-200 flex flex-col justify-center">
                <span class="text-[11px] text-slate-400 font-semibold">Total Surat Dibuat</span>
                <strong id="statRiwayat" class="text-xl sm:text-2xl font-black text-sky-400 mt-0.5">{{ $riwayatCount }}</strong>
            </div>
        </div>

        <!-- Sub-Navigation Tabs -->
        <div class="mt-7 flex flex-wrap gap-2">
            <button type="button" data-tab="tab-buat"
                    class="surat-nav-btn active px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all inline-flex items-center gap-2 bg-white text-blue-950 shadow-md">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Buat Surat</span>
            </button>
            <button type="button" data-tab="tab-pemberitahuan"
                    class="surat-nav-btn px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all inline-flex items-center gap-2 bg-white/10 text-white hover:bg-white/20 border border-white/15">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                <span>Surat Pemberitahuan</span>
            </button>
            <button type="button" data-tab="tab-nomor"
                    class="surat-nav-btn px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all inline-flex items-center gap-2 bg-white/10 text-white hover:bg-white/20 border border-white/15">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/></svg>
                <span>Manajemen Nomor Surat</span>
            </button>
            <button type="button" data-tab="tab-pegawai"
                    class="surat-nav-btn px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all inline-flex items-center gap-2 bg-white/10 text-white hover:bg-white/20 border border-white/15">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span>Data Pegawai</span>
            </button>
            <button type="button" data-tab="tab-riwayat"
                    class="surat-nav-btn px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all inline-flex items-center gap-2 bg-white/10 text-white hover:bg-white/20 border border-white/15">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Riwayat &amp; Pengaturan</span>
            </button>
        </div>
    </div>
</div>

<!-- MAIN WORKSPACE -->
<div class="py-10 bg-slate-50 min-h-[60vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- TAB 1: BUAT SURAT -->
        <section id="tab-buat" class="surat-tab-panel block">

            <!-- Result Box -->
            <div id="resultBox" class="hidden mb-6 rounded-3xl bg-emerald-50 border border-emerald-200 p-5 sm:p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <h3 class="font-display text-base sm:text-lg font-extrabold text-emerald-900">Dokumen Berhasil Dibuat</h3>
                    </div>
                    <button type="button" id="btnPrintFromResult"
                            class="px-3.5 py-2 rounded-xl bg-white hover:bg-emerald-100 text-emerald-800 border border-emerald-300 font-bold text-xs transition inline-flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        <span>Cetak Pratinjau</span>
                    </button>
                </div>
                <div id="resultFiles" class="space-y-2"></div>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-12 gap-7 items-start">
                <!-- LEFT FORM (7 cols) -->
                <div class="xl:col-span-7 space-y-6">

                    <!-- Card AI: Asisten AI Pembuat SPT / SPPD (Tahap 1 & 2) -->
                    <div id="sptAiCard" class="rounded-3xl border border-indigo-200 bg-gradient-to-br from-indigo-50/90 via-white to-sky-50/70 p-5 sm:p-6 shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-2.5 pb-3.5 border-b border-indigo-100">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-xl bg-indigo-700 text-white flex items-center justify-center shrink-0 shadow-xs">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                </div>
                                <div>
                                    <h2 class="font-display text-sm sm:text-base font-extrabold text-slate-900">Asisten AI Pembuat SPT &amp; SPPD</h2>
                                    <p class="text-[11px] text-slate-500">Ketik perintah singkat, tempel teks WA, atau unggah foto/PDF surat undangan dinas.</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button" id="sptAiStatusBtn"
                                        class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700 border border-slate-200 hover:bg-slate-200 transition">
                                    Memeriksa AI...
                                </button>
                                <button type="button" id="btnToggleSptAi"
                                        class="px-2.5 py-1 rounded-xl bg-white hover:bg-slate-100 text-slate-600 border border-slate-200 text-[11px] font-bold transition">
                                    Tutup
                                </button>
                            </div>
                        </div>

                        <div id="sptAiBody" class="mt-4 space-y-3">
                            <div>
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                                    <label for="sptAiPrompt" class="block text-xs font-bold text-slate-700">Instruksi Singkat atau Tempel Teks Undangan</label>
                                    <span class="text-[10px] font-semibold text-indigo-700">Tip: Bisa Ctrl+V screenshot undangan di sini</span>
                                </div>
                                <textarea id="sptAiPrompt" rows="3"
                                          placeholder="Contoh: Buatkan SPT dan SPPD Kepala Sekolah rapat koordinasi BOS di Dinas Pendidikan Semarang besok 2 hari&#10;Atau paste pesan WhatsApp / surat undangan lengkap..."
                                          class="w-full rounded-2xl border-indigo-200 bg-white text-sm focus:border-indigo-600 focus:ring-indigo-600/20"></textarea>
                            </div>

                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="text-[11px] font-bold text-slate-500 mr-1">Contoh cepat:</span>
                                <button type="button" class="spt-ai-chip px-2.5 py-1 rounded-full bg-white hover:bg-indigo-50 border border-indigo-200 text-[11px] font-semibold text-indigo-800 transition"
                                        data-prompt="Buatkan SPT dan SPPD untuk Kepala Sekolah mengikuti rapat koordinasi kedinasan di Semarang besok selama 2 hari">
                                    Rakor Luar Kota
                                </button>
                                <button type="button" class="spt-ai-chip px-2.5 py-1 rounded-full bg-white hover:bg-indigo-50 border border-indigo-200 text-[11px] font-semibold text-indigo-800 transition"
                                        data-prompt="Buatkan SPT untuk 1 guru mendampingi siswa mengurus aktivasi rekening PIP di Bank BNI Purwodadi hari ini">
                                    Aktivasi PIP (Bank)
                                </button>
                                <button type="button" class="spt-ai-chip px-2.5 py-1 rounded-full bg-white hover:bg-indigo-50 border border-indigo-200 text-[11px] font-semibold text-indigo-800 transition"
                                        data-prompt="Buatkan SPT untuk mengikuti bimtek peningkatan kompetensi guru di Purwodadi hari ini berdasarkan undangan dinas">
                                    Bimtek / Diklat
                                </button>
                            </div>

                            <div id="sptAiDropzone" class="rounded-2xl border border-dashed border-indigo-300 bg-white/80 p-3 flex flex-wrap items-center justify-between gap-3 transition">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-700 flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="text-xs font-bold text-slate-800 truncate">Unggah Foto / Screenshot / PDF Undangan Dinas (Opsional)</div>
                                        <div id="sptAiFilePreview" class="hidden text-[11px] font-semibold text-emerald-700 mt-0.5 truncate">
                                            Lampiran: <span id="sptAiFileName"></span>
                                        </div>
                                        <div class="text-[10px] text-slate-500">Format JPG, PNG, WEBP, atau PDF (maks. 5 MB)</div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <input type="file" id="sptAiFile" accept="image/jpeg,image/png,image/webp,application/pdf" class="hidden" />
                                    <button type="button" id="btnPickSptAiFile"
                                            class="px-3 py-1.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-900 border border-indigo-200 text-xs font-bold transition">
                                        Pilih File
                                    </button>
                                    <button type="button" id="btnClearSptAiFile"
                                            class="hidden px-2.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold transition">
                                        Hapus
                                    </button>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-2.5 pt-1">
                                <div id="sptAiFeedback" class="hidden flex-1 text-xs rounded-xl px-3 py-2 border"></div>
                                <div class="flex items-center gap-2 ml-auto">
                                    <button type="button" id="btnUndoSptAi"
                                            class="hidden px-3.5 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 text-xs font-bold transition">
                                        Urungkan Hasil AI
                                    </button>
                                    <button type="button" id="btnGenerateSptAi"
                                            class="px-4 py-2.5 rounded-xl bg-indigo-700 hover:bg-indigo-800 text-white text-xs sm:text-sm font-bold shadow-sm transition inline-flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                        <span>Buat Draf ke Form</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 1: Jenis Dokumen & Preset Cepat -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-3 pb-4 mb-5 border-b border-slate-100">
                            <h2 class="font-display text-base sm:text-lg font-extrabold text-slate-900">1. Jenis Dokumen &amp; Preset Cepat</h2>
                            <div class="flex flex-wrap gap-2">
                                <button type="button" id="btnSavePreset"
                                        class="px-3 py-1.5 rounded-xl bg-slate-50 hover:bg-blue-50 text-slate-700 hover:text-blue-900 border border-slate-200 text-xs font-bold transition">
                                    + Simpan Preset
                                </button>
                                <button type="button" id="btnResetForm"
                                        class="px-3 py-1.5 rounded-xl bg-slate-50 hover:bg-rose-50 text-slate-700 hover:text-rose-700 border border-slate-200 text-xs font-bold transition">
                                    Bersihkan Form
                                </button>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5" id="modePills">
                            <button type="button" data-mode="both"
                                    class="mode-pill active text-left p-3.5 rounded-2xl border-2 border-blue-700 bg-blue-50/70 transition cursor-pointer">
                                <strong class="block text-sm font-extrabold text-blue-900">SPT + SPPD</strong>
                                <span class="block text-[11px] text-slate-600 mt-0.5">Buat keduanya sekaligus</span>
                            </button>
                            <button type="button" data-mode="spt"
                                    class="mode-pill text-left p-3.5 rounded-2xl border-2 border-slate-200 bg-slate-50/60 hover:border-slate-300 transition cursor-pointer">
                                <strong class="block text-sm font-extrabold text-slate-800">Hanya SPT</strong>
                                <span class="block text-[11px] text-slate-500 mt-0.5">Surat Perintah Tugas</span>
                            </button>
                            <button type="button" data-mode="sppd"
                                    class="mode-pill text-left p-3.5 rounded-2xl border-2 border-slate-200 bg-slate-50/60 hover:border-slate-300 transition cursor-pointer">
                                <strong class="block text-sm font-extrabold text-slate-800">Hanya SPPD</strong>
                                <span class="block text-[11px] text-slate-500 mt-0.5">Perjalanan Dinas (2 Hal)</span>
                            </button>
                        </div>

                        <div class="mt-4">
                            <span class="block text-xs font-bold text-slate-500 mb-2">Preset Kegiatan Cepat:</span>
                            <div class="flex flex-wrap gap-2 items-center" id="presetBar"></div>
                        </div>
                    </div>

                    <!-- Card 2: Pegawai yang Ditugaskan -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-3 pb-4 mb-5 border-b border-slate-100">
                            <h2 class="font-display text-base sm:text-lg font-extrabold text-slate-900">2. Pegawai yang Ditugaskan</h2>
                            <button type="button" id="btnAddBlankPegawai"
                                    class="px-3 py-1.5 rounded-xl bg-slate-50 hover:bg-blue-50 text-slate-700 hover:text-blue-900 border border-slate-200 text-xs font-bold transition">
                                + Ketik Manual
                            </button>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-2.5 mb-4">
                            <select id="pegawaiSelect"
                                    class="flex-1 rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20">
                                <option value="">-- Pilih Pegawai dari Daftar --</option>
                            </select>
                            <button type="button" id="btnAddSelectedPegawai"
                                    class="px-5 py-2.5 rounded-xl bg-blue-900 hover:bg-blue-800 text-white text-xs sm:text-sm font-bold transition shadow-sm shrink-0">
                                Tambahkan
                            </button>
                        </div>

                        <div id="selectedPegawaiList" class="space-y-3"></div>

                        <div id="multiSppdOption" class="hidden mt-4 pt-4 border-t border-dashed border-slate-200">
                            <label for="sppdModeSelect" class="block text-xs font-bold text-slate-700 mb-1.5">Mode SPPD untuk Banyak Pegawai</label>
                            <select id="sppdModeSelect"
                                    class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20">
                                <option value="per_pegawai">Buat 1 SPPD terpisah untuk masing-masing pegawai (nomor otomatis berurutan)</option>
                                <option value="utama_dan_pengikut">Buat 1 SPPD saja (Pegawai 1 sebagai Pelaksana, lainnya sebagai Pengikut)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Card 3: Nomor Surat, Waktu & Tujuan -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
                        <div class="pb-4 mb-5 border-b border-slate-100">
                            <h2 class="font-display text-base sm:text-lg font-extrabold text-slate-900">3. Nomor Surat, Waktu &amp; Tujuan</h2>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div id="fieldNomorSpt">
                                <label for="nomorSpt" class="block text-xs font-bold text-slate-700 mb-1.5">Nomor SPT <span class="text-[10px] font-semibold text-emerald-700">(Otomatis Terintegrasi)</span></label>
                                <div class="flex gap-1.5">
                                    <input type="text" id="nomorSpt" placeholder="800.1.11.1/311/XII/2026"
                                           class="flex-1 rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20" />
                                    <button type="button" id="btnResetNomorSpt" title="Reset sesuai nomor urut & tanggal surat"
                                            class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                                        Auto
                                    </button>
                                </div>
                                <div id="hintNomorSpt" class="mt-1.5 text-[11px] text-slate-500"></div>
                            </div>

                            <div id="fieldNomorSppd">
                                <label for="nomorSppd" class="block text-xs font-bold text-slate-700 mb-1.5">Nomor SPPD <span class="text-[10px] font-semibold text-emerald-700">(Otomatis Terintegrasi)</span></label>
                                <div class="flex gap-1.5">
                                    <input type="text" id="nomorSppd" placeholder="000.1.3.3/309/XII/2026"
                                           class="flex-1 rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20" />
                                    <button type="button" id="btnResetNomorSppd" title="Reset sesuai nomor urut & tanggal surat"
                                            class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                                        Auto
                                    </button>
                                </div>
                                <div id="hintNomorSppd" class="mt-1.5 text-[11px] text-slate-500"></div>
                            </div>

                            <div>
                                <label for="tanggalSurat" class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Ditetapkan / Surat</label>
                                <input type="date" id="tanggalSurat"
                                       class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20" />
                            </div>

                            <div>
                                <label for="kotaPenetapan" class="block text-xs font-bold text-slate-700 mb-1.5">Tempat / Kota Penetapan</label>
                                <input type="text" id="kotaPenetapan" value="{{ $pengaturan->kota_penetapan ?: 'Grobogan' }}"
                                       class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20" />
                            </div>

                            <div>
                                <label for="tanggalMulai" class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Berangkat / Mulai</label>
                                <input type="date" id="tanggalMulai"
                                       class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20" />
                            </div>

                            <div>
                                <label for="tanggalSelesai" class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Kembali / Selesai</label>
                                <input type="date" id="tanggalSelesai"
                                       class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20" />
                            </div>

                            <div id="fieldHariTanggalSpt">
                                <label for="hariTanggalSpt" class="block text-xs font-bold text-slate-700 mb-1.5">Teks Hari / Tanggal (SPT)</label>
                                <input type="text" id="hariTanggalSpt" placeholder="Otomatis dari tanggal mulai & selesai"
                                       class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20" />
                            </div>

                            <div id="fieldLamaPerjalanan">
                                <label for="lamaPerjalanan" class="block text-xs font-bold text-slate-700 mb-1.5">Lamanya Perjalanan (SPPD)</label>
                                <input type="text" id="lamaPerjalanan" placeholder="Otomatis: 1 (satu) Hari"
                                       class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20" />
                            </div>

                            <div id="fieldDasar" class="sm:col-span-2">
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                                    <label for="dasar" class="block text-xs font-bold text-slate-700">Dasar Penugasan (SPT)</label>
                                    <div class="flex items-center gap-1.5">
                                        <button type="button" id="btnUndoRefineDasar" class="hidden text-[11px] font-bold text-slate-500 hover:text-slate-800 underline">Urungkan</button>
                                        <button type="button" id="btnRefineDasar"
                                                class="px-2.5 py-1 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-800 border border-indigo-200 text-[11px] font-bold transition">
                                            &#10024; Rapikan Bahasa AI
                                        </button>
                                    </div>
                                </div>
                                <textarea id="dasar" rows="2" placeholder="Contoh: Undangan Dinas Pendidikan Provinsi Jawa Tengah Nomor ... / Program Kerja Sekolah / PIP"
                                          class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20"></textarea>
                            </div>

                            <div class="sm:col-span-2">
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                                    <label for="maksud" class="block text-xs font-bold text-slate-700">Maksud Perjalanan / Uraian Tugas</label>
                                    <div class="flex items-center gap-1.5">
                                        <button type="button" id="btnUndoRefineMaksud" class="hidden text-[11px] font-bold text-slate-500 hover:text-slate-800 underline">Urungkan</button>
                                        <button type="button" id="btnRefineMaksud"
                                                class="px-2.5 py-1 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-800 border border-indigo-200 text-[11px] font-bold transition">
                                            &#10024; Rapikan Bahasa AI
                                        </button>
                                    </div>
                                </div>
                                <textarea id="maksud" rows="2" placeholder="Contoh: mengikuti kegiatan pendampingan penetapan predikat kinerja pegawai di RGTK / Aktivasi PIP"
                                          class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20"></textarea>
                                <p class="text-[11px] text-slate-500 mt-1">Untuk SPT otomatis diawali &ldquo;Untuk ... pada :&rdquo;. Untuk SPPD langsung mengisi kolom Maksud Perjalanan Dinas.</p>
                            </div>

                            <div>
                                <label for="tempatTujuan" class="block text-xs font-bold text-slate-700 mb-1.5">Tempat Tujuan</label>
                                <input type="text" id="tempatTujuan" placeholder="Contoh: BNI Purwodadi / Ramada Suites Hotel Solo"
                                       class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20" />
                            </div>

                            <div id="fieldAlatAngkut">
                                <label for="alatAngkut" class="block text-xs font-bold text-slate-700 mb-1.5">Alat Angkut yang Dipergunakan</label>
                                <input type="text" id="alatAngkut" value="{{ $pengaturan->alat_angkut_default ?: 'Travel' }}" placeholder="Travel / Kendaraan Pribadi / Bus / Kereta Api"
                                       class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20" />
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-t border-slate-100 space-y-2">
                            <label class="flex items-center gap-2.5 text-xs font-semibold text-slate-700 cursor-pointer">
                                <input type="checkbox" id="autoIncrement" checked class="rounded border-slate-300 text-blue-900 focus:ring-blue-600" />
                                <span>Naikkan nomor urut surat otomatis setelah dokumen dibuat</span>
                            </label>
                            <label id="rowCantumkanSpt" class="flex items-center gap-2.5 text-xs font-semibold text-slate-700 cursor-pointer">
                                <input type="checkbox" id="cantumkanSptDiSppd" class="rounded border-slate-300 text-blue-900 focus:ring-blue-600" />
                                <span>Cantumkan Nomor SPT secara otomatis pada kolom Keterangan SPPD</span>
                            </label>
                        </div>
                    </div>

                    <!-- Card 4: Rincian Tambahan & Penandatangan -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-3 pb-4 mb-5 border-b border-slate-100">
                            <h2 class="font-display text-base sm:text-lg font-extrabold text-slate-900">4. Rincian Tambahan &amp; Penandatangan</h2>
                            <select id="penandatanganQuickSelect"
                                    class="max-w-xs rounded-xl border-slate-300 text-xs font-semibold py-1.5 px-3 focus:border-blue-600 focus:ring-blue-600/20">
                                <option value="">-- Pilih Pejabat Penandatangan --</option>
                            </select>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div id="fieldTempatBerangkat">
                                <label for="tempatBerangkat" class="block text-xs font-bold text-slate-700 mb-1.5">Tempat Berangkat (SPPD Hal 1)</label>
                                <input type="text" id="tempatBerangkat" value="{{ $pengaturan->nama_sekolah }}"
                                       class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20" />
                            </div>

                            <div id="fieldTempatSingkat">
                                <label for="tempatKedudukanSingkat" class="block text-xs font-bold text-slate-700 mb-1.5">Tempat Kedudukan (SPPD Hal 2)</label>
                                <input type="text" id="tempatKedudukanSingkat" value="{{ $pengaturan->nama_singkat }}"
                                       class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20" />
                            </div>

                            <div id="fieldAnggaranInstansi">
                                <label for="anggaranInstansi" class="block text-xs font-bold text-slate-700 mb-1.5">Pembebanan Anggaran - Instansi</label>
                                <input type="text" id="anggaranInstansi" value="{{ $pengaturan->anggaran_instansi }}" placeholder="SLB Negeri Grobogan"
                                       class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20" />
                            </div>

                            <div id="fieldAnggaranAkun">
                                <label for="anggaranAkun" class="block text-xs font-bold text-slate-700 mb-1.5">Pembebanan Anggaran - Akun</label>
                                <input type="text" id="anggaranAkun" value="{{ $pengaturan->anggaran_akun }}"
                                       class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20" />
                            </div>

                            <div id="fieldTingkatBiaya">
                                <label for="tingkatBiaya" class="block text-xs font-bold text-slate-700 mb-1.5">Tingkat Biaya Perjalanan Dinas</label>
                                <input type="text" id="tingkatBiaya" placeholder="Opsional (kosongkan jika tidak diisi)"
                                       class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20" />
                            </div>

                            <div id="fieldKeteranganLain">
                                <label for="keteranganLain" class="block text-xs font-bold text-slate-700 mb-1.5">Keterangan Lain-lain (SPPD)</label>
                                <input type="text" id="keteranganLain" placeholder="Opsional"
                                       class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20" />
                            </div>

                            <div id="fieldPengikut" class="sm:col-span-2">
                                <label for="pengikutTambahan" class="block text-xs font-bold text-slate-700 mb-1.5">Pengikut Tambahan (SPPD, opsional)</label>
                                <textarea id="pengikutTambahan" rows="2" placeholder="Opsional: nama pengikut tambahan selain daftar pegawai di atas (1 baris per orang)"
                                          class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20"></textarea>
                            </div>

                            <div>
                                <label for="jabatanPenandatangan" class="block text-xs font-bold text-slate-700 mb-1.5">Jabatan Penandatangan</label>
                                <input type="text" id="jabatanPenandatangan" value="{{ $pengaturan->jabatan_penandatangan }}"
                                       class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20" />
                            </div>

                            <div>
                                <label for="ppkJabatan" class="block text-xs font-bold text-slate-700 mb-1.5">Pejabat Pembuat Komitmen (SPPD)</label>
                                <input type="text" id="ppkJabatan" value="{{ $pengaturan->ppk_jabatan }}"
                                       class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20" />
                            </div>

                            <div>
                                <label for="namaPenandatangan" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Penandatangan</label>
                                <input type="text" id="namaPenandatangan" value="{{ $pengaturan->nama_penandatangan }}"
                                       class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20" />
                            </div>

                            <div>
                                <label for="nipPenandatangan" class="block text-xs font-bold text-slate-700 mb-1.5">NIP Penandatangan</label>
                                <input type="text" id="nipPenandatangan" value="{{ $pengaturan->nip_penandatangan }}"
                                       class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20" />
                            </div>
                        </div>

                        <!-- Scan Tanda Tangan Kepala Sekolah -->
                        <label class="mt-4 flex items-start gap-3 p-3.5 rounded-2xl bg-amber-50/80 hover:bg-amber-50 border border-amber-200 cursor-pointer transition">
                            <input type="checkbox" id="sertakanTtd" class="mt-0.5 rounded border-amber-400 text-blue-900 focus:ring-blue-600" />
                            <div class="flex-1 min-w-0">
                                <span class="block text-xs font-extrabold text-slate-900">Sertakan Scan Tanda Tangan Kepala Sekolah</span>
                                <span class="block text-[11px] text-slate-600 mt-0.5">Centang jika Ibu Kepala Sekolah tidak berada di sekolah, agar dokumen (.docx &amp; pratinjau) otomatis dilengkapi tanda tangan digital alami.</span>
                            </div>
                            <img src="{{ asset('images/surat/ttd_kepsek.png') }}" alt="Preview TTD" class="h-10 w-auto object-contain shrink-0 opacity-85" style="mix-blend-mode: multiply;" />
                        </label>
                    </div>

                    <div id="sptConsistencyWarnings" class="hidden rounded-2xl border border-amber-300 bg-amber-50 p-4 text-xs text-amber-900 space-y-1"></div>

                    <button type="button" id="btnGenerate"
                            class="w-full py-4 px-6 rounded-2xl bg-blue-900 hover:bg-blue-800 text-white font-display font-extrabold text-sm sm:text-base shadow-lg shadow-blue-950/20 transition flex items-center justify-center gap-2.5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Buat &amp; Simpan Dokumen (.docx)</span>
                    </button>
                </div>

                <!-- RIGHT LIVE PREVIEW (5 cols) -->
                <div class="xl:col-span-5 xl:sticky xl:top-24">
                    <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/80 shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-2 pb-4 mb-4 border-b border-slate-100">
                            <h2 class="font-display text-base sm:text-lg font-extrabold text-slate-900">Pratinjau Dokumen</h2>
                            <div class="flex flex-wrap items-center gap-1.5">
                                <button type="button" data-preview="spt" id="prevTabSpt"
                                        class="preview-tab active px-3 py-1.5 rounded-lg text-xs font-bold bg-blue-900 text-white transition">SPT</button>
                                <button type="button" data-preview="sppd" id="prevTabSppd"
                                        class="preview-tab px-3 py-1.5 rounded-lg text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition">SPPD Hal. 1</button>
                                <button type="button" data-preview="sppd2" id="prevTabSppd2"
                                        class="preview-tab px-3 py-1.5 rounded-lg text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition">SPPD Hal. 2</button>
                                <button type="button" id="btnPrintPreview" title="Cetak halaman pratinjau"
                                        class="px-2.5 py-1.5 rounded-lg text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200 hover:bg-amber-100 transition inline-flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                </button>
                            </div>
                        </div>
                        <div id="previewContainer" class="surat-paper surat-print-target"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- TAB PEMBERITAHUAN: GENERATOR SURAT PEMBERITAHUAN RESMI -->
        <section id="tab-pemberitahuan" class="surat-tab-panel hidden">
            <!-- Banner Info Nomor Pemberitahuan -->
            <div class="mb-6 bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm flex flex-wrap items-center justify-between gap-4">
                <div>
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Nomor Pemberitahuan Terakhir</span>
                    <div class="flex flex-wrap items-baseline gap-2.5 mt-0.5">
                        <strong id="statLastPemberitahuan" class="text-base sm:text-lg font-black text-slate-900 font-mono">{{ $lastUsed['PEMBERITAHUAN']['nomor_lengkap'] ?? 'Belum ada' }}</strong>
                        <span class="text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 rounded-full">
                            Berikutnya siap pakai: <strong id="statUrutPemberitahuan">#{{ $pengaturan->nomor_urut_pemberitahuan ?? 1 }}</strong>
                        </span>
                    </div>
                </div>
                <button type="button" id="btnGoNomorFromPmb"
                        class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-blue-50 text-slate-700 hover:text-blue-900 text-xs font-bold transition">
                    Lihat Buku Agenda Nomor &rarr;
                </button>
            </div>

            <!-- Result Box Pemberitahuan -->
            <div id="pmbResultBox" class="hidden mb-6 rounded-3xl bg-emerald-50 border border-emerald-200 p-5 sm:p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <h3 class="font-display text-base sm:text-lg font-extrabold text-emerald-900">Surat Pemberitahuan Berhasil Dibuat</h3>
                    </div>
                    <button type="button" id="btnPrintFromPmbResult"
                            class="px-3.5 py-2 rounded-xl bg-white hover:bg-emerald-100 text-emerald-800 border border-emerald-300 font-bold text-xs transition inline-flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        <span>Cetak Pratinjau</span>
                    </button>
                </div>
                <div id="pmbResultFiles" class="space-y-2"></div>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-12 gap-7 items-start">
                <!-- LEFT FORM PEMBERITAHUAN (7 cols) -->
                <div class="xl:col-span-7 space-y-6">
                    <!-- Card AI: Asisten AI Surat Pemberitahuan (Tahap 1 & 2) -->
                    <div id="pmbAiCard" class="rounded-3xl border border-indigo-200 bg-gradient-to-br from-indigo-50/90 via-white to-sky-50/70 p-5 sm:p-6 shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-2.5 pb-3.5 border-b border-indigo-100">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-xl bg-indigo-700 text-white flex items-center justify-center shrink-0 shadow-xs">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                </div>
                                <div>
                                    <h2 class="font-display text-sm sm:text-base font-extrabold text-slate-900">Asisten AI Surat Pemberitahuan</h2>
                                    <p class="text-[11px] text-slate-500">Tulis topik singkat atau unggah foto/PDF edaran dinas untuk dibuatkan surat resmi ke wali murid.</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button" id="pmbAiStatusBtn"
                                        class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700 border border-slate-200 hover:bg-slate-200 transition">
                                    Memeriksa AI...
                                </button>
                                <button type="button" id="btnTogglePmbAi"
                                        class="px-2.5 py-1 rounded-xl bg-white hover:bg-slate-100 text-slate-600 border border-slate-200 text-[11px] font-bold transition">
                                    Tutup
                                </button>
                            </div>
                        </div>

                        <div id="pmbAiBody" class="mt-4 space-y-3">
                            <div>
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                                    <label for="pmbAiPrompt" class="block text-xs font-bold text-slate-700">Instruksi Singkat atau Tempel Info Edaran</label>
                                    <span class="text-[10px] font-semibold text-indigo-700">Tip: Bisa Ctrl+V screenshot edaran di sini</span>
                                </div>
                                <textarea id="pmbAiPrompt" rows="3"
                                          placeholder="Contoh: Pemberitahuan pembagian rapor semester ganjil untuk wali murid hari Sabtu 26 Desember 2026 jam 08.00 di aula sekolah"
                                          class="w-full rounded-2xl border-indigo-200 bg-white text-sm focus:border-indigo-600 focus:ring-indigo-600/20"></textarea>
                            </div>

                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="text-[11px] font-bold text-slate-500 mr-1">Contoh cepat:</span>
                                <button type="button" class="pmb-ai-chip px-2.5 py-1 rounded-full bg-white hover:bg-indigo-50 border border-indigo-200 text-[11px] font-semibold text-indigo-800 transition"
                                        data-prompt="Buatkan surat pemberitahuan pembagian rapor semester ganjil kepada wali murid hari Sabtu 26 Desember 2026 pukul 08.00 WIB di Aula SLB Negeri Grobogan">
                                    Pembagian Rapor
                                </button>
                                <button type="button" class="pmb-ai-chip px-2.5 py-1 rounded-full bg-white hover:bg-indigo-50 border border-indigo-200 text-[11px] font-semibold text-indigo-800 transition"
                                        data-prompt="Buatkan surat pemberitahuan undangan rapat koordinasi orang tua wali murid dan komite sekolah membahas program semester baru jam 09.00 WIB di aula">
                                    Rapat Wali Murid
                                </button>
                                <button type="button" class="pmb-ai-chip px-2.5 py-1 rounded-full bg-white hover:bg-indigo-50 border border-indigo-200 text-[11px] font-semibold text-indigo-800 transition"
                                        data-prompt="Buatkan surat pemberitahuan libur akhir semester dan jadwal masuk kembali peserta didik awal tahun ajaran">
                                    Libur Sekolah
                                </button>
                            </div>

                            <div id="pmbAiDropzone" class="rounded-2xl border border-dashed border-indigo-300 bg-white/80 p-3 flex flex-wrap items-center justify-between gap-3 transition">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-700 flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="text-xs font-bold text-slate-800 truncate">Unggah Foto / Screenshot / PDF Edaran Sumber (Opsional)</div>
                                        <div id="pmbAiFilePreview" class="hidden text-[11px] font-semibold text-emerald-700 mt-0.5 truncate">
                                            Lampiran: <span id="pmbAiFileName"></span>
                                        </div>
                                        <div class="text-[10px] text-slate-500">Format JPG, PNG, WEBP, atau PDF (maks. 5 MB)</div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <input type="file" id="pmbAiFile" accept="image/jpeg,image/png,image/webp,application/pdf" class="hidden" />
                                    <button type="button" id="btnPickPmbAiFile"
                                            class="px-3 py-1.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-900 border border-indigo-200 text-xs font-bold transition">
                                        Pilih File
                                    </button>
                                    <button type="button" id="btnClearPmbAiFile"
                                            class="hidden px-2.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold transition">
                                        Hapus
                                    </button>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-2.5 pt-1">
                                <div id="pmbAiFeedback" class="hidden flex-1 text-xs rounded-xl px-3 py-2 border"></div>
                                <div class="flex items-center gap-2 ml-auto">
                                    <button type="button" id="btnUndoPmbAi"
                                            class="hidden px-3.5 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 text-xs font-bold transition">
                                        Urungkan Hasil AI
                                    </button>
                                    <button type="button" id="btnGeneratePmbAi"
                                            class="px-4 py-2.5 rounded-xl bg-indigo-700 hover:bg-indigo-800 text-white text-xs sm:text-sm font-bold shadow-sm transition inline-flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                        <span>Buat Draf ke Form</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 1: Preset Surat Pemberitahuan -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-3 pb-4 mb-4 border-b border-slate-100">
                            <h2 class="font-display text-base sm:text-lg font-extrabold text-slate-900">1. Template Preset Pemberitahuan</h2>
                            <div class="flex flex-wrap gap-2">
                                <button type="button" id="btnSavePmbPreset"
                                        class="px-3 py-1.5 rounded-xl bg-slate-50 hover:bg-blue-50 text-slate-700 hover:text-blue-900 border border-slate-200 text-xs font-bold transition">
                                    + Simpan Preset
                                </button>
                                <button type="button" id="btnResetPmbForm"
                                        class="px-3 py-1.5 rounded-xl bg-slate-50 hover:bg-rose-50 text-slate-700 hover:text-rose-700 border border-slate-200 text-xs font-bold transition">
                                    Bersihkan Form
                                </button>
                            </div>
                        </div>
                        <span class="block text-xs font-bold text-slate-500 mb-2">Pilih Contoh / Preset Pemberitahuan:</span>
                        <div class="flex flex-wrap gap-2 items-center" id="pmbPresetBar"></div>
                    </div>

                    <!-- Card 2: Nomor & Isi Surat Pemberitahuan -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
                        <div class="pb-4 mb-5 border-b border-slate-100">
                            <h2 class="font-display text-base sm:text-lg font-extrabold text-slate-900">2. Nomor &amp; Isi Surat Pemberitahuan</h2>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="sm:col-span-2">
                                <label for="nomorPemberitahuan" class="block text-xs font-bold text-slate-700 mb-1.5">Nomor Surat Pemberitahuan <span class="text-[10px] font-semibold text-emerald-700">(Otomatis Terintegrasi)</span></label>
                                <div class="flex gap-1.5">
                                    <input type="text" id="nomorPemberitahuan" placeholder="400.3.5/1/XII/2026"
                                           class="flex-1 rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20" />
                                    <button type="button" id="btnResetNomorPemberitahuan" title="Reset sesuai nomor urut & tanggal surat"
                                            class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                                        Auto
                                    </button>
                                </div>
                                <div id="hintNomorPemberitahuan" class="mt-1.5 text-[11px] text-slate-500"></div>
                            </div>

                            <div>
                                <label for="pmbTanggalSurat" class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Surat</label>
                                <input type="date" id="pmbTanggalSurat"
                                       class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20" />
                            </div>

                            <div>
                                <label for="pmbKotaPenetapan" class="block text-xs font-bold text-slate-700 mb-1.5">Kota Penetapan</label>
                                <input type="text" id="pmbKotaPenetapan" value="{{ $pengaturan->kota_penetapan ?: 'Grobogan' }}"
                                       class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20" />
                            </div>

                            <div>
                                <label for="pmbSifat" class="block text-xs font-bold text-slate-700 mb-1.5">Sifat Surat</label>
                                <select id="pmbSifat" class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20">
                                    <option value="Penting">Penting</option>
                                    <option value="Biasa">Biasa</option>
                                    <option value="Segera">Segera</option>
                                    <option value="Rahasia">Rahasia</option>
                                </select>
                            </div>

                            <div>
                                <label for="pmbLampiran" class="block text-xs font-bold text-slate-700 mb-1.5">Lampiran</label>
                                <input type="text" id="pmbLampiran" value="-" placeholder="- / 1 (satu) berkas"
                                       class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20" />
                            </div>

                            <div class="sm:col-span-2">
                                <label for="pmbHal" class="block text-xs font-bold text-slate-700 mb-1.5">Perihal / Hal Surat <span class="text-rose-500">*</span></label>
                                <input type="text" id="pmbHal" placeholder="Contoh: Pemberitahuan Rapat Koordinasi Orang Tua / Wali Murid"
                                       class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20" />
                            </div>

                            <div>
                                <label for="pmbKepada" class="block text-xs font-bold text-slate-700 mb-1.5">Kepada Yth. (1 penerima per baris)</label>
                                <textarea id="pmbKepada" rows="3" placeholder="Bapak/Ibu Orang Tua/Wali Peserta Didik&#10;SLB Negeri Grobogan"
                                          class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20">Bapak/Ibu Orang Tua/Wali Peserta Didik</textarea>
                            </div>

                            <div class="space-y-3">
                                <div>
                                    <label for="pmbDiTempat" class="block text-xs font-bold text-slate-700 mb-1.5">Tujuan Tempat (&ldquo;di ...&rdquo;)</label>
                                    <input type="text" id="pmbDiTempat" value="Tempat" placeholder="Tempat / Purwodadi"
                                           class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20" />
                                </div>
                                <div>
                                    <label for="pmbSalam" class="block text-xs font-bold text-slate-700 mb-1.5">Salam Pembuka</label>
                                    <input type="text" id="pmbSalam" value="Dengan hormat,"
                                           class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20" />
                                </div>
                            </div>

                            <div class="sm:col-span-2">
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                                    <label for="pmbIsiSurat" class="block text-xs font-bold text-slate-700">Isi Surat Pemberitahuan <span class="text-rose-500">*</span></label>
                                    <div class="flex items-center gap-1.5">
                                        <button type="button" id="btnUndoRefinePmbIsi" class="hidden text-[11px] font-bold text-slate-500 hover:text-slate-800 underline">Urungkan</button>
                                        <button type="button" id="btnRefinePmbIsi"
                                                class="px-2.5 py-1 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-800 border border-indigo-200 text-[11px] font-bold transition">
                                            &#10024; Rapikan Bahasa AI
                                        </button>
                                    </div>
                                </div>
                                <textarea id="pmbIsiSurat" rows="4" placeholder="Tuliskan isi pemberitahuan resmi sekolah. Setiap baris baru (Enter) menjadi paragraf tersendiri."
                                          class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20"></textarea>
                            </div>

                            <div class="sm:col-span-2 rounded-2xl bg-slate-50 border border-dashed border-slate-300 p-4 space-y-3">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="text-xs font-extrabold text-slate-800">Rincian Jadwal / Pelaksanaan (Opsional)</span>
                                    <span class="text-[11px] text-slate-500">Kosongkan semua kolom jadwal bila surat berupa paragraf saja.</span>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label for="pmbHariTanggal" class="block text-[11px] font-bold text-slate-700 mb-1">Hari / Tanggal</label>
                                        <input type="text" id="pmbHariTanggal" placeholder="Contoh: Senin, 28 Desember 2026"
                                               class="w-full rounded-xl border-slate-300 text-sm bg-white focus:border-blue-600 focus:ring-blue-600/20" />
                                    </div>
                                    <div>
                                        <label for="pmbWaktu" class="block text-[11px] font-bold text-slate-700 mb-1">Waktu / Pukul</label>
                                        <input type="text" id="pmbWaktu" placeholder="Contoh: 08.00 WIB - Selesai"
                                               class="w-full rounded-xl border-slate-300 text-sm bg-white focus:border-blue-600 focus:ring-blue-600/20" />
                                    </div>
                                    <div>
                                        <label for="pmbTempatTujuan" class="block text-[11px] font-bold text-slate-700 mb-1">Tempat Kegiatan</label>
                                        <input type="text" id="pmbTempatTujuan" placeholder="Contoh: Aula SLB Negeri Grobogan"
                                               class="w-full rounded-xl border-slate-300 text-sm bg-white focus:border-blue-600 focus:ring-blue-600/20" />
                                    </div>
                                    <div>
                                        <label for="pmbRincianKeterangan" class="block text-[11px] font-bold text-slate-700 mb-1">Keterangan / Agenda</label>
                                        <input type="text" id="pmbRincianKeterangan" placeholder="Contoh: Pengambilan Buku Rapor"
                                               class="w-full rounded-xl border-slate-300 text-sm bg-white focus:border-blue-600 focus:ring-blue-600/20" />
                                    </div>
                                </div>
                            </div>

                            <div class="sm:col-span-2">
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                                    <label for="pmbPenutup" class="block text-xs font-bold text-slate-700">Paragraf Penutup</label>
                                    <div class="flex items-center gap-1.5">
                                        <button type="button" id="btnUndoRefinePmbPenutup" class="hidden text-[11px] font-bold text-slate-500 hover:text-slate-800 underline">Urungkan</button>
                                        <button type="button" id="btnRefinePmbPenutup"
                                                class="px-2.5 py-1 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-800 border border-indigo-200 text-[11px] font-bold transition">
                                            &#10024; Rapikan Bahasa AI
                                        </button>
                                    </div>
                                </div>
                                <textarea id="pmbPenutup" rows="2" class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20">{{ $pengaturan->penutup_pemberitahuan ?? 'Demikian pemberitahuan ini kami sampaikan. Atas perhatian dan kerja sama Bapak/Ibu kami ucapkan terima kasih.' }}</textarea>
                            </div>

                            <div class="sm:col-span-2">
                                <label for="pmbTembusan" class="block text-xs font-bold text-slate-700 mb-1.5">Tembusan (Opsional, 1 pihak per baris)</label>
                                <textarea id="pmbTembusan" rows="2" placeholder="Kosongkan jika tanpa tembusan. Contoh:&#10;Komite Sekolah SLB Negeri Grobogan&#10;Arsip"
                                          class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20"></textarea>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-t border-slate-100">
                            <label class="flex items-center gap-2.5 text-xs font-semibold text-slate-700 cursor-pointer">
                                <input type="checkbox" id="pmbAutoIncrement" checked class="rounded border-slate-300 text-blue-900 focus:ring-blue-600" />
                                <span>Naikkan nomor urut surat pemberitahuan otomatis setelah dokumen dibuat</span>
                            </label>
                        </div>
                    </div>

                    <!-- Card 3: Penandatangan & Scan Tanda Tangan -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-3 pb-4 mb-5 border-b border-slate-100">
                            <h2 class="font-display text-base sm:text-lg font-extrabold text-slate-900">3. Penandatangan Surat</h2>
                            <select id="pmbPenandatanganQuickSelect"
                                    class="max-w-xs rounded-xl border-slate-300 text-xs font-semibold py-1.5 px-3 focus:border-blue-600 focus:ring-blue-600/20">
                                <option value="">-- Pilih Pejabat Penandatangan --</option>
                            </select>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="sm:col-span-2">
                                <label for="pmbJabatanPenandatangan" class="block text-xs font-bold text-slate-700 mb-1.5">Jabatan Penandatangan</label>
                                <input type="text" id="pmbJabatanPenandatangan" value="{{ $pengaturan->jabatan_penandatangan }}"
                                       class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20" />
                            </div>
                            <div>
                                <label for="pmbNamaPenandatangan" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Penandatangan</label>
                                <input type="text" id="pmbNamaPenandatangan" value="{{ $pengaturan->nama_penandatangan }}"
                                       class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20" />
                            </div>
                            <div>
                                <label for="pmbNipPenandatangan" class="block text-xs font-bold text-slate-700 mb-1.5">NIP Penandatangan</label>
                                <input type="text" id="pmbNipPenandatangan" value="{{ $pengaturan->nip_penandatangan }}"
                                       class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20" />
                            </div>
                        </div>
                        <label class="mt-4 flex items-start gap-3 p-3.5 rounded-2xl bg-amber-50/80 hover:bg-amber-50 border border-amber-200 cursor-pointer transition">
                            <input type="checkbox" id="pmbSertakanTtd" class="mt-0.5 rounded border-amber-400 text-blue-900 focus:ring-blue-600" />
                            <div class="flex-1 min-w-0">
                                <span class="block text-xs font-extrabold text-slate-900">Sertakan Scan Tanda Tangan Kepala Sekolah</span>
                                <span class="block text-[11px] text-slate-600 mt-0.5">Centang jika Ibu Kepala Sekolah tidak berada di sekolah, agar dokumen (.docx &amp; pratinjau) otomatis dilengkapi tanda tangan digital alami.</span>
                            </div>
                            <img src="{{ asset('images/surat/ttd_kepsek.png') }}" alt="Preview TTD" class="h-10 w-auto object-contain shrink-0 opacity-85" style="mix-blend-mode: multiply;" />
                        </label>
                    </div>

                    <div id="pmbConsistencyWarnings" class="hidden rounded-2xl border border-amber-300 bg-amber-50 p-4 text-xs text-amber-900 space-y-1"></div>

                    <button type="button" id="btnGeneratePemberitahuan"
                            class="w-full py-4 px-6 rounded-2xl bg-blue-900 hover:bg-blue-800 text-white font-display font-extrabold text-sm sm:text-base shadow-lg shadow-blue-950/20 transition flex items-center justify-center gap-2.5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Buat &amp; Simpan Surat Pemberitahuan (.docx)</span>
                    </button>
                </div>

                <!-- RIGHT LIVE PREVIEW PEMBERITAHUAN (5 cols) -->
                <div class="xl:col-span-5 xl:sticky xl:top-24">
                    <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/80 shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-2 pb-4 mb-4 border-b border-slate-100">
                            <h2 class="font-display text-base sm:text-lg font-extrabold text-slate-900">Pratinjau Dokumen</h2>
                            <div class="flex items-center gap-1.5">
                                <span class="px-3 py-1.5 rounded-lg text-xs font-bold bg-blue-900 text-white">Pemberitahuan</span>
                                <button type="button" id="btnPrintPmbPreview" title="Cetak halaman pratinjau"
                                        class="px-2.5 py-1.5 rounded-lg text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200 hover:bg-amber-100 transition inline-flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                </button>
                            </div>
                        </div>
                        <div id="pmbPreviewContainer" class="surat-paper"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- TAB 2: MANAJEMEN NOMOR SURAT (MODEL TABEL PENUH) -->
        <section id="tab-nomor" class="surat-tab-panel hidden">
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
                <!-- Header Toolbar Tabel -->
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 pb-5 mb-5 border-b border-slate-100">
                    <div>
                        <h2 class="font-display text-lg sm:text-xl font-extrabold text-slate-900">Tabel Manajemen Nomor Surat</h2>
                        <div class="mt-2 flex flex-wrap items-center gap-2 text-xs">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-blue-50 text-blue-900 border border-blue-200 font-semibold">
                                <span>SPT Terakhir:</span>
                                <strong id="tblLastSptNum" class="font-mono font-black">-</strong>
                                <span class="text-blue-600">(Siap: <strong id="tblNextSptNum" class="font-mono">-</strong>)</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-amber-50 text-amber-900 border border-amber-200 font-semibold">
                                <span>SPPD Terakhir:</span>
                                <strong id="tblLastSppdNum" class="font-mono font-black">-</strong>
                                <span class="text-amber-700">(Siap: <strong id="tblNextSppdNum" class="font-mono">-</strong>)</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-emerald-50 text-emerald-900 border border-emerald-200 font-semibold">
                                <span>Pemberitahuan Terakhir:</span>
                                <strong id="tblLastPmbNum" class="font-mono font-black">-</strong>
                                <span class="text-emerald-700">(Siap: <strong id="tblNextPmbNum" class="font-mono">-</strong>)</span>
                            </span>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <select id="filterNomorJenis" class="rounded-xl border-slate-300 text-xs py-2 px-3">
                            <option value="">Semua Jenis</option>
                            <option value="SPT">SPT</option>
                            <option value="SPPD">SPPD</option>
                            <option value="PEMBERITAHUAN">Pemberitahuan</option>
                        </select>
                        <select id="filterNomorStatus" class="rounded-xl border-slate-300 text-xs py-2 px-3">
                            <option value="">Semua Status</option>
                            <option value="used">Sudah Digunakan</option>
                            <option value="cancelled">Dibatalkan / Tersedia</option>
                        </select>
                        <input type="text" id="searchNomor" placeholder="Cari nomor / keterangan..."
                               class="w-48 rounded-xl border-slate-300 text-xs py-2 px-3" />
                        <button type="button" id="btnOpenAddNomorModal"
                                class="px-4 py-2 rounded-xl bg-blue-900 hover:bg-blue-800 text-white text-xs font-bold transition shadow-xs inline-flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span>Catat / Booking Nomor</span>
                        </button>
                    </div>
                </div>

                <!-- Full-Width Register Table -->
                <div class="overflow-x-auto rounded-2xl border border-slate-200/80">
                    <table class="w-full text-left border-collapse text-xs sm:text-sm">
                        <thead>
                            <tr class="bg-slate-50 text-slate-600 uppercase text-[11px] font-bold border-b border-slate-200">
                                <th class="py-3.5 px-3 text-center w-16">Urut</th>
                                <th class="py-3.5 px-3 w-24">Jenis</th>
                                <th class="py-3.5 px-3">Nomor Surat</th>
                                <th class="py-3.5 px-3 whitespace-nowrap">Tanggal</th>
                                <th class="py-3.5 px-3">Status Dipakai (Checklist)</th>
                                <th class="py-3.5 px-3">Keterangan Penggunaan</th>
                                <th class="py-3.5 px-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="nomorTableBody" class="divide-y divide-slate-100 bg-white"></tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- TAB 3: DATA PEGAWAI -->
        <section id="tab-pegawai" class="surat-tab-panel hidden">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">

                <!-- Left Form Pegawai -->
                <div class="lg:col-span-5 bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
                    <div class="flex items-center justify-between gap-2 pb-4 mb-5 border-b border-slate-100">
                        <h2 id="pegawaiFormTitle" class="font-display text-base sm:text-lg font-extrabold text-slate-900">Tambah Pegawai Baru</h2>
                        <button type="button" id="btnCancelEditPegawai"
                                class="hidden px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                            Batal Edit
                        </button>
                    </div>

                    <form id="pegawaiForm" class="space-y-4">
                        <input type="hidden" id="editPegawaiId" />
                        <div>
                            <label for="pgNama" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap (beserta gelar)</label>
                            <input type="text" id="pgNama" required placeholder="Contoh: Anna Huriyyatul Magfiroh, S.Pd."
                                   class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20" />
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="pgNip" class="block text-xs font-bold text-slate-700 mb-1.5">NIP</label>
                                <input type="text" id="pgNip" placeholder="198406122023212018 (atau -)"
                                       class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20" />
                            </div>
                            <div>
                                <label for="pgPangkat" class="block text-xs font-bold text-slate-700 mb-1.5">Pangkat / Golongan</label>
                                <input type="text" id="pgPangkat" placeholder="Contoh: Penata Muda Tingkat I / III b"
                                       class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20" />
                            </div>
                            <div>
                                <label for="pgJabatan" class="block text-xs font-bold text-slate-700 mb-1.5">Jabatan</label>
                                <input type="text" id="pgJabatan" value="Guru" required
                                       class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20" />
                            </div>
                            <div>
                                <label for="pgInstansi" class="block text-xs font-bold text-slate-700 mb-1.5">Instansi</label>
                                <input type="text" id="pgInstansi" value="{{ $pengaturan->nama_sekolah }}"
                                       class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20" />
                            </div>
                        </div>
                        <label class="flex items-center gap-2.5 text-xs font-semibold text-slate-700 cursor-pointer pt-1">
                            <input type="checkbox" id="pgIsPenandatangan" class="rounded border-slate-300 text-blue-900 focus:ring-blue-600" />
                            <span>Tandai sebagai Pejabat Penandatangan Surat (Kepala Sekolah / Plt. / PPK)</span>
                        </label>
                        <button type="submit"
                                class="w-full py-3 rounded-xl bg-blue-900 hover:bg-blue-800 text-white font-bold text-sm transition shadow-sm">
                            Simpan Data Pegawai
                        </button>
                    </form>
                </div>

                <!-- Right Table Pegawai -->
                <div class="lg:col-span-7 bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-3 pb-4 mb-4 border-b border-slate-100">
                        <h2 class="font-display text-base sm:text-lg font-extrabold text-slate-900">Daftar Pegawai Tersimpan</h2>
                        <div class="flex flex-wrap items-center gap-2">
                            <input type="text" id="searchPegawai" placeholder="Cari nama / NIP..."
                                   class="w-44 rounded-xl border-slate-300 text-xs py-2 px-3 focus:border-blue-600 focus:ring-blue-600/20" />
                            <button type="button" id="btnSyncTeachers"
                                    class="px-3 py-2 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 text-xs font-bold transition">
                                Impor Guru Web
                            </button>
                            <a href="{{ route('surat.api.pegawai.export') }}" download
                               class="px-3 py-2 rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-bold transition">
                                Export CSV
                            </a>
                            <label class="px-3 py-2 rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-bold transition cursor-pointer m-0">
                                Import CSV
                                <input type="file" id="importCsvInput" accept=".csv" class="hidden" />
                            </label>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs sm:text-sm">
                            <thead>
                                <tr class="bg-slate-50 text-slate-500 uppercase text-[11px] font-bold border-b border-slate-200">
                                    <th class="py-3 px-3">Nama &amp; NIP</th>
                                    <th class="py-3 px-3">Pangkat/Gol</th>
                                    <th class="py-3 px-3">Jabatan</th>
                                    <th class="py-3 px-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="pegawaiTableBody" class="divide-y divide-slate-100"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        <!-- TAB 3: RIWAYAT & PENGATURAN -->
        <section id="tab-riwayat" class="surat-tab-panel hidden">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">

                <!-- Left Riwayat -->
                <div class="lg:col-span-6 bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-3 pb-4 mb-4 border-b border-slate-100">
                        <h2 class="font-display text-base sm:text-lg font-extrabold text-slate-900">Riwayat Surat Dibuat</h2>
                        <input type="text" id="searchRiwayat" placeholder="Cari tujuan / pegawai..."
                               class="w-56 rounded-xl border-slate-300 text-xs py-2 px-3 focus:border-blue-600 focus:ring-blue-600/20" />
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs sm:text-sm">
                            <thead>
                                <tr class="bg-slate-50 text-slate-500 uppercase text-[11px] font-bold border-b border-slate-200">
                                    <th class="py-3 px-3">Waktu &amp; Nomor</th>
                                    <th class="py-3 px-3">Pegawai &amp; Kegiatan</th>
                                    <th class="py-3 px-3 text-right">File &amp; Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="riwayatTableBody" class="divide-y divide-slate-100"></tbody>
                        </table>
                    </div>
                </div>

                <!-- Right Pengaturan Default -->
                <div class="lg:col-span-6 bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
                    <div class="pb-4 mb-5 border-b border-slate-100">
                        <h2 class="font-display text-base sm:text-lg font-extrabold text-slate-900">Pengaturan Default</h2>
                    </div>

                    <form id="pengaturanForm" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="cfgNamaSekolah" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Instansi / Sekolah</label>
                            <input type="text" id="cfgNamaSekolah" required class="w-full rounded-xl border-slate-300 text-sm" />
                        </div>
                        <div>
                            <label for="cfgNamaSingkat" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Singkat (SPPD Hal 2)</label>
                            <input type="text" id="cfgNamaSingkat" required class="w-full rounded-xl border-slate-300 text-sm" />
                        </div>
                        <div>
                            <label for="cfgKodeSpt" class="block text-xs font-bold text-slate-700 mb-1.5">Kode Klasifikasi SPT</label>
                            <input type="text" id="cfgKodeSpt" required class="w-full rounded-xl border-slate-300 text-sm" />
                        </div>
                        <div>
                            <label for="cfgKodeSppd" class="block text-xs font-bold text-slate-700 mb-1.5">Kode Klasifikasi SPPD</label>
                            <input type="text" id="cfgKodeSppd" required class="w-full rounded-xl border-slate-300 text-sm" />
                        </div>
                        <div>
                            <label for="cfgKodePemberitahuan" class="block text-xs font-bold text-slate-700 mb-1.5">Kode Klasifikasi Pemberitahuan</label>
                            <input type="text" id="cfgKodePemberitahuan" required class="w-full rounded-xl border-slate-300 text-sm" />
                        </div>
                        <div>
                            <label for="cfgUrutSpt" class="block text-xs font-bold text-slate-700 mb-1.5">Nomor Urut SPT Berikutnya</label>
                            <input type="number" id="cfgUrutSpt" min="1" required class="w-full rounded-xl border-slate-300 text-sm" />
                        </div>
                        <div>
                            <label for="cfgUrutSppd" class="block text-xs font-bold text-slate-700 mb-1.5">Nomor Urut SPPD Berikutnya</label>
                            <input type="number" id="cfgUrutSppd" min="1" required class="w-full rounded-xl border-slate-300 text-sm" />
                        </div>
                        <div>
                            <label for="cfgUrutPemberitahuan" class="block text-xs font-bold text-slate-700 mb-1.5">Nomor Urut Pemberitahuan Berikutnya</label>
                            <input type="number" id="cfgUrutPemberitahuan" min="1" required class="w-full rounded-xl border-slate-300 text-sm" />
                        </div>
                        <div>
                            <label for="cfgKota" class="block text-xs font-bold text-slate-700 mb-1.5">Kota Penetapan</label>
                            <input type="text" id="cfgKota" required class="w-full rounded-xl border-slate-300 text-sm" />
                        </div>
                        <div>
                            <label for="cfgAkun" class="block text-xs font-bold text-slate-700 mb-1.5">Akun Anggaran Default</label>
                            <input type="text" id="cfgAkun" class="w-full rounded-xl border-slate-300 text-sm" />
                        </div>
                        <div>
                            <label for="cfgAnggaranInstansi" class="block text-xs font-bold text-slate-700 mb-1.5">Instansi Anggaran Default</label>
                            <input type="text" id="cfgAnggaranInstansi" class="w-full rounded-xl border-slate-300 text-sm" />
                        </div>
                        <div>
                            <label for="cfgAlatAngkut" class="block text-xs font-bold text-slate-700 mb-1.5">Alat Angkut Default</label>
                            <input type="text" id="cfgAlatAngkut" class="w-full rounded-xl border-slate-300 text-sm" />
                        </div>
                        <div>
                            <label for="cfgJabatanTtd" class="block text-xs font-bold text-slate-700 mb-1.5">Jabatan Penandatangan</label>
                            <input type="text" id="cfgJabatanTtd" required class="w-full rounded-xl border-slate-300 text-sm" />
                        </div>
                        <div>
                            <label for="cfgPpkJabatan" class="block text-xs font-bold text-slate-700 mb-1.5">PPK Default (SPPD)</label>
                            <input type="text" id="cfgPpkJabatan" required class="w-full rounded-xl border-slate-300 text-sm" />
                        </div>
                        <div>
                            <label for="cfgNamaTtd" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Kepala / Penandatangan</label>
                            <input type="text" id="cfgNamaTtd" required class="w-full rounded-xl border-slate-300 text-sm" />
                        </div>
                        <div>
                            <label for="cfgNipTtd" class="block text-xs font-bold text-slate-700 mb-1.5">NIP Penandatangan</label>
                            <input type="text" id="cfgNipTtd" required class="w-full rounded-xl border-slate-300 text-sm" />
                        </div>
                        <div class="sm:col-span-2">
                            <label for="cfgJabatanPa" class="block text-xs font-bold text-slate-700 mb-1.5">Teks Jabatan PA/KPA (SPPD)</label>
                            <input type="text" id="cfgJabatanPa" required class="w-full rounded-xl border-slate-300 text-sm" />
                        </div>
                        <div class="sm:col-span-2">
                            <label for="cfgPenutupSpt" class="block text-xs font-bold text-slate-700 mb-1.5">Kalimat Penutup SPT</label>
                            <textarea id="cfgPenutupSpt" rows="2" class="w-full rounded-xl border-slate-300 text-sm"></textarea>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="cfgPenutupPemberitahuan" class="block text-xs font-bold text-slate-700 mb-1.5">Kalimat Penutup Surat Pemberitahuan</label>
                            <textarea id="cfgPenutupPemberitahuan" rows="2" class="w-full rounded-xl border-slate-300 text-sm"></textarea>
                        </div>

                        <!-- Pengaturan Asisten AI -->
                        <div id="pengaturanAiSection" class="sm:col-span-2 mt-2 pt-5 border-t border-slate-200 space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <h3 class="font-display text-sm font-extrabold text-indigo-950">Asisten AI Pembuat Surat (Tahap 1 &amp; 2)</h3>
                                    <p class="text-[11px] text-slate-500">API Key disimpan terenkripsi di server sekolah dan tidak dikirim kembali ke browser.</p>
                                </div>
                                <span id="cfgAiKeyStatusBadge" class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                    Belum diatur
                                </span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="cfgAiProvider" class="block text-xs font-bold text-slate-700 mb-1.5">Provider AI</label>
                                    <select id="cfgAiProvider" class="w-full rounded-xl border-slate-300 text-sm">
                                        <option value="gemini">Google Gemini (Teks, Foto &amp; PDF)</option>
                                        <option value="openai_compatible">OpenAI-Compatible (GPT / Groq / OpenRouter)</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="cfgAiModel" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Model AI</label>
                                    <input type="text" id="cfgAiModel" placeholder="gemini-2.5-flash" class="w-full rounded-xl border-slate-300 text-sm" />
                                </div>
                                <div class="sm:col-span-2">
                                    <label for="cfgAiBaseUrl" class="block text-xs font-bold text-slate-700 mb-1.5">Custom Endpoint / Base URL <span class="font-normal text-slate-400">(Opsional, khusus OpenAI-Compatible / Proxy)</span></label>
                                    <input type="text" id="cfgAiBaseUrl" placeholder="Kosongkan untuk default, atau misal https://api.groq.com/openai/v1" class="w-full rounded-xl border-slate-300 text-sm" />
                                </div>
                                <div class="sm:col-span-2">
                                    <label for="cfgAiApiKey" class="block text-xs font-bold text-slate-700 mb-1.5">API Key AI <span class="font-normal text-slate-400">(Kosongkan jika tidak ingin mengubah key tersimpan)</span></label>
                                    <div class="flex gap-2">
                                        <input type="password" id="cfgAiApiKey" autocomplete="new-password" placeholder="Masukkan API Key baru (misal AIza... / sk-...)" class="flex-1 rounded-xl border-slate-300 text-sm font-mono" />
                                        <button type="button" id="btnToggleAiKeyVisibility"
                                                class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition shrink-0">
                                            Lihat
                                        </button>
                                        <button type="button" id="btnTestAi"
                                                class="px-3.5 py-2 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-800 border border-indigo-200 text-xs font-bold transition shrink-0">
                                            Uji Koneksi AI
                                        </button>
                                    </div>
                                    <label id="cfgClearAiKeyWrap" class="hidden mt-2 inline-flex items-center gap-2 text-xs font-semibold text-rose-700 cursor-pointer">
                                        <input type="checkbox" id="cfgClearAiKey" class="rounded border-rose-300 text-rose-600 focus:ring-rose-500" />
                                        <span>Hapus API Key AI yang tersimpan saat menekan Simpan</span>
                                    </label>
                                    <div id="aiTestResult" class="hidden mt-2 rounded-xl border px-3 py-2 text-xs font-semibold"></div>
                                </div>
                            </div>
                        </div>

                        <div class="sm:col-span-2">
                            <button type="submit"
                                    class="w-full py-3 rounded-xl bg-blue-900 hover:bg-blue-800 text-white font-bold text-sm transition shadow-sm">
                                Simpan Pengaturan Default
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
</div>

<!-- Toast Notification -->
<div id="suratToast"
     class="fixed right-6 bottom-6 z-50 bg-slate-900 text-white px-4 py-3 rounded-2xl text-xs sm:text-sm font-semibold shadow-2xl border border-slate-700 opacity-0 translate-y-3 pointer-events-none transition-all duration-200">
</div>

<!-- Modal Catat / Booking Nomor Surat Manual TU -->
<div id="addNomorModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
        <div class="flex items-start justify-between gap-2 pb-3 mb-4 border-b border-slate-100">
            <div>
                <h3 class="font-display text-base sm:text-lg font-extrabold text-slate-900">Catat / Booking Nomor Surat</h3>
                <p class="text-xs text-slate-500 mt-0.5">Nomor otomatis mengikuti urutan tersedia dan langsung sinkron ke Buat Surat.</p>
            </div>
            <button type="button" id="btnCloseAddNomorModal" class="text-slate-400 hover:text-slate-600 p-1">&times;</button>
        </div>
        <form id="nomorForm" class="space-y-4">
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="nmJenis" class="block text-xs font-bold text-slate-700 mb-1.5">Jenis Surat</label>
                    <select id="nmJenis" class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20">
                        <option value="SPT">SPT</option>
                        <option value="SPPD">SPPD</option>
                        <option value="PEMBERITAHUAN">Pemberitahuan</option>
                    </select>
                </div>
                <div>
                    <label for="nmUrut" class="block text-xs font-bold text-slate-700 mb-1.5">Nomor Urut</label>
                    <div class="flex gap-1">
                        <input type="number" id="nmUrut" min="1" required class="w-full rounded-xl border-slate-300 text-sm" />
                        <button type="button" id="btnNmAuto" class="px-2.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">Auto</button>
                    </div>
                </div>
            </div>

            <div>
                <label for="nmTanggal" class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Surat</label>
                <input type="date" id="nmTanggal" required class="w-full rounded-xl border-slate-300 text-sm" />
            </div>

            <div>
                <label for="nmLengkap" class="block text-xs font-bold text-slate-700 mb-1.5">Nomor Lengkap (Otomatis)</label>
                <input type="text" id="nmLengkap" required placeholder="800.1.11.1/311/XII/2026" class="w-full rounded-xl border-slate-300 text-sm font-mono bg-slate-50" />
            </div>

            <div>
                <label for="nmKeterangan" class="block text-xs font-bold text-slate-700 mb-1.5">Keterangan Penggunaan <span class="text-rose-500">*</span></label>
                <textarea id="nmKeterangan" rows="3" required placeholder="Contoh: Digunakan oleh TU untuk surat tugas rapat K3S / Booking kegiatan MGMP"
                          class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20"></textarea>
            </div>

            <label class="flex items-center gap-2.5 text-xs font-semibold text-slate-700 cursor-pointer">
                <input type="checkbox" id="nmIsUsed" checked class="rounded border-slate-300 text-blue-900 focus:ring-blue-600" />
                <span>Tandai sebagai Sudah Digunakan</span>
            </label>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" id="btnCancelAddNomorModal" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs sm:text-sm transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-blue-900 hover:bg-blue-800 text-white font-bold text-xs sm:text-sm transition shadow-sm">
                    Simpan Nomor
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Konfirmasi Batalkan Penggunaan Nomor Surat -->
<div id="cancelNomorModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
        <div class="flex items-start gap-3.5">
            <div class="w-11 h-11 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <div>
                <h3 class="font-display text-base sm:text-lg font-extrabold text-slate-900">Konfirmasi Pembatalan</h3>
                <p class="text-sm text-slate-700 mt-1 font-semibold">Apakah kamu yakin membatalkan penggunaan nomor surat ini?</p>
                <div class="mt-3 p-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs">
                    <div id="cancelModalNomorLabel" class="font-mono font-extrabold text-slate-900">-</div>
                    <div id="cancelModalKetLabel" class="text-slate-500 mt-0.5">-</div>
                </div>
                <p class="text-[11px] text-slate-500 mt-2">Nomor yang dibatalkan akan bertanda tersedia dan otomatis diprioritaskan kembali saat membuat surat berikutnya.</p>
            </div>
        </div>
        <div class="mt-6 flex items-center justify-end gap-2.5">
            <button type="button" id="btnCancelModalNo"
                    class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs sm:text-sm transition">
                Tidak
            </button>
            <button type="button" id="btnCancelModalYes"
                    class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs sm:text-sm transition shadow-sm">
                Ya
            </button>
        </div>
    </div>
</div>

<!-- Modal Edit Keterangan / Aktifkan Ulang Nomor Surat -->
<div id="editNomorModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
        <h3 id="editNomorModalTitle" class="font-display text-base sm:text-lg font-extrabold text-slate-900">Edit Keterangan Nomor Surat</h3>
        <div id="editModalNomorBadge" class="mt-2 inline-flex px-3 py-1 rounded-xl bg-blue-50 text-blue-900 font-mono text-xs font-bold">-</div>
        <form id="editNomorModalForm" class="mt-4 space-y-4">
            <input type="hidden" id="editModalNomorId" />
            <input type="hidden" id="editModalNomorAction" value="edit" />
            <div>
                <label for="editModalKeterangan" class="block text-xs font-bold text-slate-700 mb-1.5">Keterangan Penggunaan</label>
                <textarea id="editModalKeterangan" rows="3" required class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600/20"></textarea>
            </div>
            <div class="flex items-center justify-end gap-2.5">
                <button type="button" id="btnEditModalClose"
                        class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs sm:text-sm transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2 rounded-xl bg-blue-900 hover:bg-blue-800 text-white font-bold text-xs sm:text-sm transition shadow-sm">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

@php
    $suratJsConfig = [
        'csrfToken' => csrf_token(),
        'apiBase' => url('/surat/api'),
        'imgPemprov' => asset('images/surat/image1.png'),
        'imgSekolah' => asset('images/surat/image2.png'),
        'imgTtdKepsek' => asset('images/surat/ttd_kepsek.png'),
        'schoolAddress' => $settings->address ?? 'Desa Mojoagung RT 04 RW 09, Karangrayung, Kabupaten Grobogan, Jawa Tengah',
        'schoolPhone' => $settings->phone ?? '0292-658473',
        'schoolEmail' => $settings->email ?? 'info@slbngrobogan.sch.id',
        'schoolUrl' => url('/'),
    ];
@endphp

<script>
(() => {
  const CFG = {{ \Illuminate\Support\Js::from($suratJsConfig) }};
  const CSRF_TOKEN = CFG.csrfToken;
  const API_BASE = CFG.apiBase;
  const IMG_PEMPROV = CFG.imgPemprov;
  const IMG_SEKOLAH = CFG.imgSekolah;
  const IMG_TTD_KEPSEK = CFG.imgTtdKepsek;
  const SCHOOL_ADDRESS = CFG.schoolAddress;
  const SCHOOL_PHONE = CFG.schoolPhone;
  const SCHOOL_EMAIL = CFG.schoolEmail;
  const SCHOOL_URL = CFG.schoolUrl;

  const HARI_ID = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];
  const BULAN_ID = ["", "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
  const DRAFT_KEY = "surat_slbn_grobogan_draft_v2";
  const PMB_DRAFT_KEY = "surat_slbn_grobogan_pmb_draft_v1";

  let state = {
    mode: "both",
    previewTab: "spt",
    pegawaiMaster: [],
    pengaturan: {},
    riwayat: [],
    presets: [],
    selectedPegawai: [],
    nomorList: [],
    lastUsed: { SPT: null, SPPD: null, PEMBERITAHUAN: null },
    reusableNumbers: { SPT: [], SPPD: [], PEMBERITAHUAN: [] },
    suggestedNumbers: {},
    pendingCancelNomorId: null,
    aiFiles: { spt_sppd: null, pemberitahuan: null },
    aiSnapshots: { spt_sppd: null, pemberitahuan: null },
    refineSnapshots: {},
  };

  const $ = (id) => document.getElementById(id);

  function showToast(msg) {
    const t = $("suratToast");
    t.textContent = msg;
    t.classList.remove("opacity-0", "translate-y-3");
    t.classList.add("opacity-100", "translate-y-0");
    clearTimeout(t._timer);
    t._timer = setTimeout(() => {
      t.classList.add("opacity-0", "translate-y-3");
      t.classList.remove("opacity-100", "translate-y-0");
    }, 3200);
  }

  async function apiFetch(url, options = {}) {
    const headers = Object.assign({
      "Accept": "application/json",
      "X-CSRF-TOKEN": CSRF_TOKEN,
    }, options.headers || {});
    const res = await fetch(url, Object.assign({}, options, { headers }));
    if (res.status === 401) {
      const data = await res.json().catch(() => ({}));
      showToast(data.detail || "Sesi login berakhir, mengarahkan ke login admin...");
      setTimeout(() => { window.location.href = data.redirect || "/admin/login"; }, 1000);
      throw new Error("Unauthorized");
    }
    return res;
  }

  function escapeHtml(str) {
    return String(str ?? "")
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;");
  }

  function parseIsoDate(str) {
    if (!str) return null;
    const [y, m, d] = str.split("-").map(Number);
    if (!y || !m || !d) return null;
    return new Date(y, m - 1, d);
  }

  function formatTanggalId(str) {
    const d = parseIsoDate(str);
    if (!d) return str || "";
    return `${d.getDate()} ${BULAN_ID[d.getMonth() + 1]} ${d.getFullYear()}`;
  }

  function formatDdMmYyyy(str) {
    const d = parseIsoDate(str);
    if (!d) return str || "";
    const dd = String(d.getDate()).padStart(2, "0");
    const mm = String(d.getMonth() + 1).padStart(2, "0");
    return `${dd}-${mm}-${d.getFullYear()}`;
  }

  function formatHariTanggalId(startStr, endStr) {
    const d1 = parseIsoDate(startStr);
    if (!d1) return "";
    const h1 = HARI_ID[d1.getDay()];
    if (!endStr || endStr === startStr) {
      return `${h1}, ${d1.getDate()} ${BULAN_ID[d1.getMonth() + 1]} ${d1.getFullYear()}`;
    }
    const d2 = parseIsoDate(endStr);
    if (!d2) return `${h1}, ${d1.getDate()} ${BULAN_ID[d1.getMonth() + 1]} ${d1.getFullYear()}`;
    const h2 = HARI_ID[d2.getDay()];
    if (d1.getFullYear() === d2.getFullYear() && d1.getMonth() === d2.getMonth()) {
      return `${h1} s.d. ${h2}, ${d1.getDate()} s.d. ${d2.getDate()} ${BULAN_ID[d1.getMonth() + 1]} ${d1.getFullYear()}`;
    }
    return `${h1}, ${d1.getDate()} ${BULAN_ID[d1.getMonth() + 1]} s.d. ${h2}, ${d2.getDate()} ${BULAN_ID[d2.getMonth() + 1]} ${d2.getFullYear()}`;
  }

  function terbilang(n) {
    const satuan = ["", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas"];
    if (n < 12) return satuan[n] || "";
    if (n < 20) return `${satuan[n - 10]} belas`;
    if (n < 100) {
      const p = Math.floor(n / 10);
      const s = n % 10;
      return `${satuan[p]} puluh${s ? " " + satuan[s] : ""}`;
    }
    return String(n);
  }

  function hitungLamaHari(startStr, endStr) {
    const d1 = parseIsoDate(startStr);
    const d2 = parseIsoDate(endStr || startStr);
    if (!d1 || !d2) return "1 (satu) Hari";
    const diff = Math.max(1, Math.round((d2 - d1) / 86400000) + 1);
    return `${diff} (${terbilang(diff)}) Hari`;
  }

  function updateStatsBar() {
    $("statUrutSpt").textContent = state.suggestedNumbers?.seq_spt ? "#" + state.suggestedNumbers.seq_spt : (state.pengaturan.nomor_urut_spt ? "#" + state.pengaturan.nomor_urut_spt : "-");
    $("statUrutSppd").textContent = state.suggestedNumbers?.seq_sppd ? "#" + state.suggestedNumbers.seq_sppd : (state.pengaturan.nomor_urut_sppd ? "#" + state.pengaturan.nomor_urut_sppd : "-");
    $("statUrutPemberitahuan").textContent = state.suggestedNumbers?.seq_pemberitahuan ? "#" + state.suggestedNumbers.seq_pemberitahuan : (state.pengaturan.nomor_urut_pemberitahuan ? "#" + state.pengaturan.nomor_urut_pemberitahuan : "#1");
    $("statLastSpt").textContent = state.lastUsed?.SPT?.nomor_lengkap || "Belum ada";
    $("statLastSppd").textContent = state.lastUsed?.SPPD?.nomor_lengkap || "Belum ada";
    $("statLastPemberitahuan").textContent = state.lastUsed?.PEMBERITAHUAN?.nomor_lengkap || "Belum ada";
    $("statPegawai").textContent = state.pegawaiMaster.length;
    $("statRiwayat").textContent = (state.riwayat || []).length;
  }

  function renderNomorInlineHints() {
    const sptLast = state.lastUsed?.SPT;
    const sppdLast = state.lastUsed?.SPPD;
    const pmbLast = state.lastUsed?.PEMBERITAHUAN;
    const sptReuse = state.reusableNumbers?.SPT || [];
    const sppdReuse = state.reusableNumbers?.SPPD || [];
    const pmbReuse = state.reusableNumbers?.PEMBERITAHUAN || [];

    const buildHint = (lastObj, reuseArr, targetInputId) => {
      let html = lastObj
        ? `<span>Terakhir dipakai: <strong class="text-slate-700 font-mono">${escapeHtml(lastObj.nomor_lengkap)}</strong></span>`
        : `<span>Belum ada nomor tercatat</span>`;
      if (reuseArr.length > 0) {
        const chips = reuseArr.slice(0, 3).map((item) =>
          `<button type="button" data-pick-nomor="${escapeHtml(item.nomor_lengkap)}" data-pick-target="${targetInputId}" class="ml-1 inline-flex items-center px-2 py-0.5 rounded-full bg-amber-100 hover:bg-amber-200 text-amber-900 font-bold text-[10px] transition">Pakai #${item.nomor_urut} (Batal)</button>`
        ).join("");
        html += `<div class="mt-1 flex flex-wrap items-center gap-1"><span class="text-amber-700 font-semibold">Nomor batal tersedia:</span>${chips}</div>`;
      }
      return html;
    };

    const sptHint = $("hintNomorSpt");
    const sppdHint = $("hintNomorSppd");
    const pmbHint = $("hintNomorPemberitahuan");
    if (sptHint) sptHint.innerHTML = buildHint(sptLast, sptReuse, "nomorSpt");
    if (sppdHint) sppdHint.innerHTML = buildHint(sppdLast, sppdReuse, "nomorSppd");
    if (pmbHint) pmbHint.innerHTML = buildHint(pmbLast, pmbReuse, "nomorPemberitahuan");

    document.querySelectorAll("button[data-pick-nomor]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const target = $(btn.dataset.pickTarget);
        if (!target) return;
        target.value = btn.dataset.pickNomor;
        target.dataset.manual = "1";
        if (btn.dataset.pickTarget === "nomorPemberitahuan") {
          renderPmbPreview();
        } else {
          renderPreview();
        }
        showToast(`Nomor ${btn.dataset.pickNomor} diterapkan ke form`);
      });
    });
  }

  function renderNomorSummaryCards() {
    const sptLast = state.lastUsed?.SPT;
    const sppdLast = state.lastUsed?.SPPD;
    const pmbLast = state.lastUsed?.PEMBERITAHUAN;

    const tblLastSpt = $("tblLastSptNum");
    const tblNextSpt = $("tblNextSptNum");
    const tblLastSppd = $("tblLastSppdNum");
    const tblNextSppd = $("tblNextSppdNum");
    const tblLastPmb = $("tblLastPmbNum");
    const tblNextPmb = $("tblNextPmbNum");

    if (tblLastSpt) tblLastSpt.textContent = sptLast ? sptLast.nomor_lengkap : "Belum ada";
    if (tblNextSpt) tblNextSpt.textContent = state.suggestedNumbers?.nomor_spt || "-";
    if (tblLastSppd) tblLastSppd.textContent = sppdLast ? sppdLast.nomor_lengkap : "Belum ada";
    if (tblNextSppd) tblNextSppd.textContent = state.suggestedNumbers?.nomor_sppd || "-";
    if (tblLastPmb) tblLastPmb.textContent = pmbLast ? pmbLast.nomor_lengkap : "Belum ada";
    if (tblNextPmb) tblNextPmb.textContent = state.suggestedNumbers?.nomor_pemberitahuan || "-";
  }

  function formatRomanMonth(dateStr) {
    const rom = ["", "I", "II", "III", "IV", "V", "VI", "VII", "VIII", "IX", "X", "XI", "XII"];
    const d = parseIsoDate(dateStr) || new Date();
    return rom[d.getMonth() + 1] || "I";
  }

  function syncNomorFormAutoFields(forceSeq = false) {
    const jenisEl = $("nmJenis");
    if (!jenisEl) return;
    const jenis = jenisEl.value || "SPT";
    const tgl = $("nmTanggal").value || new Date().toISOString().slice(0, 10);
    if (!$("nmTanggal").value) $("nmTanggal").value = tgl;

    if (forceSeq || !$("nmUrut").dataset.manual) {
      let nextSeq = state.suggestedNumbers?.seq_spt ?? state.pengaturan?.nomor_urut_spt ?? 1;
      if (jenis === "SPPD") {
        nextSeq = state.suggestedNumbers?.seq_sppd ?? state.pengaturan?.nomor_urut_sppd ?? 1;
      } else if (jenis === "PEMBERITAHUAN") {
        nextSeq = state.suggestedNumbers?.seq_pemberitahuan ?? state.pengaturan?.nomor_urut_pemberitahuan ?? 1;
      }
      $("nmUrut").value = nextSeq;
    }

    const seq = Number($("nmUrut").value) || 1;
    let kode = state.pengaturan?.kode_spt || "800.1.11.1";
    if (jenis === "SPPD") kode = state.pengaturan?.kode_sppd || "000.1.3.3";
    else if (jenis === "PEMBERITAHUAN") kode = state.pengaturan?.kode_pemberitahuan || "400.3.5";
    const year = (parseIsoDate(tgl) || new Date()).getFullYear();
    $("nmLengkap").value = `${kode}/${seq}/${formatRomanMonth(tgl)}/${year}`;
  }

  function renderNomorTable() {
    const tbody = $("nomorTableBody");
    if (!tbody) return;
    const jenisFilter = $("filterNomorJenis").value;
    const statusFilter = $("filterNomorStatus").value;
    const q = ($("searchNomor").value || "").toLowerCase();

    const filtered = (state.nomorList || []).filter((item) => {
      if (jenisFilter && item.jenis !== jenisFilter) return false;
      if (statusFilter === "used" && !item.is_used) return false;
      if (statusFilter === "cancelled" && item.is_used) return false;
      if (q) {
        const hay = `${item.nomor_lengkap} ${item.keterangan} ${item.jenis} ${item.user_name}`.toLowerCase();
        if (!hay.includes(q)) return false;
      }
      return true;
    });

    tbody.innerHTML = "";
    if (filtered.length === 0) {
      tbody.innerHTML = '<tr><td colspan="7" class="py-8 text-center text-slate-400 text-xs">Belum ada catatan nomor surat sesuai filter.</td></tr>';
      return;
    }

    filtered.forEach((item) => {
      const tr = document.createElement("tr");
      tr.className = item.is_used ? "hover:bg-slate-50/80 transition" : "bg-amber-50/40 hover:bg-amber-50/70 transition";
      let jenisBadge = '<span class="px-2.5 py-0.5 rounded-md bg-blue-100 text-blue-900 font-extrabold text-[10px]">SPT</span>';
      if (item.jenis === "SPPD") {
        jenisBadge = '<span class="px-2.5 py-0.5 rounded-md bg-amber-100 text-amber-900 font-extrabold text-[10px]">SPPD</span>';
      } else if (item.jenis === "PEMBERITAHUAN") {
        jenisBadge = '<span class="px-2.5 py-0.5 rounded-md bg-emerald-100 text-emerald-900 font-extrabold text-[10px]">Pemberitahuan</span>';
      }
      const statusBadge = item.is_used
        ? '<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-bold text-[10px]">Sudah Digunakan</span>'
        : '<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 font-bold text-[10px]">Dibatalkan / Tersedia</span>';
      const sourceLabel = item.sumber === "otomatis" ? "Otomatis Generator" : "Manual TU";

      tr.innerHTML = `
        <td class="py-3.5 px-3 text-center align-middle font-mono font-extrabold text-slate-700">#${escapeHtml(item.nomor_urut)}</td>
        <td class="py-3.5 px-3 align-middle">${jenisBadge}</td>
        <td class="py-3.5 px-3 align-middle">
          <div class="font-mono font-extrabold text-slate-900 text-xs sm:text-sm">${escapeHtml(item.nomor_lengkap)}</div>
          <div class="text-[10px] text-slate-400 mt-0.5">${escapeHtml(sourceLabel)} • ${escapeHtml(item.user_name || "-")}</div>
        </td>
        <td class="py-3.5 px-3 align-middle text-xs text-slate-600 whitespace-nowrap">${escapeHtml(item.tanggal_surat || "-")}</td>
        <td class="py-3.5 px-3 align-middle">
          <label class="inline-flex items-center gap-2 cursor-pointer">
            <input type="checkbox" ${item.is_used ? "checked" : ""} data-toggle-nomor="${item.id}"
                   title="${item.is_used ? 'Klik untuk membatalkan penggunaan nomor' : 'Klik untuk menandai sudah digunakan'}"
                   class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500 cursor-pointer" />
            ${statusBadge}
          </label>
        </td>
        <td class="py-3.5 px-3 align-middle text-xs text-slate-700 max-w-xs">
          <div class="${item.is_used ? '' : 'line-through text-slate-400'}">${escapeHtml(item.keterangan || "-")}</div>
        </td>
        <td class="py-3.5 px-3 text-right align-middle whitespace-nowrap">
          <div class="inline-flex items-center justify-end gap-1.5">
            ${!item.is_used ? `<button type="button" class="px-2.5 py-1 rounded-lg bg-blue-900 hover:bg-blue-800 text-white text-xs font-bold transition" data-use-nomor="${item.id}">Pakai Buat Surat</button>` : ""}
            <button type="button" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-blue-50 text-slate-700 hover:text-blue-900 text-xs font-bold transition" data-edit-nomor="${item.id}">Edit Ket.</button>
            <button type="button" class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition" data-del-nomor="${item.id}">Hapus</button>
          </div>
        </td>
      `;
      tbody.appendChild(tr);
    });

    // Checkbox toggle handler
    tbody.querySelectorAll("input[data-toggle-nomor]").forEach((cb) => {
      cb.addEventListener("change", (e) => {
        const id = Number(cb.dataset.toggleNomor);
        const item = state.nomorList.find((x) => Number(x.id) === id);
        if (!item) return;

        if (!cb.checked) {
          // Unchecking -> keep checked until confirmed "Ya"
          cb.checked = true;
          state.pendingCancelNomorId = id;
          $("cancelModalNomorLabel").textContent = `${item.jenis} — ${item.nomor_lengkap}`;
          $("cancelModalKetLabel").textContent = item.keterangan || "(tanpa keterangan)";
          $("cancelNomorModal").classList.remove("hidden");
        } else if (state.previewTab === "sppd2") {
          // Re-checking -> open modal to verify/update keterangan
          cb.checked = false;
          $("editNomorModalTitle").textContent = "Tandai Nomor Sudah Digunakan";
          $("editModalNomorId").value = id;
          $("editModalNomorAction").value = "activate";
          $("editModalNomorBadge").textContent = `${item.jenis} — ${item.nomor_lengkap}`;
          $("editModalKeterangan").value = item.keterangan || "";
          $("editNomorModal").classList.remove("hidden");
        }
      });
    });

    // Pakai di Buat Surat
    tbody.querySelectorAll("button[data-use-nomor]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const item = state.nomorList.find((x) => Number(x.id) === Number(btn.dataset.useNomor));
        if (!item) return;
        if (item.jenis === "SPT") {
          $("nomorSpt").value = item.nomor_lengkap;
          $("nomorSpt").dataset.manual = "1";
          if (state.mode === "sppd") setModePillActive("spt");
          updateModeVisibility();
          switchTab("tab-buat");
        } else if (item.jenis === "PEMBERITAHUAN") {
          $("nomorPemberitahuan").value = item.nomor_lengkap;
          $("nomorPemberitahuan").dataset.manual = "1";
          renderPmbPreview();
          switchTab("tab-pemberitahuan");
        } else {
          $("nomorSppd").value = item.nomor_lengkap;
          $("nomorSppd").dataset.manual = "1";
          if (state.mode === "spt") setModePillActive("sppd");
          updateModeVisibility();
          switchTab("tab-buat");
        }
        showToast(`Nomor ${item.nomor_lengkap} diterapkan ke form`);
      });
    });

    // Edit keterangan
    tbody.querySelectorAll("button[data-edit-nomor]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const item = state.nomorList.find((x) => Number(x.id) === Number(btn.dataset.editNomor));
        if (!item) return;
        $("editNomorModalTitle").textContent = "Edit Keterangan Nomor Surat";
        $("editModalNomorId").value = item.id;
        $("editModalNomorAction").value = "edit";
        $("editModalNomorBadge").textContent = `${item.jenis} — ${item.nomor_lengkap}`;
        $("editModalKeterangan").value = item.keterangan || "";
        $("editNomorModal").classList.remove("hidden");
      });
    });

    // Delete nomor log
    tbody.querySelectorAll("button[data-del-nomor]").forEach((btn) => {
      btn.addEventListener("click", async () => {
        if (!confirm("Hapus catatan nomor surat ini secara permanen?")) return;
        const res = await apiFetch(`${API_BASE}/nomor/${btn.dataset.delNomor}`, { method: "DELETE" });
        const data = await res.json();
        syncNomorStateFromServer(data, true);
        showToast("Catatan nomor surat dihapus");
      });
    });
  }

  function syncNomorStateFromServer(data, updateMainInputs = false) {
    if (data.pengaturan) state.pengaturan = data.pengaturan;
    if (data.nomor_list) state.nomorList = data.nomor_list;
    if (data.last_used) state.lastUsed = data.last_used;
    if (data.reusable_numbers) state.reusableNumbers = data.reusable_numbers;
    if (data.suggested_numbers) state.suggestedNumbers = data.suggested_numbers;

    if (updateMainInputs && data.suggested_numbers) {
      if (!$("nomorSpt").dataset.manual) $("nomorSpt").value = data.suggested_numbers.nomor_spt;
      if (!$("nomorSppd").dataset.manual) $("nomorSppd").value = data.suggested_numbers.nomor_sppd;
      if (!$("nomorPemberitahuan").dataset.manual && data.suggested_numbers.nomor_pemberitahuan) {
        $("nomorPemberitahuan").value = data.suggested_numbers.nomor_pemberitahuan;
      }
      renderPreview();
      renderPmbPreview();
    }

    updateStatsBar();
    renderNomorInlineHints();
    renderNomorSummaryCards();
    renderNomorTable();
    syncNomorFormAutoFields(true);
  }

  function saveDraft() {
    const draft = {
      mode: state.mode,
      selectedPegawai: state.selectedPegawai,
      dasar: $("dasar").value,
      maksud: $("maksud").value,
      tempatTujuan: $("tempatTujuan").value,
      alatAngkut: $("alatAngkut").value,
      tanggalSurat: $("tanggalSurat").value,
      tanggalMulai: $("tanggalMulai").value,
      tanggalSelesai: $("tanggalSelesai").value,
      tingkatBiaya: $("tingkatBiaya").value,
      keteranganLain: $("keteranganLain").value,
      pengikutTambahan: $("pengikutTambahan").value,
      cantumkanSptDiSppd: $("cantumkanSptDiSppd").checked,
      sertakanTtd: $("sertakanTtd").checked,
    };
    try { localStorage.setItem(DRAFT_KEY, JSON.stringify(draft)); } catch (_) {}
  }

  function savePmbDraft() {
    const draft = {
      pmbTanggalSurat: $("pmbTanggalSurat").value,
      pmbKotaPenetapan: $("pmbKotaPenetapan").value,
      pmbSifat: $("pmbSifat").value,
      pmbLampiran: $("pmbLampiran").value,
      pmbHal: $("pmbHal").value,
      pmbKepada: $("pmbKepada").value,
      pmbDiTempat: $("pmbDiTempat").value,
      pmbSalam: $("pmbSalam").value,
      pmbIsiSurat: $("pmbIsiSurat").value,
      pmbHariTanggal: $("pmbHariTanggal").value,
      pmbWaktu: $("pmbWaktu").value,
      pmbTempatTujuan: $("pmbTempatTujuan").value,
      pmbRincianKeterangan: $("pmbRincianKeterangan").value,
      pmbPenutup: $("pmbPenutup").value,
      pmbTembusan: $("pmbTembusan").value,
      pmbJabatanPenandatangan: $("pmbJabatanPenandatangan").value,
      pmbNamaPenandatangan: $("pmbNamaPenandatangan").value,
      pmbNipPenandatangan: $("pmbNipPenandatangan").value,
      pmbSertakanTtd: $("pmbSertakanTtd").checked,
    };
    try { localStorage.setItem(PMB_DRAFT_KEY, JSON.stringify(draft)); } catch (_) {}
  }

  function setModePillActive(mode) {
    state.mode = mode;
    document.querySelectorAll(".mode-pill").forEach((el) => {
      const active = el.dataset.mode === mode;
      el.classList.toggle("active", active);
      el.classList.toggle("border-blue-700", active);
      el.classList.toggle("bg-blue-50/70", active);
      el.classList.toggle("border-slate-200", !active);
      el.classList.toggle("bg-slate-50/60", !active);
      const titleEl = el.querySelector("strong");
      if (titleEl) {
        titleEl.classList.toggle("text-blue-900", active);
        titleEl.classList.toggle("text-slate-800", !active);
      }
    });
  }

  function loadDraft() {
    try {
      const raw = localStorage.getItem(DRAFT_KEY);
      if (!raw) return false;
      const d = JSON.parse(raw);
      if (d.mode && ["both", "spt", "sppd"].includes(d.mode)) setModePillActive(d.mode);
      if (Array.isArray(d.selectedPegawai)) state.selectedPegawai = d.selectedPegawai;
      if (d.dasar !== undefined) $("dasar").value = d.dasar;
      if (d.maksud !== undefined) $("maksud").value = d.maksud;
      if (d.tempatTujuan !== undefined) $("tempatTujuan").value = d.tempatTujuan;
      if (d.alatAngkut !== undefined) $("alatAngkut").value = d.alatAngkut;
      if (d.tanggalSurat) $("tanggalSurat").value = d.tanggalSurat;
      if (d.tanggalMulai) $("tanggalMulai").value = d.tanggalMulai;
      if (d.tanggalSelesai) $("tanggalSelesai").value = d.tanggalSelesai;
      if (d.tingkatBiaya !== undefined) $("tingkatBiaya").value = d.tingkatBiaya;
      if (d.keteranganLain !== undefined) $("keteranganLain").value = d.keteranganLain;
      if (d.pengikutTambahan !== undefined) $("pengikutTambahan").value = d.pengikutTambahan;
      if (d.cantumkanSptDiSppd !== undefined) $("cantumkanSptDiSppd").checked = Boolean(d.cantumkanSptDiSppd);
      if (d.sertakanTtd !== undefined) $("sertakanTtd").checked = Boolean(d.sertakanTtd);
      return true;
    } catch (_) {
      return false;
    }
  }

  function loadPmbDraft() {
    try {
      const raw = localStorage.getItem(PMB_DRAFT_KEY);
      if (!raw) return false;
      const d = JSON.parse(raw);
      if (d.pmbTanggalSurat) $("pmbTanggalSurat").value = d.pmbTanggalSurat;
      if (d.pmbKotaPenetapan !== undefined) $("pmbKotaPenetapan").value = d.pmbKotaPenetapan;
      if (d.pmbSifat !== undefined) $("pmbSifat").value = d.pmbSifat;
      if (d.pmbLampiran !== undefined) $("pmbLampiran").value = d.pmbLampiran;
      if (d.pmbHal !== undefined) $("pmbHal").value = d.pmbHal;
      if (d.pmbKepada !== undefined) $("pmbKepada").value = d.pmbKepada;
      if (d.pmbDiTempat !== undefined) $("pmbDiTempat").value = d.pmbDiTempat;
      if (d.pmbSalam !== undefined) $("pmbSalam").value = d.pmbSalam;
      if (d.pmbIsiSurat !== undefined) $("pmbIsiSurat").value = d.pmbIsiSurat;
      if (d.pmbHariTanggal !== undefined) $("pmbHariTanggal").value = d.pmbHariTanggal;
      if (d.pmbWaktu !== undefined) $("pmbWaktu").value = d.pmbWaktu;
      if (d.pmbTempatTujuan !== undefined) $("pmbTempatTujuan").value = d.pmbTempatTujuan;
      if (d.pmbRincianKeterangan !== undefined) $("pmbRincianKeterangan").value = d.pmbRincianKeterangan;
      if (d.pmbPenutup !== undefined && d.pmbPenutup !== "") $("pmbPenutup").value = d.pmbPenutup;
      if (d.pmbTembusan !== undefined) $("pmbTembusan").value = d.pmbTembusan;
      if (d.pmbJabatanPenandatangan !== undefined) $("pmbJabatanPenandatangan").value = d.pmbJabatanPenandatangan;
      if (d.pmbNamaPenandatangan !== undefined) $("pmbNamaPenandatangan").value = d.pmbNamaPenandatangan;
      if (d.pmbNipPenandatangan !== undefined) $("pmbNipPenandatangan").value = d.pmbNipPenandatangan;
      if (d.pmbSertakanTtd !== undefined) $("pmbSertakanTtd").checked = Boolean(d.pmbSertakanTtd);
      return true;
    } catch (_) {
      return false;
    }
  }

  async function refreshSuggestedNumbersByDate() {
    const tgl = $("tanggalSurat").value;
    const res = await apiFetch(`${API_BASE}/suggest-numbers${tgl ? "?tanggal=" + encodeURIComponent(tgl) : ""}`);
    const nums = await res.json();
    if (!$("nomorSpt").dataset.manual) $("nomorSpt").value = nums.nomor_spt;
    if (!$("nomorSppd").dataset.manual) $("nomorSppd").value = nums.nomor_sppd;
    renderPreview();
  }

  async function refreshPmbSuggestedNumbersByDate() {
    const tgl = $("pmbTanggalSurat").value;
    const res = await apiFetch(`${API_BASE}/suggest-numbers${tgl ? "?tanggal=" + encodeURIComponent(tgl) : ""}`);
    const nums = await res.json();
    if (!$("nomorPemberitahuan").dataset.manual && nums.nomor_pemberitahuan) {
      $("nomorPemberitahuan").value = nums.nomor_pemberitahuan;
    }
    renderPmbPreview();
  }

  function updateAutoDateHelpers() {
    const tglMulai = $("tanggalMulai").value;
    if ($("tanggalSelesai").value && tglMulai && $("tanggalSelesai").value < tglMulai) {
      $("tanggalSelesai").value = tglMulai;
    }
    const tglSelesai = $("tanggalSelesai").value || tglMulai;
    const hariTglEl = $("hariTanggalSpt");
    if (!hariTglEl.dataset.manual) {
      hariTglEl.value = formatHariTanggalId(tglMulai, tglSelesai);
    }
    const lamaEl = $("lamaPerjalanan");
    if (!lamaEl.dataset.manual) {
      lamaEl.value = hitungLamaHari(tglMulai, tglSelesai);
    }
  }

  function updateModeVisibility() {
    const m = state.mode;
    const showSpt = m === "both" || m === "spt";
    const showSppd = m === "both" || m === "sppd";

    $("fieldNomorSpt").classList.toggle("hidden", !showSpt);
    $("fieldHariTanggalSpt").classList.toggle("hidden", !showSpt);
    $("fieldDasar").classList.toggle("hidden", !showSpt);

    $("fieldNomorSppd").classList.toggle("hidden", !showSppd);
    $("fieldLamaPerjalanan").classList.toggle("hidden", !showSppd);
    $("fieldAlatAngkut").classList.toggle("hidden", !showSppd);
    $("fieldTempatBerangkat").classList.toggle("hidden", !showSppd);
    $("fieldTempatSingkat").classList.toggle("hidden", !showSppd);
    $("fieldAnggaranInstansi").classList.toggle("hidden", !showSppd);
    $("fieldAnggaranAkun").classList.toggle("hidden", !showSppd);
    $("fieldTingkatBiaya").classList.toggle("hidden", !showSppd);
    $("fieldKeteranganLain").classList.toggle("hidden", !showSppd);
    $("fieldPengikut").classList.toggle("hidden", !showSppd);
    $("rowCantumkanSpt").classList.toggle("hidden", !(showSpt && showSppd));

    $("prevTabSpt").classList.toggle("hidden", !showSpt);
    $("prevTabSppd").classList.toggle("hidden", !showSppd);
    $("prevTabSppd2").classList.toggle("hidden", !showSppd);

    if (m === "spt") state.previewTab = "spt";
    if (m === "sppd" && state.previewTab === "spt") state.previewTab = "sppd";
    document.querySelectorAll(".preview-tab").forEach((btn) => {
      const active = btn.dataset.preview === state.previewTab;
      btn.classList.toggle("active", active);
      btn.classList.toggle("bg-blue-900", active);
      btn.classList.toggle("text-white", active);
      btn.classList.toggle("bg-slate-100", !active);
      btn.classList.toggle("text-slate-600", !active);
    });

    $("multiSppdOption").classList.toggle("hidden", !(showSppd && state.selectedPegawai.length > 1));
    renderPreview();
  }

  function renderPresets() {
    const bar = $("presetBar");
    const pmbBar = $("pmbPresetBar");
    bar.innerHTML = "";
    if (pmbBar) pmbBar.innerHTML = "";

    (state.presets || []).forEach((pre) => {
      const isPmbPreset = pre.mode === "pemberitahuan";
      const targetBar = isPmbPreset ? pmbBar : bar;
      if (!targetBar) return;

      const chip = document.createElement("div");
      chip.className = "inline-flex items-center gap-1.5 bg-slate-100 hover:bg-blue-50 border border-slate-200 hover:border-blue-300 rounded-full px-3 py-1.5 text-xs font-bold text-slate-700 hover:text-blue-900 cursor-pointer transition";
      chip.innerHTML = `<span>${escapeHtml(pre.nama)}</span><span class="text-slate-400 hover:text-rose-600 ml-1 px-1" title="Hapus preset" data-delpre="${pre.id}">&times;</span>`;
      chip.addEventListener("click", (e) => {
        if (e.target.dataset.delpre) return;
        if (isPmbPreset) {
          const ex = pre.extra || {};
          $("pmbSifat").value = ex.sifat || "Penting";
          $("pmbLampiran").value = ex.lampiran || "-";
          $("pmbHal").value = pre.maksud || "";
          $("pmbKepada").value = ex.kepada || "";
          $("pmbDiTempat").value = ex.di_tempat || "Tempat";
          $("pmbSalam").value = ex.salam_pembuka || "Dengan hormat,";
          $("pmbIsiSurat").value = ex.isi_surat || "";
          $("pmbHariTanggal").value = ex.hari_tanggal_pemberitahuan || "";
          $("pmbWaktu").value = ex.waktu_pelaksanaan || "";
          $("pmbTempatTujuan").value = pre.tempat_tujuan || "";
          $("pmbRincianKeterangan").value = ex.rincian_keterangan || "";
          $("pmbPenutup").value = ex.penutup_pemberitahuan || (state.pengaturan.penutup_pemberitahuan || "Demikian pemberitahuan ini kami sampaikan. Atas perhatian dan kerja sama Bapak/Ibu kami ucapkan terima kasih.");
          $("pmbTembusan").value = ex.tembusan || "";
          renderPmbPreview();
          savePmbDraft();
        } else {
          if (pre.mode) setModePillActive(pre.mode);
          $("dasar").value = pre.dasar || "";
          $("maksud").value = pre.maksud || "";
          $("tempatTujuan").value = pre.tempat_tujuan || "";
          if (pre.alat_angkut) $("alatAngkut").value = pre.alat_angkut;
          if (pre.anggaran_akun) $("anggaranAkun").value = pre.anggaran_akun;
          updateModeVisibility();
          saveDraft();
        }
        showToast(`Preset "${pre.nama}" diterapkan`);
      });
      chip.querySelector("[data-delpre]").addEventListener("click", async (e) => {
        e.stopPropagation();
        const res = await apiFetch(`${API_BASE}/presets/${pre.id}`, { method: "DELETE" });
        const data = await res.json();
        state.presets = data.presets;
        renderPresets();
        showToast("Preset dihapus");
      });
      targetBar.appendChild(chip);
    });
  }

  function renderPegawaiSelect() {
    const sel = $("pegawaiSelect");
    const current = sel.value;
    sel.innerHTML = '<option value="">-- Pilih Pegawai dari Daftar --</option>';
    state.pegawaiMaster.forEach((p) => {
      const opt = document.createElement("option");
      opt.value = p.id;
      opt.textContent = `${p.nama} — ${p.jabatan}${p.nip ? " (" + p.nip + ")" : ""}`;
      sel.appendChild(opt);
    });
    sel.value = current;

    const signers = state.pegawaiMaster.filter((p) => p.is_penandatangan);
    const signerOptions = signers.length ? signers : state.pegawaiMaster;
    ["penandatanganQuickSelect", "pmbPenandatanganQuickSelect"].forEach((selectId) => {
      const ttdSel = $(selectId);
      if (!ttdSel) return;
      ttdSel.innerHTML = '<option value="">-- Ganti Penandatangan --</option>';
      signerOptions.forEach((p) => {
        const opt = document.createElement("option");
        opt.value = p.id;
        opt.textContent = `${p.nama} (${p.jabatan})`;
        ttdSel.appendChild(opt);
      });
    });
  }

  function renderSelectedPegawai() {
    const container = $("selectedPegawaiList");
    container.innerHTML = "";
    if (state.selectedPegawai.length === 0) {
      container.innerHTML =
        '<div class="text-xs text-slate-500 py-2">Belum ada pegawai dipilih. Pilih dari daftar di atas atau klik <b>+ Ketik Manual</b>.</div>';
    }
    state.selectedPegawai.forEach((pg, idx) => {
      const card = document.createElement("div");
      card.className = "rounded-2xl border border-slate-200 bg-slate-50/70 p-4";
      card.innerHTML = `
        <div class="flex items-center justify-between gap-2 mb-3">
          <strong class="text-xs font-extrabold text-blue-900">Pegawai ${idx + 1}</strong>
          <div class="flex items-center gap-1.5">
            ${idx > 0 ? `<button type="button" class="px-2 py-1 rounded-lg bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs font-bold" data-up="${idx}" title="Geser ke atas">&uarr;</button>` : ""}
            ${idx < state.selectedPegawai.length - 1 ? `<button type="button" class="px-2 py-1 rounded-lg bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs font-bold" data-down="${idx}" title="Geser ke bawah">&darr;</button>` : ""}
            <button type="button" class="px-2.5 py-1 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 hover:bg-rose-100 text-xs font-bold" data-remove="${idx}">Hapus</button>
          </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label class="block text-[11px] font-bold text-slate-600 mb-1">Nama</label>
            <input type="text" data-idx="${idx}" data-field="nama" value="${escapeHtml(pg.nama)}" class="w-full rounded-xl border-slate-300 text-xs sm:text-sm" />
          </div>
          <div>
            <label class="block text-[11px] font-bold text-slate-600 mb-1">NIP</label>
            <input type="text" data-idx="${idx}" data-field="nip" value="${escapeHtml(pg.nip)}" class="w-full rounded-xl border-slate-300 text-xs sm:text-sm" />
          </div>
          <div>
            <label class="block text-[11px] font-bold text-slate-600 mb-1">Pangkat / Golongan</label>
            <input type="text" data-idx="${idx}" data-field="pangkat_golongan" value="${escapeHtml(pg.pangkat_golongan)}" class="w-full rounded-xl border-slate-300 text-xs sm:text-sm" />
          </div>
          <div>
            <label class="block text-[11px] font-bold text-slate-600 mb-1">Jabatan</label>
            <input type="text" data-idx="${idx}" data-field="jabatan" value="${escapeHtml(pg.jabatan)}" class="w-full rounded-xl border-slate-300 text-xs sm:text-sm" />
          </div>
        </div>
      `;
      container.appendChild(card);
    });

    container.querySelectorAll("button[data-up]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const i = Number(btn.dataset.up);
        [state.selectedPegawai[i - 1], state.selectedPegawai[i]] = [state.selectedPegawai[i], state.selectedPegawai[i - 1]];
        renderSelectedPegawai();
        saveDraft();
      });
    });

    container.querySelectorAll("button[data-down]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const i = Number(btn.dataset.down);
        [state.selectedPegawai[i], state.selectedPegawai[i + 1]] = [state.selectedPegawai[i + 1], state.selectedPegawai[i]];
        renderSelectedPegawai();
        saveDraft();
      });
    });

    container.querySelectorAll("button[data-remove]").forEach((btn) => {
      btn.addEventListener("click", () => {
        state.selectedPegawai.splice(Number(btn.dataset.remove), 1);
        renderSelectedPegawai();
        updateModeVisibility();
        saveDraft();
      });
    });

    container.querySelectorAll("input[data-idx]").forEach((inp) => {
      inp.addEventListener("input", () => {
        const i = Number(inp.dataset.idx);
        state.selectedPegawai[i][inp.dataset.field] = inp.value;
        renderPreview();
        saveDraft();
      });
    });

    $("multiSppdOption").classList.toggle(
      "hidden",
      !((state.mode === "both" || state.mode === "sppd") && state.selectedPegawai.length > 1)
    );
    renderPreview();
  }

  function renderPreview() {
    const box = $("previewContainer");
    const defaultSchool = state.pengaturan.nama_sekolah || "SLB Negeri Grobogan";
    const pegawai = state.selectedPegawai.length
      ? state.selectedPegawai
      : [{ nama: "...", nip: "...", pangkat_golongan: "...", jabatan: "...", instansi: defaultSchool }];

    const kota = $("kotaPenetapan").value || "Grobogan";
    const tglSurat = formatTanggalId($("tanggalSurat").value) || "...";
    const tglMulai = formatTanggalId($("tanggalMulai").value) || "...";
    const tglSelesaiVal = $("tanggalSelesai").value || $("tanggalMulai").value;
    const tglSelesai = formatTanggalId(tglSelesaiVal) || "...";
    const tglSelesaiDd = formatDdMmYyyy(tglSelesaiVal) || "...";
    const hariTgl = $("hariTanggalSpt").value || formatHariTanggalId($("tanggalMulai").value, tglSelesaiVal);
    const lama = $("lamaPerjalanan").value || hitungLamaHari($("tanggalMulai").value, tglSelesaiVal);
    const maksud = $("maksud").value || "...";
    const tujuan = $("tempatTujuan").value || "...";
    const tempatSingkat = $("tempatKedudukanSingkat").value || "SLBN Grobogan";
    const dasar = escapeHtml($("dasar").value || "...").replace(/\n/g, "<br>");
    const namaTtd = $("namaPenandatangan").value || "Sudarni, S.Pd.";
    const nipTtd = $("nipPenandatangan").value || "197303262007012008";
    const jabTtd = $("jabatanPenandatangan").value || "Kepala SLB Negeri Grobogan";
    const ppkJab = $("ppkJabatan").value || "Kepala Sekolah";
    const useTtd = $("sertakanTtd")?.checked || false;

    const sigImg = (heightPx = 56, extraStyle = "") => useTtd
      ? `<img src="${IMG_TTD_KEPSEK}" alt="TTD" style="height:${heightPx}px;width:auto;object-fit:contain;mix-blend-mode:multiply;display:block;${extraStyle}" />`
      : "";

    const kopHtml = `
      <div class="surat-kop-wrap">
        <img src="${IMG_PEMPROV}" alt="Logo Pemprov" class="surat-kop-logo" />
        <div class="surat-kop-text">
          <div class="k1">PEMERINTAH PROVINSI JAWA TENGAH</div>
          <div class="k2">DINAS PENDIDIKAN</div>
          <div class="k3">${escapeHtml((defaultSchool || "SLB NEGERI GROBOGAN").toUpperCase())}</div>
          <div class="k4">${escapeHtml(SCHOOL_ADDRESS)}<br>Telepon ${escapeHtml(SCHOOL_PHONE)}, Laman ${escapeHtml(SCHOOL_URL)}<br>Pos-el ${escapeHtml(SCHOOL_EMAIL)}</div>
        </div>
        <img src="${IMG_SEKOLAH}" alt="Logo Sekolah" class="surat-kop-logo" />
      </div>
    `;

    if (state.previewTab === "spt") {
      const pegHtml = pegawai
        .map((pg, idx) => {
          const prefix = pegawai.length > 1 ? `${idx + 1}. ` : "";
          return `
            <tr><td style="width:120px;">${prefix}Nama</td><td style="width:12px;">:</td><td>${escapeHtml(pg.nama)}</td></tr>
            <tr><td>${pegawai.length > 1 ? "&nbsp;&nbsp;&nbsp;&nbsp;NIP" : "NIP"}</td><td>:</td><td>${escapeHtml(pg.nip || "-")}</td></tr>
            <tr><td>${pegawai.length > 1 ? "&nbsp;&nbsp;&nbsp;&nbsp;Jabatan" : "Jabatan"}</td><td>:</td><td>${escapeHtml(pg.jabatan || "-")}</td></tr>
            ${pegawai.length > 1 && idx < pegawai.length - 1 ? '<tr><td colspan="3" style="height:6px;"></td></tr>' : ""}
          `;
        })
        .join("");

      const untukText = maksud.toLowerCase().startsWith("untuk ") ? maksud : `Untuk ${maksud} pada :`;

      box.innerHTML = `
        ${kopHtml}
        <div class="surat-doc-title">SURAT PERINTAH TUGAS</div>
        <div class="surat-doc-nomor">Nomor : ${escapeHtml($("nomorSpt").value || "...")}</div>
        <table class="surat-table-plain">
          <tr><td style="width:120px;">Dasar</td><td style="width:12px;">:</td><td>${dasar}</td></tr>
        </table>
        <p style="margin:10px 0 8px;">${escapeHtml(defaultSchool)} menugaskan kepada:</p>
        <table class="surat-table-plain">${pegHtml}</table>
        <p style="margin:12px 0 6px;">${escapeHtml(untukText)}</p>
        <table class="surat-table-plain">
          <tr><td style="width:120px;">Hari / Tanggal</td><td style="width:12px;">:</td><td>${escapeHtml(hariTgl || "...")}</td></tr>
          <tr><td>Tempat</td><td>:</td><td>${escapeHtml(tujuan)}</td></tr>
        </table>
        <p style="margin:14px 0;">${escapeHtml(state.pengaturan.penutup_spt || "Demikian surat tugas ini dibuat agar dilaksanakan dengan sebaik – baiknya dan penuh tanggung jawab.")}</p>
        <div class="surat-ttd-wrap">
          <div class="surat-ttd-box">
            <div>${escapeHtml(kota)}, ${escapeHtml(tglSurat)}</div>
            <div>${escapeHtml(jabTtd)}</div>
            <div class="surat-ttd-space" style="position:relative;display:flex;align-items:center;padding-left:18px;">${sigImg(58, "margin-top:4px;margin-bottom:-10px;")}</div>
            <div><strong>${escapeHtml(namaTtd)}</strong></div>
            <div>NIP. ${escapeHtml(nipTtd)}</div>
          </div>
        </div>
      `;
    } else if (state.previewTab === "sppd") {
      const pg = pegawai[0];
      const jabInst = `${pg.jabatan || "-"} / ${pg.instansi || defaultSchool}`;
      const pengikutTambahan = ($("pengikutTambahan").value || "").trim();
      const pengikutAuto =
        $("sppdModeSelect").value === "utama_dan_pengikut" && pegawai.length > 1
          ? pegawai
              .slice(1)
              .map((p, i) => `${i + 1}. ${p.nama}${p.nip && p.nip !== "-" ? " (NIP. " + p.nip + ")" : ""}`)
              .join("<br>")
          : "";
      const pengikutAll = [pengikutAuto, escapeHtml(pengikutTambahan).replace(/\n/g, "<br>")]
        .filter(Boolean)
        .join("<br>");

      let ketDisplay = $("keteranganLain").value || "";
      if ($("cantumkanSptDiSppd").checked && $("nomorSpt").value.trim() && state.mode === "both") {
        const note = `Berdasarkan SPT Nomor ${$("nomorSpt").value.trim()}`;
        ketDisplay = ketDisplay ? `${ketDisplay}; ${note}` : note;
      }

      box.innerHTML = `
        ${kopHtml}
        <div class="surat-doc-title" style="font-size:12.5px;">SURAT PERINTAH PERJALANAN DINAS (SPPD)</div>
        <div class="surat-doc-nomor">Nomor : ${escapeHtml($("nomorSppd").value || "...")}</div>
        <table class="surat-sppd-table">
          <tr><td style="width:28px;">1</td><td style="width:42%;">Pejabat Pembuat Komitmen</td><td>${escapeHtml(ppkJab)}</td></tr>
          <tr><td>2</td><td>Nama/NIP Pegawai yang melaksanakan perjalanan dinas</td><td>${escapeHtml(pg.nama)}<br>NIP. ${escapeHtml(pg.nip || "-")}</td></tr>
          <tr><td>3</td><td>a. Pangkat dan Golongan<br>b. Jabatan/Instansi<br>c. Tingkat Biaya Perjalanan Dinas</td><td>a. ${escapeHtml(pg.pangkat_golongan || "-")}<br>b. ${escapeHtml(jabInst)}<br>c. ${escapeHtml($("tingkatBiaya").value)}</td></tr>
          <tr><td>4</td><td>Maksud Perjalanan Dinas</td><td>${escapeHtml(maksud)}</td></tr>
          <tr><td>5</td><td>Alat angkut yang dipergunakan</td><td>${escapeHtml($("alatAngkut").value || "-")}</td></tr>
          <tr><td>6</td><td>a. Tempat berangkat<br>b. Tempat Tujuan</td><td>a. ${escapeHtml($("tempatBerangkat").value || defaultSchool)}<br>b. ${escapeHtml(tujuan)}</td></tr>
          <tr><td>7</td><td>a. Lamanya Perjalanan Dinas<br>b. Tanggal berangkat<br>c. Tanggal harus kembali/tiba di tempat baru *)</td><td>a. ${escapeHtml(lama)}<br>b. ${escapeHtml(tglMulai)}<br>c. ${escapeHtml(tglSelesai)}</td></tr>
          <tr><td>8</td><td>Pengikut :</td><td>${pengikutAll || "&nbsp;"}</td></tr>
          <tr><td>9</td><td>Pembebanan Anggaran<br>a. Instansi<br>b. Akun</td><td>&nbsp;<br>a. ${escapeHtml($("anggaranInstansi").value)}<br>b. ${escapeHtml($("anggaranAkun").value)}</td></tr>
          <tr><td>10</td><td>Keterangan lain - lain</td><td>${escapeHtml(ketDisplay)}</td></tr>
        </table>
        <div class="surat-ttd-wrap" style="margin-top:8px;">
          <div class="surat-ttd-box" style="font-size:10.5px;">
            <div>Dikeluarkan di : ${escapeHtml(kota)}</div>
            <div>Pada Tanggal : ${escapeHtml(tglSurat)}</div>
            <div style="margin-top:4px;">Ditetapkan di ${escapeHtml(kota)}</div>
            <div>Tanggal ${escapeHtml(tglSurat)}</div>
            <div style="margin-top:4px;">${escapeHtml(state.pengaturan.jabatan_pa_kpa || "Pengguna Anggaran/Kuasa Pengguna Anggaran")}</div>
            <div class="surat-ttd-space" style="height:36px;display:flex;align-items:center;padding-left:18px;">${sigImg(48, "margin-top:2px;margin-bottom:-8px;")}</div>
            <div><strong>${escapeHtml(namaTtd)}</strong></div>
            <div>NIP ${escapeHtml(nipTtd)}</div>
          </div>
        </div>
      `;
    } else if (state.previewTab === "sppd2") {
      box.innerHTML = `
        <div style="font-size:10px;color:#64748b;margin-bottom:8px;font-weight:700;">SPPD HALAMAN 2 (LEMBAR PENGESAHAN PERJALANAN)</div>
        <table class="surat-sppd-table">
          <tr>
            <td style="width:50%;"></td>
            <td style="width:50%;">
              <div>I. Berangkat dari (Tempat Kedudukan) : ${escapeHtml(tempatSingkat)}</div>
              <div>Ke : ${escapeHtml(tujuan)}</div>
              <div>Pada Tanggal : ${escapeHtml(tglMulai)}</div>
              <div style="margin-top:4px;">Kepala</div>
              <div style="height:28px;display:flex;align-items:center;padding-left:14px;">${sigImg(38, "margin-bottom:-6px;")}</div>
              <div><strong>${escapeHtml(namaTtd)}</strong></div>
              <div>NIP. ${escapeHtml(nipTtd)}</div>
            </td>
          </tr>
          <tr>
            <td>
              <div>II. Tiba di : .................</div>
              <div>Pada Tanggal : .................</div>
              <div>Kepala :</div>
              <div style="height:24px;"></div>
              <div>(..........................)</div>
              <div>NIP</div>
            </td>
            <td>
              <div>Berangkat dari : .................</div>
              <div>Ke : .................</div>
              <div>Pada Tanggal : .................</div>
              <div>Kepala</div>
              <div style="height:20px;"></div>
              <div>(..........................)</div>
              <div>NIP</div>
            </td>
          </tr>
          <tr>
            <td>
              <div>III. Tiba di : .................</div>
              <div>Pada Tanggal : .................</div>
              <div>Kepala :</div>
              <div style="height:24px;"></div>
              <div>(..........................)</div>
              <div>NIP</div>
            </td>
            <td>
              <div>Berangkat dari : .................</div>
              <div>Ke : .................</div>
              <div>Pada Tanggal : .................</div>
              <div>Kepala</div>
              <div style="height:20px;"></div>
              <div>(..........................)</div>
              <div>NIP</div>
            </td>
          </tr>
          <tr>
            <td>
              <div>IV. Tiba di : ${escapeHtml(tempatSingkat)}</div>
              <div>Pada Tanggal : ${escapeHtml(tglSelesaiDd)}</div>
              <div>Kepala :</div>
              <div style="height:28px;display:flex;align-items:center;padding-left:14px;">${sigImg(38, "margin-bottom:-6px;")}</div>
              <div><strong>${escapeHtml(namaTtd)}</strong></div>
              <div>NIP. ${escapeHtml(nipTtd)}</div>
            </td>
            <td>
              <div style="font-size:9.5px;">Telah diperiksa, dengan keterangan bahwa perjalanan tersebut atas benar-benar dilaksanakan atas perintah dan semata-mata untuk kepentingan jabatan serta dalam waktu sesingkat-singkatnya.</div>
              <div style="margin-top:6px;">Pejabat Pembuat Komitmen</div>
              <div style="height:26px;display:flex;align-items:center;padding-left:14px;">${sigImg(38, "margin-bottom:-6px;")}</div>
              <div><strong>${escapeHtml(namaTtd)}</strong></div>
              <div>NIP. ${escapeHtml(nipTtd)}</div>
            </td>
          </tr>
          <tr>
            <td>VII.</td>
            <td>Catatan Lain-Lain</td>
          </tr>
          <tr>
            <td>VIII.</td>
            <td style="font-size:9px;"><strong>PERHATIAN:</strong> Pengguna Anggaran/Kuasa Pengguna Anggaran yang menerbitkan SPPD, pejabat yang mengesahkan tanggal berangkat/tiba, serta bendahara pengeluaran bertanggung jawab berdasarkan peraturan Keuangan Daerah...</td>
          </tr>
        </table>
      `;
    }
    updateConsistencyWarnings("spt_sppd");
  }

  function renderPmbPreview() {
    const box = $("pmbPreviewContainer");
    if (!box) return;
    const defaultSchool = state.pengaturan.nama_sekolah || "SLB Negeri Grobogan";
    const kota = $("pmbKotaPenetapan").value || "Grobogan";
    const tglSurat = formatTanggalId($("pmbTanggalSurat").value) || "...";
    const jabTtd = $("pmbJabatanPenandatangan").value || "Kepala SLB Negeri Grobogan";
    const namaTtd = $("pmbNamaPenandatangan").value || "Sudarni, S.Pd.";
    const nipTtd = $("pmbNipPenandatangan").value || "197303262007012008";
    const useTtd = $("pmbSertakanTtd")?.checked || false;

    const sigImg = useTtd
      ? `<img src="${IMG_TTD_KEPSEK}" alt="TTD" style="height:58px;width:auto;object-fit:contain;mix-blend-mode:multiply;display:block;margin-top:4px;margin-bottom:-10px;" />`
      : "";

    const kopHtml = `
      <div class="surat-kop-wrap">
        <img src="${IMG_PEMPROV}" alt="Logo Pemprov" class="surat-kop-logo" />
        <div class="surat-kop-text">
          <div class="k1">PEMERINTAH PROVINSI JAWA TENGAH</div>
          <div class="k2">DINAS PENDIDIKAN</div>
          <div class="k3">${escapeHtml((defaultSchool || "SLB NEGERI GROBOGAN").toUpperCase())}</div>
          <div class="k4">${escapeHtml(SCHOOL_ADDRESS)}<br>Telepon ${escapeHtml(SCHOOL_PHONE)}, Laman ${escapeHtml(SCHOOL_URL)}<br>Pos-el ${escapeHtml(SCHOOL_EMAIL)}</div>
        </div>
        <img src="${IMG_SEKOLAH}" alt="Logo Sekolah" class="surat-kop-logo" />
      </div>
    `;

    const noPmb = $("nomorPemberitahuan").value.trim() || "...";
    const sifat = $("pmbSifat").value || "Penting";
    const lampiran = $("pmbLampiran").value.trim() || "-";
    const hal = $("pmbHal").value.trim() || "...";
    const kepadaRaw = $("pmbKepada").value.trim() || "Bapak/Ibu Wali Murid";
    const kepadaLines = kepadaRaw.split(/\r\n|\r|\n/).map((s) => s.trim()).filter(Boolean);
    if (kepadaLines.length && !/^yth\.?/i.test(kepadaLines[0])) {
      kepadaLines[0] = "Yth. " + kepadaLines[0];
    }
    const diTempat = $("pmbDiTempat").value.trim();
    const diClean = diTempat ? diTempat.replace(/^di\s+/i, "") : "";
    const kepadaHtml = [
      "Kepada",
      ...kepadaLines.map((l) => escapeHtml(l)),
      ...(diClean ? [`di ${escapeHtml(diClean)}`] : []),
    ].join("<br>");

    const salam = $("pmbSalam").value.trim() || "Dengan hormat,";
    const isiRaw = $("pmbIsiSurat").value.trim();
    const isiParas = isiRaw
      ? isiRaw.split(/\r\n|\r|\n/).map((s) => s.trim()).filter(Boolean)
      : ["Berdasarkan program kerja sekolah, bersama ini kami sampaikan pemberitahuan resmi kepada Bapak/Ibu."];
    const isiHtml = isiParas.map((p) => `<p style="margin:0 0 8px;text-align:justify;line-height:1.5;">${escapeHtml(p)}</p>`).join("");

    const jadwalPairs = [
      ["Hari / Tanggal", $("pmbHariTanggal").value.trim()],
      ["Waktu", $("pmbWaktu").value.trim()],
      ["Tempat", $("pmbTempatTujuan").value.trim()],
      ["Keterangan", $("pmbRincianKeterangan").value.trim()],
    ].filter((pair) => pair[1] !== "");
    const jadwalHtml = jadwalPairs.length
      ? `<table class="surat-table-plain" style="margin:6px 0 10px 22px;width:calc(100% - 22px);">${jadwalPairs
          .map(([lbl, val]) => `<tr><td style="width:110px;">${escapeHtml(lbl)}</td><td style="width:12px;">:</td><td>${escapeHtml(val)}</td></tr>`)
          .join("")}</table>`
      : "";

    const penutupPmb = $("pmbPenutup").value.trim() || state.pengaturan.penutup_pemberitahuan || "Demikian pemberitahuan ini kami sampaikan. Atas perhatian dan kerja sama Bapak/Ibu kami ucapkan terima kasih.";
    const tembLines = ($("pmbTembusan").value || "").split(/\r\n|\r|\n/).map((s) => s.trim()).filter(Boolean);
    const tembHtml = tembLines.length
      ? `<div style="margin-top:16px;font-size:10.5px;">
           <div style="font-weight:700;text-decoration:underline;margin-bottom:3px;">Tembusan :</div>
           <div style="padding-left:14px;">${tembLines.map((ln, idx) => `<div>${escapeHtml(/^\d+\./.test(ln) ? ln : `${idx + 1}. ${ln}`)}</div>`).join("")}</div>
         </div>`
      : "";

    box.innerHTML = `
      ${kopHtml}
      <table class="surat-table-plain" style="margin-top:6px;margin-bottom:12px;">
        <tr>
          <td style="width:64px;">Nomor</td>
          <td style="width:10px;">:</td>
          <td style="width:38%;">${escapeHtml(noPmb)}</td>
          <td style="padding-left:16px;white-space:nowrap;">${escapeHtml(kota)}, ${escapeHtml(tglSurat)}</td>
        </tr>
        <tr>
          <td>Sifat</td>
          <td>:</td>
          <td>${escapeHtml(sifat)}</td>
          <td rowspan="3" style="padding-left:16px;vertical-align:top;">${kepadaHtml}</td>
        </tr>
        <tr>
          <td>Lampiran</td>
          <td>:</td>
          <td>${escapeHtml(lampiran)}</td>
        </tr>
        <tr>
          <td>Hal</td>
          <td>:</td>
          <td><strong>${escapeHtml(hal)}</strong></td>
        </tr>
      </table>
      <p style="margin:10px 0 8px;">${escapeHtml(salam)}</p>
      ${isiHtml}
      ${jadwalHtml}
      <p style="margin:10px 0 12px;text-align:justify;line-height:1.5;">${escapeHtml(penutupPmb)}</p>
      <div class="surat-ttd-wrap">
        <div class="surat-ttd-box">
          <div>${escapeHtml(jabTtd)}</div>
          <div class="surat-ttd-space" style="position:relative;display:flex;align-items:center;padding-left:18px;">${sigImg}</div>
          <div><strong>${escapeHtml(namaTtd)}</strong></div>
          <div>NIP. ${escapeHtml(nipTtd)}</div>
        </div>
      </div>
      ${tembHtml}
    `;
    updateConsistencyWarnings("pemberitahuan");
  }

  function renderPegawaiTable() {
    const q = ($("searchPegawai").value || "").toLowerCase();
    const tbody = $("pegawaiTableBody");
    tbody.innerHTML = "";
    const filtered = state.pegawaiMaster.filter(
      (p) =>
        p.nama.toLowerCase().includes(q) ||
        (p.nip || "").toLowerCase().includes(q) ||
        (p.jabatan || "").toLowerCase().includes(q)
    );
    if (filtered.length === 0) {
      tbody.innerHTML = '<tr><td colspan="4" class="py-6 text-center text-slate-400 text-xs">Tidak ada data pegawai ditemukan.</td></tr>';
      return;
    }
    filtered.forEach((p) => {
      const tr = document.createElement("tr");
      tr.className = "hover:bg-slate-50/70";
      const badgeTtd = p.is_penandatangan ? ' <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800 ml-1">Penandatangan</span>' : "";
      tr.innerHTML = `
        <td class="py-3 px-3">
          <strong class="text-slate-900 font-bold text-xs sm:text-sm">${escapeHtml(p.nama)}</strong>${badgeTtd}
          <div class="text-[11px] text-slate-500 mt-0.5">NIP. ${escapeHtml(p.nip || "-")}</div>
        </td>
        <td class="py-3 px-3 text-xs text-slate-700">${escapeHtml(p.pangkat_golongan || "-")}</td>
        <td class="py-3 px-3 text-xs text-slate-700">${escapeHtml(p.jabatan || "-")}</td>
        <td class="py-3 px-3 text-right">
          <div class="inline-flex items-center gap-1.5">
            <button type="button" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-blue-50 text-slate-700 hover:text-blue-900 text-xs font-bold transition" data-edit="${p.id}">Edit</button>
            <button type="button" class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition" data-del="${p.id}">Hapus</button>
          </div>
        </td>
      `;
      tbody.appendChild(tr);
    });

    tbody.querySelectorAll("button[data-edit]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const pg = state.pegawaiMaster.find((x) => String(x.id) === String(btn.dataset.edit));
        if (!pg) return;
        $("editPegawaiId").value = pg.id;
        $("pgNama").value = pg.nama;
        $("pgNip").value = pg.nip || "";
        $("pgPangkat").value = pg.pangkat_golongan || "";
        $("pgJabatan").value = pg.jabatan || "";
        $("pgInstansi").value = pg.instansi || (state.pengaturan.nama_sekolah || "SLB Negeri Grobogan");
        $("pgIsPenandatangan").checked = Boolean(pg.is_penandatangan);
        $("pegawaiFormTitle").textContent = "Edit Data Pegawai";
        $("btnCancelEditPegawai").classList.remove("hidden");
      });
    });

    tbody.querySelectorAll("button[data-del]").forEach((btn) => {
      btn.addEventListener("click", async () => {
        if (!confirm("Hapus pegawai ini dari daftar?")) return;
        const res = await apiFetch(`${API_BASE}/pegawai/${btn.dataset.del}`, { method: "DELETE" });
        const data = await res.json();
        state.pegawaiMaster = data.pegawai;
        renderPegawaiSelect();
        renderPegawaiTable();
        updateStatsBar();
        showToast("Data pegawai dihapus");
      });
    });
  }

  function renderRiwayatTable() {
    const q = ($("searchRiwayat").value || "").toLowerCase();
    const tbody = $("riwayatTableBody");
    tbody.innerHTML = "";
    const filtered = (state.riwayat || []).filter(
      (r) =>
        (r.pegawai_ringkas || "").toLowerCase().includes(q) ||
        (r.maksud || "").toLowerCase().includes(q) ||
        (r.hal || "").toLowerCase().includes(q) ||
        (r.tempat_tujuan || "").toLowerCase().includes(q) ||
        (r.nomor_spt || "").toLowerCase().includes(q) ||
        (r.nomor_sppd || "").toLowerCase().includes(q) ||
        (r.nomor_pemberitahuan || "").toLowerCase().includes(q)
    );
    if (filtered.length === 0) {
      tbody.innerHTML = '<tr><td colspan="3" class="py-8 text-center text-slate-400 text-xs">Belum ada riwayat surat.</td></tr>';
      return;
    }
    filtered.forEach((r) => {
      const tr = document.createElement("tr");
      tr.className = "hover:bg-slate-50/70";
      const nums = [
        r.nomor_spt ? `SPT: ${escapeHtml(r.nomor_spt)}` : "",
        r.nomor_sppd ? `SPPD: ${escapeHtml(r.nomor_sppd)}` : "",
        r.nomor_pemberitahuan ? `Pemberitahuan: ${escapeHtml(r.nomor_pemberitahuan)}` : "",
      ]
        .filter(Boolean)
        .join("<br>");
      const links = (r.files || [])
        .map((f) => `<a class="px-2.5 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-xs font-bold transition" href="${f.download_url}" download>${escapeHtml(f.jenis)}</a>`)
        .join("");
      const descText = r.mode === "pemberitahuan"
        ? `${r.hal || r.maksud || "-"}${r.tempat_tujuan ? " (" + r.tempat_tujuan + ")" : ""}`
        : `${r.maksud || "-"}${r.tempat_tujuan ? " (" + r.tempat_tujuan + ")" : ""}`;
      tr.innerHTML = `
        <td class="py-3 px-3 align-top">
          <div class="text-[11px] text-slate-400">${escapeHtml(r.created_at)}</div>
          <div class="text-xs font-mono text-slate-700 mt-0.5">${nums}</div>
        </td>
        <td class="py-3 px-3 align-top">
          <strong class="text-slate-900 font-bold text-xs sm:text-sm">${escapeHtml(r.pegawai_ringkas)}</strong>
          <div class="text-xs text-slate-500 mt-0.5">${escapeHtml(descText)}</div>
        </td>
        <td class="py-3 px-3 text-right align-top">
          <div class="inline-flex flex-wrap justify-end gap-1.5">
            ${links}
            <button type="button" class="px-2.5 py-1 rounded-lg bg-blue-900 hover:bg-blue-800 text-white text-xs font-bold transition" data-dup="${r.id}">Duplikat</button>
            <button type="button" class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition" data-delrw="${r.id}">Hapus</button>
          </div>
        </td>
      `;
      tbody.appendChild(tr);
    });

    tbody.querySelectorAll("button[data-dup]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const rw = state.riwayat.find((x) => String(x.id) === String(btn.dataset.dup));
        if (!rw || !rw.payload) return;
        const p = rw.payload;
        if (p.mode === "pemberitahuan") {
          $("pmbKotaPenetapan").value = p.kota_penetapan || (state.pengaturan.kota_penetapan || "Grobogan");
          $("pmbSifat").value = p.sifat || "Penting";
          $("pmbLampiran").value = p.lampiran || "-";
          $("pmbHal").value = p.hal || "";
          $("pmbKepada").value = p.kepada || "";
          $("pmbDiTempat").value = p.di_tempat || "Tempat";
          $("pmbSalam").value = p.salam_pembuka || "Dengan hormat,";
          $("pmbIsiSurat").value = p.isi_surat || "";
          $("pmbHariTanggal").value = p.hari_tanggal_pemberitahuan || "";
          $("pmbWaktu").value = p.waktu_pelaksanaan || "";
          $("pmbTempatTujuan").value = p.tempat_tujuan || "";
          $("pmbRincianKeterangan").value = p.rincian_keterangan || "";
          $("pmbPenutup").value = p.penutup_pemberitahuan || "";
          $("pmbTembusan").value = p.tembusan || "";
          $("pmbJabatanPenandatangan").value = p.jabatan_penandatangan || state.pengaturan.jabatan_penandatangan || "Kepala SLB Negeri Grobogan";
          $("pmbNamaPenandatangan").value = p.nama_penandatangan || state.pengaturan.nama_penandatangan || "Sudarni, S.Pd.";
          $("pmbNipPenandatangan").value = p.nip_penandatangan || state.pengaturan.nip_penandatangan || "197303262007012008";
          $("pmbSertakanTtd").checked = Boolean(p.sertakan_ttd);
          renderPmbPreview();
          savePmbDraft();
          switchTab("tab-pemberitahuan");
          showToast("Data surat pemberitahuan diduplikat ke form (nomor surat tetap memakai nomor baru)");
          return;
        }
        setModePillActive(p.mode || "both");
        state.selectedPegawai = (p.pegawai || []).map((x) => ({ ...x }));
        $("dasar").value = p.dasar || "";
        $("maksud").value = p.maksud || "";
        $("tempatTujuan").value = p.tempat_tujuan || "";
        $("alatAngkut").value = p.alat_angkut || "Travel";
        $("tempatBerangkat").value = p.tempat_berangkat || "SLB Negeri Grobogan";
        $("tempatKedudukanSingkat").value = p.tempat_kedudukan_singkat || "SLBN Grobogan";
        $("anggaranInstansi").value = p.anggaran_instansi || "";
        $("anggaranAkun").value = p.anggaran_akun || "5.2.2.15.01";
        $("tingkatBiaya").value = p.tingkat_biaya || "";
        $("keteranganLain").value = p.keterangan_lain || "";
        $("pengikutTambahan").value = p.pengikut_tambahan || "";
        $("cantumkanSptDiSppd").checked = Boolean(p.cantumkan_spt_di_sppd);
        $("sertakanTtd").checked = Boolean(p.sertakan_ttd);
        renderSelectedPegawai();
        updateModeVisibility();
        saveDraft();
        switchTab("tab-buat");
        showToast("Data surat diduplikat ke form (nomor surat tetap memakai nomor baru)");
      });
    });

    tbody.querySelectorAll("button[data-delrw]").forEach((btn) => {
      btn.addEventListener("click", async () => {
        if (!confirm("Hapus riwayat surat beserta file arsipnya?")) return;
        const res = await apiFetch(`${API_BASE}/riwayat/${btn.dataset.delrw}`, { method: "DELETE" });
        const data = await res.json();
        state.riwayat = data.riwayat;
        renderRiwayatTable();
        updateStatsBar();
        showToast("Riwayat surat dihapus");
      });
    });
  }

  function populatePengaturanForm(cfg) {
    $("cfgNamaSekolah").value = cfg.nama_sekolah || "";
    $("cfgNamaSingkat").value = cfg.nama_singkat || "";
    $("cfgKodeSpt").value = cfg.kode_spt || "";
    $("cfgKodeSppd").value = cfg.kode_sppd || "";
    $("cfgKodePemberitahuan").value = cfg.kode_pemberitahuan || "400.3.5";
    $("cfgUrutSpt").value = cfg.nomor_urut_spt || 1;
    $("cfgUrutSppd").value = cfg.nomor_urut_sppd || 1;
    $("cfgUrutPemberitahuan").value = cfg.nomor_urut_pemberitahuan || 1;
    $("cfgKota").value = cfg.kota_penetapan || "Grobogan";
    $("cfgAkun").value = cfg.anggaran_akun || "";
    $("cfgAnggaranInstansi").value = cfg.anggaran_instansi || "";
    $("cfgAlatAngkut").value = cfg.alat_angkut_default || "Travel";
    $("cfgJabatanTtd").value = cfg.jabatan_penandatangan || "";
    $("cfgPpkJabatan").value = cfg.ppk_jabatan || "Kepala Sekolah";
    $("cfgNamaTtd").value = cfg.nama_penandatangan || "";
    $("cfgNipTtd").value = cfg.nip_penandatangan || "";
    $("cfgJabatanPa").value = cfg.jabatan_pa_kpa || "";
    $("cfgPenutupSpt").value = cfg.penutup_spt || "";
    $("cfgPenutupPemberitahuan").value = cfg.penutup_pemberitahuan || "Demikian pemberitahuan ini kami sampaikan. Atas perhatian dan kerja sama Bapak/Ibu kami ucapkan terima kasih.";
    $("cfgAiProvider").value = cfg.ai_provider || "gemini";
    $("cfgAiModel").value = cfg.ai_model || (cfg.ai_provider === "openai_compatible" ? "gpt-4o-mini" : "gemini-2.5-flash");
    $("cfgAiBaseUrl").value = cfg.ai_base_url || "";
    $("cfgAiApiKey").value = "";
    $("cfgClearAiKey").checked = false;
    $("cfgClearAiKeyWrap").classList.toggle("hidden", cfg.ai_source !== "database");
    syncAiStatusBadges(cfg);
  }

  function syncAiStatusBadges(cfg) {
    const c = cfg || state.pengaturan || {};
    const ok = Boolean(c.ai_configured);
    const providerLabel = c.ai_provider === "openai_compatible" ? "OpenAI-Comp" : "Gemini";
    const modelLabel = c.ai_model || (c.ai_provider === "openai_compatible" ? "gpt-4o-mini" : "gemini-2.5-flash");
    const masked = c.ai_api_key_masked ? ` (${c.ai_api_key_masked})` : "";

    const cfgBadge = $("cfgAiKeyStatusBadge");
    if (cfgBadge) {
      cfgBadge.textContent = ok
        ? (c.ai_source === "env" ? `Aktif dari .env${masked}` : `Tersimpan terenkripsi${masked}`)
        : "API Key belum diatur";
      cfgBadge.className = ok
        ? "px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200"
        : "px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200";
    }

    [$("sptAiStatusBtn"), $("pmbAiStatusBtn")].forEach((btn) => {
      if (!btn) return;
      btn.textContent = ok ? `AI Siap (${providerLabel}: ${modelLabel})` : "Atur API Key AI \u2192";
      btn.className = ok
        ? "px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 hover:bg-emerald-100 transition"
        : "px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200 hover:bg-amber-100 transition";
    });
  }

  function applyPengaturanToMainForm(cfg, suggested) {
    $("nomorSpt").value = suggested.nomor_spt;
    $("nomorSppd").value = suggested.nomor_sppd;
    if (suggested.nomor_pemberitahuan) $("nomorPemberitahuan").value = suggested.nomor_pemberitahuan;
    $("kotaPenetapan").value = cfg.kota_penetapan || "Grobogan";
    $("pmbKotaPenetapan").value = cfg.kota_penetapan || "Grobogan";
    $("tempatBerangkat").value = cfg.nama_sekolah || "SLB Negeri Grobogan";
    $("tempatKedudukanSingkat").value = cfg.nama_singkat || "SLBN Grobogan";
    $("anggaranInstansi").value = cfg.anggaran_instansi || "";
    $("anggaranAkun").value = cfg.anggaran_akun || "5.2.2.15.01";
    $("alatAngkut").value = cfg.alat_angkut_default || "Travel";
    $("jabatanPenandatangan").value = cfg.jabatan_penandatangan || "Kepala SLB Negeri Grobogan";
    $("pmbJabatanPenandatangan").value = cfg.jabatan_penandatangan || "Kepala SLB Negeri Grobogan";
    $("ppkJabatan").value = cfg.ppk_jabatan || "Kepala Sekolah";
    $("namaPenandatangan").value = cfg.nama_penandatangan || "Sudarni, S.Pd.";
    $("pmbNamaPenandatangan").value = cfg.nama_penandatangan || "Sudarni, S.Pd.";
    $("nipPenandatangan").value = cfg.nip_penandatangan || "197303262007012008";
    $("pmbNipPenandatangan").value = cfg.nip_penandatangan || "197303262007012008";
    if (!$("pmbPenutup").value.trim() && cfg.penutup_pemberitahuan) {
      $("pmbPenutup").value = cfg.penutup_pemberitahuan;
    }
  }

  function switchTab(tabId) {
    document.querySelectorAll(".surat-nav-btn").forEach((b) => {
      const active = b.dataset.tab === tabId;
      b.classList.toggle("active", active);
      b.classList.toggle("bg-white", active);
      b.classList.toggle("text-blue-950", active);
      b.classList.toggle("shadow-md", active);
      b.classList.toggle("bg-white/10", !active);
      b.classList.toggle("text-white", !active);
    });
    document.querySelectorAll(".surat-tab-panel").forEach((p) => {
      const active = p.id === tabId;
      p.classList.toggle("hidden", !active);
      p.classList.toggle("block", active);
    });
    const prevMain = $("previewContainer");
    const prevPmb = $("pmbPreviewContainer");
    if (prevMain && prevPmb) {
      const isPmbTab = tabId === "tab-pemberitahuan";
      prevMain.classList.toggle("surat-print-target", !isPmbTab);
      prevPmb.classList.toggle("surat-print-target", isPmbTab);
    }
  }

  async function init() {
    try {
      const res = await apiFetch(`${API_BASE}/init`);
      const data = await res.json();
      state.pegawaiMaster = data.pegawai || [];
      state.pengaturan = data.pengaturan || {};
      state.riwayat = data.riwayat || [];
      state.presets = data.presets || [];

      $("tanggalSurat").value = data.today;
      $("pmbTanggalSurat").value = data.today;
      $("tanggalMulai").value = data.today;
      $("tanggalSelesai").value = data.today;
      $("nmTanggal").value = data.today;
      applyPengaturanToMainForm(state.pengaturan, data.suggested_numbers);

      loadDraft();
      loadPmbDraft();
      updateAutoDateHelpers();
      await refreshSuggestedNumbersByDate();
      await refreshPmbSuggestedNumbersByDate();

      populatePengaturanForm(state.pengaturan);
      renderPresets();
      renderPegawaiSelect();
      renderSelectedPegawai();
      renderPegawaiTable();
      renderRiwayatTable();
      syncNomorStateFromServer(data, false);
      updateModeVisibility();
      renderPmbPreview();
      updateConsistencyWarnings("spt_sppd");
      updateConsistencyWarnings("pemberitahuan");
    } catch (e) {
      if (e.message !== "Unauthorized") {
        showToast("Gagal memuat data awal: " + e.message);
      }
    }
  }

  // Event Listeners
  document.querySelectorAll(".surat-nav-btn").forEach((btn) => {
    btn.addEventListener("click", () => switchTab(btn.dataset.tab));
  });

  document.querySelectorAll(".mode-pill").forEach((pill) => {
    pill.addEventListener("click", () => {
      setModePillActive(pill.dataset.mode);
      updateModeVisibility();
      saveDraft();
    });
  });

  document.querySelectorAll(".preview-tab").forEach((tab) => {
    tab.addEventListener("click", () => {
      state.previewTab = tab.dataset.preview;
      document.querySelectorAll(".preview-tab").forEach((t) => {
        const active = t === tab;
        t.classList.toggle("active", active);
        t.classList.toggle("bg-blue-900", active);
        t.classList.toggle("text-white", active);
        t.classList.toggle("bg-slate-100", !active);
        t.classList.toggle("text-slate-600", !active);
      });
      renderPreview();
    });
  });

  $("btnPrintPreview").addEventListener("click", () => window.print());
  $("btnPrintFromResult").addEventListener("click", () => window.print());

  $("btnAddSelectedPegawai").addEventListener("click", () => {
    const id = $("pegawaiSelect").value;
    if (!id) {
      showToast("Pilih pegawai terlebih dahulu");
      return;
    }
    const pg = state.pegawaiMaster.find((x) => String(x.id) === String(id));
    if (!pg) return;
    state.selectedPegawai.push({
      nama: pg.nama,
      nip: pg.nip || "-",
      pangkat_golongan: pg.pangkat_golongan || "-",
      jabatan: pg.jabatan || "Guru",
      instansi: pg.instansi || (state.pengaturan.nama_sekolah || "SLB Negeri Grobogan"),
    });
    $("pegawaiSelect").value = "";
    renderSelectedPegawai();
    saveDraft();
  });

  $("btnAddBlankPegawai").addEventListener("click", () => {
    state.selectedPegawai.push({
      nama: "",
      nip: "",
      pangkat_golongan: "",
      jabatan: "Guru",
      instansi: state.pengaturan.nama_sekolah || "SLB Negeri Grobogan",
    });
    renderSelectedPegawai();
    saveDraft();
  });

  $("penandatanganQuickSelect").addEventListener("change", () => {
    const id = $("penandatanganQuickSelect").value;
    if (!id) return;
    const pg = state.pegawaiMaster.find((x) => String(x.id) === String(id));
    if (!pg) return;
    $("namaPenandatangan").value = pg.nama;
    $("nipPenandatangan").value = pg.nip || "";
    if (pg.jabatan) $("jabatanPenandatangan").value = pg.jabatan;
    renderPreview();
    showToast(`Penandatangan diubah ke ${pg.nama}`);
  });

  $("btnSavePreset").addEventListener("click", async () => {
    const nama = prompt("Nama preset kegiatan (contoh: Aktivasi PIP / Rakor Dinas):");
    if (!nama || !nama.trim()) return;
    const res = await apiFetch(`${API_BASE}/presets`, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        nama: nama.trim(),
        mode: state.mode,
        dasar: $("dasar").value.trim(),
        maksud: $("maksud").value.trim(),
        tempat_tujuan: $("tempatTujuan").value.trim(),
        alat_angkut: $("alatAngkut").value.trim(),
        anggaran_akun: $("anggaranAkun").value.trim(),
      }),
    });
    const data = await res.json();
    state.presets = data.presets;
    renderPresets();
    showToast("Preset kegiatan tersimpan");
  });

  $("btnResetForm").addEventListener("click", async () => {
    state.selectedPegawai = [];
    $("dasar").value = "";
    $("maksud").value = "";
    $("tempatTujuan").value = "";
    $("tingkatBiaya").value = "";
    $("keteranganLain").value = "";
    $("pengikutTambahan").value = "";
    $("sertakanTtd").checked = false;
    $("hariTanggalSpt").dataset.manual = "";
    $("lamaPerjalanan").dataset.manual = "";
    $("nomorSpt").dataset.manual = "";
    $("nomorSppd").dataset.manual = "";
    localStorage.removeItem(DRAFT_KEY);
    updateAutoDateHelpers();
    await refreshSuggestedNumbersByDate();
    renderSelectedPegawai();
    showToast("Form dibersihkan");
  });

  $("btnResetNomorSpt").addEventListener("click", async () => {
    $("nomorSpt").dataset.manual = "";
    await refreshSuggestedNumbersByDate();
  });

  $("btnResetNomorSppd").addEventListener("click", async () => {
    $("nomorSppd").dataset.manual = "";
    await refreshSuggestedNumbersByDate();
  });

  $("nomorSpt").addEventListener("input", () => {
    $("nomorSpt").dataset.manual = "1";
    renderPreview();
  });
  $("nomorSppd").addEventListener("input", () => {
    $("nomorSppd").dataset.manual = "1";
    renderPreview();
  });

  $("tanggalSurat").addEventListener("change", async () => {
    await refreshSuggestedNumbersByDate();
    saveDraft();
  });

  $("tanggalMulai").addEventListener("change", () => {
    if (!$("tanggalSelesai").value || $("tanggalSelesai").value < $("tanggalMulai").value) {
      $("tanggalSelesai").value = $("tanggalMulai").value;
    }
    updateAutoDateHelpers();
    renderPreview();
    saveDraft();
    updateConsistencyWarnings("spt_sppd");
  });

  $("tanggalSelesai").addEventListener("change", () => {
    updateAutoDateHelpers();
    renderPreview();
    saveDraft();
    updateConsistencyWarnings("spt_sppd");
  });

  $("hariTanggalSpt").addEventListener("input", () => {
    $("hariTanggalSpt").dataset.manual = $("hariTanggalSpt").value.trim() ? "1" : "";
    renderPreview();
    updateConsistencyWarnings("spt_sppd");
  });

  $("lamaPerjalanan").addEventListener("input", () => {
    $("lamaPerjalanan").dataset.manual = $("lamaPerjalanan").value.trim() ? "1" : "";
    renderPreview();
  });

  $("sppdModeSelect").addEventListener("change", renderPreview);
  $("cantumkanSptDiSppd").addEventListener("change", () => {
    renderPreview();
    saveDraft();
  });
  $("sertakanTtd").addEventListener("change", () => {
    renderPreview();
    saveDraft();
  });

  [
    "kotaPenetapan",
    "dasar",
    "maksud",
    "tempatTujuan",
    "alatAngkut",
    "tempatBerangkat",
    "tempatKedudukanSingkat",
    "anggaranInstansi",
    "anggaranAkun",
    "tingkatBiaya",
    "keteranganLain",
    "pengikutTambahan",
    "jabatanPenandatangan",
    "ppkJabatan",
    "namaPenandatangan",
    "nipPenandatangan",
  ].forEach((id) => {
    $(id).addEventListener("input", () => {
      renderPreview();
      saveDraft();
      updateConsistencyWarnings("spt_sppd");
    });
  });

  $("btnGenerate").addEventListener("click", async () => {
    if (state.selectedPegawai.length === 0) {
      showToast("Minimal pilih atau tambahkan 1 pegawai");
      return;
    }
    if (!($("maksud").value || "").trim()) {
      showToast("Isi maksud perjalanan / uraian tugas terlebih dahulu");
      $("maksud").focus();
      return;
    }

    const btn = $("btnGenerate");
    const origHtml = btn.innerHTML;
    btn.disabled = true;
    btn.textContent = "Sedang membuat dokumen...";

    try {
      const payload = {
        mode: state.mode,
        sppd_mode: $("sppdModeSelect").value,
        auto_increment: $("autoIncrement").checked,
        cantumkan_spt_di_sppd: $("cantumkanSptDiSppd").checked,
        sertakan_ttd: $("sertakanTtd").checked,
        nomor_spt: $("nomorSpt").value.trim(),
        nomor_sppd: $("nomorSppd").value.trim(),
        dasar: $("dasar").value.trim(),
        maksud: $("maksud").value.trim(),
        tempat_tujuan: $("tempatTujuan").value.trim(),
        tempat_berangkat: $("tempatBerangkat").value.trim(),
        tempat_kedudukan_singkat: $("tempatKedudukanSingkat").value.trim(),
        tanggal_surat: $("tanggalSurat").value,
        tanggal_mulai: $("tanggalMulai").value,
        tanggal_selesai: $("tanggalSelesai").value || $("tanggalMulai").value,
        hari_tanggal_spt: $("hariTanggalSpt").value.trim(),
        lama_perjalanan: $("lamaPerjalanan").value.trim(),
        alat_angkut: $("alatAngkut").value.trim(),
        tingkat_biaya: $("tingkatBiaya").value.trim(),
        pengikut_tambahan: $("pengikutTambahan").value.trim(),
        anggaran_instansi: $("anggaranInstansi").value.trim(),
        anggaran_akun: $("anggaranAkun").value.trim(),
        keterangan_lain: $("keteranganLain").value.trim(),
        kota_penetapan: $("kotaPenetapan").value.trim(),
        jabatan_penandatangan: $("jabatanPenandatangan").value.trim(),
        nama_penandatangan: $("namaPenandatangan").value.trim(),
        nip_penandatangan: $("nipPenandatangan").value.trim(),
        ppk_jabatan: $("ppkJabatan").value.trim(),
        jabatan_pa_kpa: state.pengaturan.jabatan_pa_kpa || "Pengguna Anggaran/Kuasa Pengguna Anggaran",
        penutup_spt: state.pengaturan.penutup_spt || "",
        pegawai: state.selectedPegawai,
      };

      const res = await apiFetch(`${API_BASE}/generate`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(payload),
      });
      if (!res.ok) {
        const err = await res.json().catch(() => ({}));
        throw new Error(err.detail || "Gagal membuat dokumen");
      }
      const data = await res.json();
      state.pengaturan = data.pengaturan;
      state.riwayat = data.riwayat;

      $("nomorSpt").dataset.manual = "";
      $("nomorSppd").dataset.manual = "";
      $("nomorSpt").value = data.suggested_numbers.nomor_spt;
      $("nomorSppd").value = data.suggested_numbers.nomor_sppd;
      populatePengaturanForm(state.pengaturan);
      renderRiwayatTable();
      syncNomorStateFromServer(data, true);

      const filesBox = $("resultFiles");
      filesBox.innerHTML = "";
      data.files.forEach((f) => {
        const row = document.createElement("div");
        row.className = "flex flex-wrap items-center justify-between gap-3 bg-white border border-emerald-200 rounded-2xl px-4 py-3";
        row.innerHTML = `
          <span class="text-xs sm:text-sm font-bold text-slate-800">${escapeHtml(f.label)} <small class="font-normal text-slate-400">(${escapeHtml(f.filename)})</small></span>
          <a class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-xs" href="${f.download_url}" download>Unduh .docx</a>
        `;
        filesBox.appendChild(row);
      });
      if (data.zip_url) {
        const zipRow = document.createElement("div");
        zipRow.className = "flex flex-wrap items-center justify-between gap-3 bg-white border border-emerald-200 rounded-2xl px-4 py-3";
        zipRow.innerHTML = `
          <span class="text-xs sm:text-sm font-bold text-slate-800">Unduh semua dokumen sekaligus (.zip)</span>
          <a class="px-3.5 py-2 rounded-xl bg-blue-900 hover:bg-blue-800 text-white text-xs font-bold transition shadow-xs" href="${data.zip_url}" download>Unduh Semua (.zip)</a>
        `;
        filesBox.appendChild(zipRow);
      }

      $("resultBox").classList.remove("hidden");
      $("resultBox").scrollIntoView({ behavior: "smooth", block: "nearest" });
      showToast("Dokumen .docx berhasil dibuat!");
    } catch (err) {
      if (err.message !== "Unauthorized") {
        showToast("Error: " + err.message);
      }
    } finally {
      btn.disabled = false;
      btn.innerHTML = origHtml;
    }
  });

  // ---------------- Surat Pemberitahuan Tab Events ----------------
  $("btnGoNomorFromPmb").addEventListener("click", () => switchTab("tab-nomor"));
  $("btnPrintPmbPreview").addEventListener("click", () => window.print());
  $("btnPrintFromPmbResult").addEventListener("click", () => window.print());

  $("pmbPenandatanganQuickSelect").addEventListener("change", () => {
    const id = $("pmbPenandatanganQuickSelect").value;
    if (!id) return;
    const pg = state.pegawaiMaster.find((x) => String(x.id) === String(id));
    if (!pg) return;
    $("pmbNamaPenandatangan").value = pg.nama;
    $("pmbNipPenandatangan").value = pg.nip || "";
    if (pg.jabatan) $("pmbJabatanPenandatangan").value = pg.jabatan;
    renderPmbPreview();
    savePmbDraft();
    showToast(`Penandatangan diubah ke ${pg.nama}`);
  });

  $("btnSavePmbPreset").addEventListener("click", async () => {
    const nama = prompt("Nama preset surat pemberitahuan (contoh: Rapat Wali Murid / Libur Semester):");
    if (!nama || !nama.trim()) return;
    const res = await apiFetch(`${API_BASE}/presets`, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        nama: nama.trim(),
        mode: "pemberitahuan",
        dasar: $("pmbSifat").value,
        maksud: $("pmbHal").value.trim(),
        tempat_tujuan: $("pmbTempatTujuan").value.trim(),
        alat_angkut: "-",
        anggaran_akun: "-",
        extra: {
          sifat: $("pmbSifat").value,
          lampiran: $("pmbLampiran").value.trim() || "-",
          kepada: $("pmbKepada").value.trim(),
          di_tempat: $("pmbDiTempat").value.trim() || "Tempat",
          salam_pembuka: $("pmbSalam").value.trim() || "Dengan hormat,",
          isi_surat: $("pmbIsiSurat").value.trim(),
          hari_tanggal_pemberitahuan: $("pmbHariTanggal").value.trim(),
          waktu_pelaksanaan: $("pmbWaktu").value.trim(),
          rincian_keterangan: $("pmbRincianKeterangan").value.trim(),
          penutup_pemberitahuan: $("pmbPenutup").value.trim(),
          tembusan: $("pmbTembusan").value.trim(),
        },
      }),
    });
    const data = await res.json();
    state.presets = data.presets;
    renderPresets();
    showToast("Preset surat pemberitahuan tersimpan");
  });

  $("btnResetPmbForm").addEventListener("click", async () => {
    $("pmbHal").value = "";
    $("pmbIsiSurat").value = "";
    $("pmbHariTanggal").value = "";
    $("pmbWaktu").value = "";
    $("pmbTempatTujuan").value = "";
    $("pmbRincianKeterangan").value = "";
    $("pmbTembusan").value = "";
    $("pmbLampiran").value = "-";
    $("pmbPenutup").value = state.pengaturan.penutup_pemberitahuan || "Demikian pemberitahuan ini kami sampaikan. Atas perhatian dan kerja sama Bapak/Ibu kami ucapkan terima kasih.";
    $("pmbSertakanTtd").checked = false;
    $("nomorPemberitahuan").dataset.manual = "";
    localStorage.removeItem(PMB_DRAFT_KEY);
    await refreshPmbSuggestedNumbersByDate();
    showToast("Form surat pemberitahuan dibersihkan");
  });

  $("btnResetNomorPemberitahuan").addEventListener("click", async () => {
    $("nomorPemberitahuan").dataset.manual = "";
    await refreshPmbSuggestedNumbersByDate();
  });

  $("nomorPemberitahuan").addEventListener("input", () => {
    $("nomorPemberitahuan").dataset.manual = "1";
    renderPmbPreview();
  });

  $("pmbTanggalSurat").addEventListener("change", async () => {
    await refreshPmbSuggestedNumbersByDate();
    savePmbDraft();
  });

  $("pmbSertakanTtd").addEventListener("change", () => {
    renderPmbPreview();
    savePmbDraft();
  });

  [
    "pmbKotaPenetapan",
    "pmbSifat",
    "pmbLampiran",
    "pmbHal",
    "pmbKepada",
    "pmbDiTempat",
    "pmbSalam",
    "pmbIsiSurat",
    "pmbHariTanggal",
    "pmbWaktu",
    "pmbTempatTujuan",
    "pmbRincianKeterangan",
    "pmbPenutup",
    "pmbTembusan",
    "pmbJabatanPenandatangan",
    "pmbNamaPenandatangan",
    "pmbNipPenandatangan",
  ].forEach((id) => {
    $(id).addEventListener("input", () => {
      renderPmbPreview();
      savePmbDraft();
      updateConsistencyWarnings("pemberitahuan");
    });
  });

  $("btnGeneratePemberitahuan").addEventListener("click", async () => {
    if (!($("pmbHal").value || "").trim()) {
      showToast("Isi Perihal / Hal surat pemberitahuan terlebih dahulu");
      $("pmbHal").focus();
      return;
    }
    if (!($("pmbIsiSurat").value || "").trim()) {
      showToast("Isi konten surat pemberitahuan terlebih dahulu");
      $("pmbIsiSurat").focus();
      return;
    }

    const btn = $("btnGeneratePemberitahuan");
    const origHtml = btn.innerHTML;
    btn.disabled = true;
    btn.textContent = "Sedang membuat dokumen...";

    try {
      const payload = {
        mode: "pemberitahuan",
        auto_increment: $("pmbAutoIncrement").checked,
        sertakan_ttd: $("pmbSertakanTtd").checked,
        nomor_pemberitahuan: $("nomorPemberitahuan").value.trim(),
        tanggal_surat: $("pmbTanggalSurat").value,
        kota_penetapan: $("pmbKotaPenetapan").value.trim(),
        sifat: $("pmbSifat").value,
        lampiran: $("pmbLampiran").value.trim() || "-",
        hal: $("pmbHal").value.trim(),
        kepada: $("pmbKepada").value.trim() || "Bapak/Ibu Wali Murid",
        di_tempat: $("pmbDiTempat").value.trim(),
        salam_pembuka: $("pmbSalam").value.trim() || "Dengan hormat,",
        isi_surat: $("pmbIsiSurat").value.trim(),
        hari_tanggal_pemberitahuan: $("pmbHariTanggal").value.trim(),
        waktu_pelaksanaan: $("pmbWaktu").value.trim(),
        tempat_tujuan: $("pmbTempatTujuan").value.trim(),
        rincian_keterangan: $("pmbRincianKeterangan").value.trim(),
        penutup_pemberitahuan: $("pmbPenutup").value.trim(),
        tembusan: $("pmbTembusan").value.trim(),
        jabatan_penandatangan: $("pmbJabatanPenandatangan").value.trim(),
        nama_penandatangan: $("pmbNamaPenandatangan").value.trim(),
        nip_penandatangan: $("pmbNipPenandatangan").value.trim(),
        pegawai: [],
      };

      const res = await apiFetch(`${API_BASE}/generate`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(payload),
      });
      if (!res.ok) {
        const err = await res.json().catch(() => ({}));
        throw new Error(err.detail || "Gagal membuat surat pemberitahuan");
      }
      const data = await res.json();
      state.pengaturan = data.pengaturan;
      state.riwayat = data.riwayat;

      $("nomorPemberitahuan").dataset.manual = "";
      if (data.suggested_numbers?.nomor_pemberitahuan) {
        $("nomorPemberitahuan").value = data.suggested_numbers.nomor_pemberitahuan;
      }
      populatePengaturanForm(state.pengaturan);
      renderRiwayatTable();
      syncNomorStateFromServer(data, true);

      const filesBox = $("pmbResultFiles");
      filesBox.innerHTML = "";
      data.files.forEach((f) => {
        const row = document.createElement("div");
        row.className = "flex flex-wrap items-center justify-between gap-3 bg-white border border-emerald-200 rounded-2xl px-4 py-3";
        row.innerHTML = `
          <span class="text-xs sm:text-sm font-bold text-slate-800">${escapeHtml(f.label)} <small class="font-normal text-slate-400">(${escapeHtml(f.filename)})</small></span>
          <a class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-xs" href="${f.download_url}" download>Unduh .docx</a>
        `;
        filesBox.appendChild(row);
      });

      $("pmbResultBox").classList.remove("hidden");
      $("pmbResultBox").scrollIntoView({ behavior: "smooth", block: "nearest" });
      showToast("Surat pemberitahuan .docx berhasil dibuat!");
    } catch (err) {
      if (err.message !== "Unauthorized") {
        showToast("Error: " + err.message);
      }
    } finally {
      btn.disabled = false;
      btn.innerHTML = origHtml;
    }
  });

  // Pegawai CRUD + CSV + Sync
  $("pegawaiForm").addEventListener("submit", async (e) => {
    e.preventDefault();
    const editId = $("editPegawaiId").value;
    const payload = {
      nama: $("pgNama").value.trim(),
      nip: $("pgNip").value.trim(),
      pangkat_golongan: $("pgPangkat").value.trim(),
      jabatan: $("pgJabatan").value.trim(),
      instansi: $("pgInstansi").value.trim(),
      is_penandatangan: $("pgIsPenandatangan").checked,
    };
    const url = editId ? `${API_BASE}/pegawai/${editId}` : `${API_BASE}/pegawai`;
    const method = editId ? "PUT" : "POST";
    const res = await apiFetch(url, {
      method,
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(payload),
    });
    const data = await res.json();
    state.pegawaiMaster = data.pegawai;
    $("pegawaiForm").reset();
    $("pgJabatan").value = "Guru";
    $("pgInstansi").value = state.pengaturan.nama_sekolah || "SLB Negeri Grobogan";
    $("editPegawaiId").value = "";
    $("pegawaiFormTitle").textContent = "Tambah Pegawai Baru";
    $("btnCancelEditPegawai").classList.add("hidden");
    renderPegawaiSelect();
    renderPegawaiTable();
    updateStatsBar();
    showToast("Data pegawai disimpan");
  });

  $("btnCancelEditPegawai").addEventListener("click", () => {
    $("pegawaiForm").reset();
    $("pgJabatan").value = "Guru";
    $("pgInstansi").value = state.pengaturan.nama_sekolah || "SLB Negeri Grobogan";
    $("editPegawaiId").value = "";
    $("pegawaiFormTitle").textContent = "Tambah Pegawai Baru";
    $("btnCancelEditPegawai").classList.add("hidden");
  });

  $("importCsvInput").addEventListener("change", async (e) => {
    const file = e.target.files?.[0];
    if (!file) return;
    const csvText = await file.text();
    const res = await apiFetch(`${API_BASE}/pegawai/import`, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ csv_text: csvText }),
    });
    const data = await res.json();
    e.target.value = "";
    if (!res.ok) {
      showToast("Gagal import CSV: " + (data.detail || ""));
      return;
    }
    state.pegawaiMaster = data.pegawai;
    renderPegawaiSelect();
    renderPegawaiTable();
    updateStatsBar();
    showToast(`Import selesai: ${data.added} pegawai baru ditambahkan`);
  });

  $("btnSyncTeachers").addEventListener("click", async () => {
    const res = await apiFetch(`${API_BASE}/pegawai/sync-teachers`, { method: "POST" });
    const data = await res.json();
    state.pegawaiMaster = data.pegawai;
    renderPegawaiSelect();
    renderPegawaiTable();
    updateStatsBar();
    showToast(`Sinkronisasi selesai: ${data.added} guru/staf ditambahkan`);
  });

  $("searchPegawai").addEventListener("input", renderPegawaiTable);
  $("searchRiwayat").addEventListener("input", renderRiwayatTable);

  // Pengaturan Form
  $("pengaturanForm").addEventListener("submit", async (e) => {
    e.preventDefault();
    const payload = {
      nama_sekolah: $("cfgNamaSekolah").value.trim(),
      nama_singkat: $("cfgNamaSingkat").value.trim(),
      kota_penetapan: $("cfgKota").value.trim(),
      kode_spt: $("cfgKodeSpt").value.trim(),
      kode_sppd: $("cfgKodeSppd").value.trim(),
      kode_pemberitahuan: $("cfgKodePemberitahuan").value.trim() || "400.3.5",
      nomor_urut_spt: Number($("cfgUrutSpt").value) || 1,
      nomor_urut_sppd: Number($("cfgUrutSppd").value) || 1,
      nomor_urut_pemberitahuan: Number($("cfgUrutPemberitahuan").value) || 1,
      jabatan_penandatangan: $("cfgJabatanTtd").value.trim(),
      nama_penandatangan: $("cfgNamaTtd").value.trim(),
      nip_penandatangan: $("cfgNipTtd").value.trim(),
      ppk_jabatan: $("cfgPpkJabatan").value.trim(),
      jabatan_pa_kpa: $("cfgJabatanPa").value.trim(),
      anggaran_instansi: $("cfgAnggaranInstansi").value.trim(),
      anggaran_akun: $("cfgAkun").value.trim(),
      alat_angkut_default: $("cfgAlatAngkut").value.trim(),
      penutup_spt: $("cfgPenutupSpt").value.trim(),
      penutup_pemberitahuan: $("cfgPenutupPemberitahuan").value.trim(),
      ai_provider: $("cfgAiProvider").value,
      ai_model: $("cfgAiModel").value.trim(),
      ai_base_url: $("cfgAiBaseUrl").value.trim(),
      ai_api_key: $("cfgAiApiKey").value.trim(),
      clear_ai_api_key: $("cfgClearAiKey").checked,
    };
    const res = await apiFetch(`${API_BASE}/pengaturan`, {
      method: "PUT",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(payload),
    });
    const data = await res.json();
    state.pengaturan = data.pengaturan;
    $("nomorSpt").dataset.manual = "";
    $("nomorSppd").dataset.manual = "";
    $("nomorPemberitahuan").dataset.manual = "";
    populatePengaturanForm(state.pengaturan);
    applyPengaturanToMainForm(state.pengaturan, data.suggested_numbers);
    await refreshSuggestedNumbersByDate();
    await refreshPmbSuggestedNumbersByDate();
    syncNomorStateFromServer(data, true);
    renderPreview();
    renderPmbPreview();
    showToast("Pengaturan default & AI disimpan");
  });

  // ---------------- Asisten AI & Cek Konsistensi ----------------
  function detectIndonesianDayMismatch(textVal, fallbackIso = "") {
    const str = String(textVal || "").trim();
    if (!str) return null;

    const bulanMap = {};
    BULAN_ID.forEach((b, idx) => {
      if (idx > 0) bulanMap[b.toLowerCase()] = idx;
    });

    const dayPrefix = str.match(/\b(Minggu|Senin|Selasa|Rabu|Kamis|Jumat|Jum['’]?at|Sabtu)\b/i);
    const dmyMatch = str.match(/(\d{1,2})\s+(Januari|Februari|Maret|April|Mei|Juni|Juli|Agustus|September|Oktober|November|Desember)\s+(\d{4})/i);

    let dt = null;
    let dateLabel = "";
    if (dmyMatch) {
      const day = Number(dmyMatch[1]);
      const month = bulanMap[dmyMatch[2].toLowerCase()];
      const year = Number(dmyMatch[3]);
      dt = new Date(year, month - 1, day);
      if (dt.getFullYear() !== year || dt.getMonth() !== month - 1 || dt.getDate() !== day) {
        return `Tanggal "${dmyMatch[0]}" tidak valid di kalender.`;
      }
      dateLabel = dmyMatch[0];
    } else if (fallbackIso) {
      dt = parseIsoDate(fallbackIso);
      dateLabel = formatTanggalId(fallbackIso);
    }

    if (dayPrefix && dt) {
      const writtenDay = dayPrefix[1].replace(/['’]/g, "").toLowerCase();
      const actualDay = HARI_ID[dt.getDay()];
      if (actualDay.toLowerCase() !== writtenDay) {
        return `Nama hari "${dayPrefix[1]}" tidak cocok dengan tanggal ${dateLabel} (seharusnya hari ${actualDay}).`;
      }
    }
    return null;
  }

  function updateConsistencyWarnings(target) {
    const warnings = [];
    const hasPlaceholder = (val) => /\[[^\]\r\n]{2,40}\]/.test(String(val || ""));

    if (target === "spt_sppd") {
      const tMulai = $("tanggalMulai").value;
      const tSelesai = $("tanggalSelesai").value;
      if (tMulai && tSelesai && tSelesai < tMulai) {
        warnings.push("Tanggal kembali lebih awal dari tanggal berangkat.");
      }
      if ($("hariTanggalSpt").value.trim()) {
        const dayWarn = detectIndonesianDayMismatch($("hariTanggalSpt").value, tMulai);
        if (dayWarn) warnings.push(dayWarn);
      }
      const tujuan = ($("tempatTujuan").value || "").toLowerCase();
      const outTown = ["semarang", "solo", "surakarta", "yogyakarta", "jogja", "jakarta", "surabaya", "bandung", "ungaran", "salatiga", "magelang", "kudus", "pati", "jepara", "provinsi"].some((c) => tujuan.includes(c));
      if (state.mode === "spt" && outTown) {
        warnings.push("Tempat tujuan tampak di luar daerah, sedangkan mode masih \"Hanya SPT\". Pertimbangkan \"SPT + SPPD\".");
      }
      if ([ $("dasar").value, $("maksud").value, $("tempatTujuan").value ].some(hasPlaceholder)) {
        warnings.push("Masih ada tanda [...] pada form SPT/SPPD. Lengkapi sebelum mencetak.");
      }
      renderWarningBanner($("sptConsistencyWarnings"), warnings);
    } else {
      const ht = $("pmbHariTanggal").value.trim();
      const wk = $("pmbWaktu").value.trim();
      const tp = $("pmbTempatTujuan").value.trim();
      const ket = $("pmbRincianKeterangan").value.trim();
      if (ht) {
        const dayWarn = detectIndonesianDayMismatch(ht);
        if (dayWarn) warnings.push(dayWarn);
      }
      const timeRange = wk.match(/(\d{1,2})[.:](\d{2})\s*[-–]\s*(\d{1,2})[.:](\d{2})/);
      if (timeRange) {
        const startMin = Number(timeRange[1]) * 60 + Number(timeRange[2]);
        const endMin = Number(timeRange[3]) * 60 + Number(timeRange[4]);
        if (endMin <= startMin) {
          warnings.push(`Rentang waktu "${wk}" tampak terbalik (jam selesai lebih awal/sama dengan jam mulai).`);
        }
      }
      if ((ht || wk || tp || ket) && (!ht || !wk)) {
        warnings.push("Sebagian rincian jadwal terisi. Periksa kelengkapan Hari/Tanggal dan Waktu.");
      }
      if ([ $("pmbHal").value, $("pmbIsiSurat").value, ht, wk, tp ].some(hasPlaceholder)) {
        warnings.push("Masih ada tanda [...] pada Surat Pemberitahuan. Lengkapi sebelum mencetak.");
      }
      renderWarningBanner($("pmbConsistencyWarnings"), warnings);
    }
  }

  function renderWarningBanner(el, warnings) {
    if (!el) return;
    if (!warnings || warnings.length === 0) {
      el.classList.add("hidden");
      el.innerHTML = "";
      return;
    }
    el.innerHTML = `<div class="font-extrabold text-amber-950">Pemeriksaan Sebelum Cetak:</div><ul class="list-disc pl-4 space-y-0.5">${warnings.map((w) => `<li>${escapeHtml(w)}</li>`).join("")}</ul>`;
    el.classList.remove("hidden");
  }

  function setAiFeedback(target, msg, isError = false, warnings = []) {
    const box = $(target === "pemberitahuan" ? "pmbAiFeedback" : "sptAiFeedback");
    if (!box) return;
    if (!msg) {
      box.classList.add("hidden");
      box.innerHTML = "";
      return;
    }
    box.className = isError
      ? "flex-1 text-xs rounded-xl px-3 py-2 border border-rose-200 bg-rose-50 text-rose-800"
      : "flex-1 text-xs rounded-xl px-3 py-2 border border-emerald-200 bg-emerald-50 text-emerald-900";
    const warnHtml = (!isError && Array.isArray(warnings) && warnings.length)
      ? `<div class="mt-1 text-[11px] text-amber-800 font-semibold">${warnings.map((w) => "&bull; " + escapeHtml(w)).join("<br>")}</div>`
      : "";
    box.innerHTML = `<div class="font-semibold">${escapeHtml(msg)}</div>${warnHtml}`;
    box.classList.remove("hidden");
  }

  function setupAiPanel(cfg) {
    const {
      target,
      toggleBtnId,
      bodyId,
      statusBtnId,
      promptId,
      chipSelector,
      dropzoneId,
      fileInputId,
      pickBtnId,
      clearBtnId,
      previewId,
      fileNameId,
      generateBtnId,
      undoBtnId,
    } = cfg;

    $(toggleBtnId).addEventListener("click", () => {
      const body = $(bodyId);
      const hidden = body.classList.toggle("hidden");
      $(toggleBtnId).textContent = hidden ? "Tampilkan" : "Tutup";
    });

    $(statusBtnId).addEventListener("click", () => {
      switchTab("tab-riwayat");
      setTimeout(() => {
        const sec = $("pengaturanAiSection");
        if (sec) sec.scrollIntoView({ behavior: "smooth", block: "center" });
        if (!$("cfgAiApiKey").value && !state.pengaturan.ai_configured) {
          $("cfgAiApiKey").focus();
        }
      }, 150);
    });

    document.querySelectorAll(chipSelector).forEach((chip) => {
      chip.addEventListener("click", () => {
        $(promptId).value = chip.dataset.prompt || "";
        $(promptId).focus();
      });
    });

    const setAttachment = (file) => {
      state.aiFiles[target] = file || null;
      if (file) {
        $(fileNameId).textContent = `${file.name} (${Math.max(1, Math.round(file.size / 1024))} KB)`;
        $(previewId).classList.remove("hidden");
        $(clearBtnId).classList.remove("hidden");
      } else {
        $(fileInputId).value = "";
        $(fileNameId).textContent = "";
        $(previewId).classList.add("hidden");
        $(clearBtnId).classList.add("hidden");
      }
    };

    $(pickBtnId).addEventListener("click", () => $(fileInputId).click());
    $(clearBtnId).addEventListener("click", () => setAttachment(null));
    $(fileInputId).addEventListener("change", (e) => {
      const file = e.target.files?.[0];
      if (file) setAttachment(file);
    });

    const dz = $(dropzoneId);
    dz.addEventListener("dragover", (e) => {
      e.preventDefault();
      dz.classList.add("border-indigo-600", "bg-indigo-50/70");
    });
    dz.addEventListener("dragleave", () => {
      dz.classList.remove("border-indigo-600", "bg-indigo-50/70");
    });
    dz.addEventListener("drop", (e) => {
      e.preventDefault();
      dz.classList.remove("border-indigo-600", "bg-indigo-50/70");
      const file = e.dataTransfer?.files?.[0];
      if (file) setAttachment(file);
    });

    $(promptId).addEventListener("paste", (e) => {
      const items = e.clipboardData?.items || [];
      for (const it of items) {
        if (it.type && it.type.startsWith("image/")) {
          const blob = it.getAsFile();
          if (blob) {
            const ext = it.type.split("/")[1] || "png";
            const file = new File([blob], `screenshot_undangan.${ext}`, { type: it.type });
            setAttachment(file);
            showToast("Gambar dari clipboard otomatis dilampirkan ke AI");
            break;
          }
        }
      }
    });

    $(generateBtnId).addEventListener("click", () => runAiDraft(target));
    $(undoBtnId).addEventListener("click", () => undoAiDraft(target));
  }

  function snapshotFormForAi(target) {
    if (target === "pemberitahuan") {
      return {
        pmbSifat: $("pmbSifat").value,
        pmbLampiran: $("pmbLampiran").value,
        pmbHal: $("pmbHal").value,
        pmbKepada: $("pmbKepada").value,
        pmbDiTempat: $("pmbDiTempat").value,
        pmbSalam: $("pmbSalam").value,
        pmbIsiSurat: $("pmbIsiSurat").value,
        pmbHariTanggal: $("pmbHariTanggal").value,
        pmbWaktu: $("pmbWaktu").value,
        pmbTempatTujuan: $("pmbTempatTujuan").value,
        pmbRincianKeterangan: $("pmbRincianKeterangan").value,
        pmbPenutup: $("pmbPenutup").value,
        pmbTembusan: $("pmbTembusan").value,
      };
    }
    return {
      mode: state.mode,
      selectedPegawai: JSON.parse(JSON.stringify(state.selectedPegawai || [])),
      dasar: $("dasar").value,
      maksud: $("maksud").value,
      tempatTujuan: $("tempatTujuan").value,
      tanggalMulai: $("tanggalMulai").value,
      tanggalSelesai: $("tanggalSelesai").value,
      hariTanggalSpt: $("hariTanggalSpt").value,
      hariTanggalManual: $("hariTanggalSpt").dataset.manual || "",
      lamaPerjalanan: $("lamaPerjalanan").value,
      lamaManual: $("lamaPerjalanan").dataset.manual || "",
      alatAngkut: $("alatAngkut").value,
      keteranganLain: $("keteranganLain").value,
      sppdMode: $("sppdModeSelect").value,
    };
  }

  function undoAiDraft(target) {
    const snap = state.aiSnapshots[target];
    if (!snap) return;
    if (target === "pemberitahuan") {
      Object.entries(snap).forEach(([id, val]) => {
        if ($(id)) $(id).value = val;
      });
      $("btnUndoPmbAi").classList.add("hidden");
      renderPmbPreview();
      savePmbDraft();
    } else {
      setModePillActive(snap.mode);
      updateModeVisibility();
      state.selectedPegawai = snap.selectedPegawai || [];
      $("dasar").value = snap.dasar;
      $("maksud").value = snap.maksud;
      $("tempatTujuan").value = snap.tempatTujuan;
      $("tanggalMulai").value = snap.tanggalMulai;
      $("tanggalSelesai").value = snap.tanggalSelesai;
      $("hariTanggalSpt").dataset.manual = snap.hariTanggalManual;
      $("hariTanggalSpt").value = snap.hariTanggalSpt;
      $("lamaPerjalanan").dataset.manual = snap.lamaManual;
      $("lamaPerjalanan").value = snap.lamaPerjalanan;
      $("alatAngkut").value = snap.alatAngkut;
      $("keteranganLain").value = snap.keteranganLain;
      $("sppdModeSelect").value = snap.sppdMode;
      $("btnUndoSptAi").classList.add("hidden");
      renderSelectedPegawai();
      saveDraft();
    }
    state.aiSnapshots[target] = null;
    updateConsistencyWarnings(target);
    setAiFeedback(target, "");
    showToast("Isian form dikembalikan seperti sebelum AI");
  }

  function applyDraftToForm(target, draft) {
    state.aiSnapshots[target] = snapshotFormForAi(target);

    if (target === "pemberitahuan") {
      if (draft.sifat) $("pmbSifat").value = draft.sifat;
      if (draft.lampiran !== undefined) $("pmbLampiran").value = draft.lampiran || "-";
      if (draft.hal !== undefined) $("pmbHal").value = draft.hal;
      if (draft.kepada !== undefined) $("pmbKepada").value = draft.kepada;
      if (draft.di_tempat !== undefined) $("pmbDiTempat").value = draft.di_tempat;
      if (draft.salam_pembuka !== undefined) $("pmbSalam").value = draft.salam_pembuka;
      if (draft.isi_surat !== undefined) $("pmbIsiSurat").value = draft.isi_surat;
      $("pmbHariTanggal").value = draft.hari_tanggal_pemberitahuan || "";
      $("pmbWaktu").value = draft.waktu_pelaksanaan || "";
      $("pmbTempatTujuan").value = draft.tempat_tujuan || "";
      $("pmbRincianKeterangan").value = draft.rincian_keterangan || "";
      if (draft.penutup_pemberitahuan) $("pmbPenutup").value = draft.penutup_pemberitahuan;
      if (draft.tembusan !== undefined) $("pmbTembusan").value = draft.tembusan;
      $("btnUndoPmbAi").classList.remove("hidden");
      renderPmbPreview();
      savePmbDraft();
    } else {
      if (draft.mode && ["both", "spt", "sppd"].includes(draft.mode)) {
        setModePillActive(draft.mode);
        updateModeVisibility();
      }
      if (draft.dasar !== undefined) $("dasar").value = draft.dasar;
      if (draft.maksud !== undefined) $("maksud").value = draft.maksud;
      if (draft.tempat_tujuan !== undefined) $("tempatTujuan").value = draft.tempat_tujuan;
      if (draft.alat_angkut) $("alatAngkut").value = draft.alat_angkut;
      if (draft.keterangan_lain !== undefined) $("keteranganLain").value = draft.keterangan_lain;
      if (draft.sppd_mode) $("sppdModeSelect").value = draft.sppd_mode;
      if (draft.tanggal_mulai) {
        $("tanggalMulai").value = draft.tanggal_mulai;
        $("tanggalSelesai").value = draft.tanggal_selesai || draft.tanggal_mulai;
        $("hariTanggalSpt").dataset.manual = "";
        $("lamaPerjalanan").dataset.manual = "";
        updateAutoDateHelpers();
      }
      if (Array.isArray(draft.pegawai_ids) && draft.pegawai_ids.length > 0) {
        const matched = [];
        draft.pegawai_ids.forEach((pid) => {
          const pg = (state.pegawaiMaster || []).find((x) => Number(x.id) === Number(pid));
          if (pg) {
            matched.push({
              nama: pg.nama,
              nip: pg.nip || "-",
              pangkat_golongan: pg.pangkat_golongan || "-",
              jabatan: pg.jabatan || "Guru",
              instansi: pg.instansi || (state.pengaturan.nama_sekolah || "SLB Negeri Grobogan"),
            });
          }
        });
        if (matched.length > 0) {
          state.selectedPegawai = matched;
        }
      }
      $("btnUndoSptAi").classList.remove("hidden");
      renderSelectedPegawai();
      saveDraft();
    }

    updateConsistencyWarnings(target);
  }

  async function runAiDraft(target) {
    const isPmb = target === "pemberitahuan";
    const promptEl = $(isPmb ? "pmbAiPrompt" : "sptAiPrompt");
    const btn = $(isPmb ? "btnGeneratePmbAi" : "btnGenerateSptAi");
    const file = state.aiFiles[target];
    const promptText = (promptEl.value || "").trim();

    if (!promptText && !file) {
      showToast("Ketik instruksi atau unggah gambar/PDF surat terlebih dahulu");
      promptEl.focus();
      return;
    }

    const origHtml = btn.innerHTML;
    btn.disabled = true;
    btn.textContent = "Memproses AI...";
    setAiFeedback(target, "");

    try {
      const fd = new FormData();
      fd.append("target", target);
      fd.append("prompt", promptText);
      fd.append("current_date", $(isPmb ? "pmbTanggalSurat" : "tanggalSurat").value || "");
      fd.append("current_mode", state.mode);
      if (file) fd.append("attachment", file);

      const res = await apiFetch(`${API_BASE}/ai/draft`, { method: "POST", body: fd });
      const data = await res.json().catch(() => ({}));
      if (!res.ok) {
        throw new Error(data.detail || "Gagal memproses draf AI");
      }

      applyDraftToForm(target, data.draft || {});
      setAiFeedback(target, data.draft?.catatan_ai || "Draf berhasil diisi ke form.", false, data.warnings || []);
      showToast("Draf AI berhasil diisikan ke form!");
    } catch (err) {
      if (err.message !== "Unauthorized") {
        setAiFeedback(target, err.message, true);
        showToast("AI Error: " + err.message);
      }
    } finally {
      btn.disabled = false;
      btn.innerHTML = origHtml;
    }
  }

  async function runAiRefine({ field, textElId, undoBtnId, btnId, target }) {
    const el = $(textElId);
    const btn = $(btnId);
    const undoBtn = $(undoBtnId);
    const rawText = (el.value || "").trim();
    if (!rawText) {
      showToast("Isi kolom terlebih dahulu sebelum dirapikan dengan AI");
      el.focus();
      return;
    }

    const origHtml = btn.innerHTML;
    btn.disabled = true;
    btn.textContent = "Merapikan...";

    try {
      const context = target === "pemberitahuan"
        ? {
          hal: $("pmbHal").value.trim(),
          kepada: $("pmbKepada").value.trim(),
          tempat_tujuan: $("pmbTempatTujuan").value.trim(),
        }
        : {
          tempat_tujuan: $("tempatTujuan").value.trim(),
        };

      const res = await apiFetch(`${API_BASE}/ai/refine`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ field, text: rawText, style: "baku", context }),
      });
      const data = await res.json().catch(() => ({}));
      if (!res.ok) {
        throw new Error(data.detail || "Gagal merapikan teks");
      }

      state.refineSnapshots[textElId] = el.value;
      el.value = data.refined_text;
      undoBtn.classList.remove("hidden");
      if (target === "pemberitahuan") {
        renderPmbPreview();
        savePmbDraft();
      } else {
        renderPreview();
        saveDraft();
      }
      updateConsistencyWarnings(target);
      showToast(data.catatan_ai || "Bahasa dinas berhasil dirapikan");
    } catch (err) {
      if (err.message !== "Unauthorized") {
        showToast("AI Error: " + err.message);
      }
    } finally {
      btn.disabled = false;
      btn.innerHTML = origHtml;
    }
  }

  setupAiPanel({
    target: "spt_sppd",
    toggleBtnId: "btnToggleSptAi",
    bodyId: "sptAiBody",
    statusBtnId: "sptAiStatusBtn",
    promptId: "sptAiPrompt",
    chipSelector: ".spt-ai-chip",
    dropzoneId: "sptAiDropzone",
    fileInputId: "sptAiFile",
    pickBtnId: "btnPickSptAiFile",
    clearBtnId: "btnClearSptAiFile",
    previewId: "sptAiFilePreview",
    fileNameId: "sptAiFileName",
    generateBtnId: "btnGenerateSptAi",
    undoBtnId: "btnUndoSptAi",
  });

  setupAiPanel({
    target: "pemberitahuan",
    toggleBtnId: "btnTogglePmbAi",
    bodyId: "pmbAiBody",
    statusBtnId: "pmbAiStatusBtn",
    promptId: "pmbAiPrompt",
    chipSelector: ".pmb-ai-chip",
    dropzoneId: "pmbAiDropzone",
    fileInputId: "pmbAiFile",
    pickBtnId: "btnPickPmbAiFile",
    clearBtnId: "btnClearPmbAiFile",
    previewId: "pmbAiFilePreview",
    fileNameId: "pmbAiFileName",
    generateBtnId: "btnGeneratePmbAi",
    undoBtnId: "btnUndoPmbAi",
  });

  [
    { field: "dasar", textElId: "dasar", btnId: "btnRefineDasar", undoBtnId: "btnUndoRefineDasar", target: "spt_sppd" },
    { field: "maksud", textElId: "maksud", btnId: "btnRefineMaksud", undoBtnId: "btnUndoRefineMaksud", target: "spt_sppd" },
    { field: "isi_surat", textElId: "pmbIsiSurat", btnId: "btnRefinePmbIsi", undoBtnId: "btnUndoRefinePmbIsi", target: "pemberitahuan" },
    { field: "penutup_pemberitahuan", textElId: "pmbPenutup", btnId: "btnRefinePmbPenutup", undoBtnId: "btnUndoRefinePmbPenutup", target: "pemberitahuan" },
  ].forEach((cfg) => {
    $(cfg.btnId).addEventListener("click", () => runAiRefine(cfg));
    $(cfg.undoBtnId).addEventListener("click", () => {
      if (state.refineSnapshots[cfg.textElId] === undefined) return;
      $(cfg.textElId).value = state.refineSnapshots[cfg.textElId];
      $(cfg.undoBtnId).classList.add("hidden");
      if (cfg.target === "pemberitahuan") {
        renderPmbPreview();
        savePmbDraft();
      } else {
        renderPreview();
        saveDraft();
      }
      updateConsistencyWarnings(cfg.target);
      showToast("Teks dikembalikan seperti sebelumnya");
    });
  });

  $("cfgAiProvider").addEventListener("change", () => {
    const p = $("cfgAiProvider").value;
    const m = $("cfgAiModel").value.trim();
    if (!m || m === "gemini-2.5-flash" || m === "gpt-4o-mini") {
      $("cfgAiModel").value = p === "openai_compatible" ? "gpt-4o-mini" : "gemini-2.5-flash";
    }
    $("cfgAiModel").placeholder = p === "openai_compatible" ? "gpt-4o-mini / llama-3.3-70b-versatile" : "gemini-2.5-flash";
  });

  $("btnToggleAiKeyVisibility").addEventListener("click", () => {
    const inp = $("cfgAiApiKey");
    const isPass = inp.type === "password";
    inp.type = isPass ? "text" : "password";
    $("btnToggleAiKeyVisibility").textContent = isPass ? "Sembunyi" : "Lihat";
  });

  $("btnTestAi").addEventListener("click", async () => {
    const btn = $("btnTestAi");
    const box = $("aiTestResult");
    const origText = btn.textContent;
    btn.disabled = true;
    btn.textContent = "Menguji...";
    box.classList.add("hidden");

    try {
      const res = await apiFetch(`${API_BASE}/ai/test`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          ai_provider: $("cfgAiProvider").value,
          ai_model: $("cfgAiModel").value.trim(),
          ai_base_url: $("cfgAiBaseUrl").value.trim(),
          ai_api_key: $("cfgAiApiKey").value.trim(),
        }),
      });
      const data = await res.json().catch(() => ({}));
      if (!res.ok) {
        throw new Error(data.detail || "Gagal terhubung ke layanan AI");
      }
      box.className = "mt-2 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-900 px-3 py-2 text-xs font-semibold";
      box.textContent = `${data.message} (${data.provider} • ${data.model})`;
      box.classList.remove("hidden");
    } catch (err) {
      if (err.message !== "Unauthorized") {
        box.className = "mt-2 rounded-xl border border-rose-200 bg-rose-50 text-rose-800 px-3 py-2 text-xs font-semibold";
        box.textContent = err.message;
        box.classList.remove("hidden");
      }
    } finally {
      btn.disabled = false;
      btn.textContent = origText;
    }
  });

  // ---------------- Manajemen Nomor Surat Events ----------------
  $("btnOpenAddNomorModal").addEventListener("click", () => {
    $("nmUrut").dataset.manual = "";
    syncNomorFormAutoFields(true);
    $("addNomorModal").classList.remove("hidden");
  });
  $("btnCloseAddNomorModal").addEventListener("click", () => $("addNomorModal").classList.add("hidden"));
  $("btnCancelAddNomorModal").addEventListener("click", () => $("addNomorModal").classList.add("hidden"));

  $("nmJenis").addEventListener("change", () => {
    $("nmUrut").dataset.manual = "";
    syncNomorFormAutoFields(true);
  });
  $("nmTanggal").addEventListener("change", () => syncNomorFormAutoFields(false));
  $("nmUrut").addEventListener("input", () => {
    $("nmUrut").dataset.manual = "1";
    syncNomorFormAutoFields(false);
  });
  $("btnNmAuto").addEventListener("click", () => {
    $("nmUrut").dataset.manual = "";
    syncNomorFormAutoFields(true);
  });

  $("nomorForm").addEventListener("submit", async (e) => {
    e.preventDefault();
    const res = await apiFetch(`${API_BASE}/nomor`, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        jenis: $("nmJenis").value,
        nomor_urut: Number($("nmUrut").value) || null,
        nomor_lengkap: $("nmLengkap").value.trim(),
        tanggal_surat: $("nmTanggal").value,
        keterangan: $("nmKeterangan").value.trim(),
        is_used: $("nmIsUsed").checked,
      }),
    });
    const data = await res.json();
    if (!res.ok) {
      showToast("Gagal: " + (data.detail || "Periksa kembali data nomor surat"));
      return;
    }
    $("nmKeterangan").value = "";
    $("nmUrut").dataset.manual = "";
    $("addNomorModal").classList.add("hidden");
    syncNomorStateFromServer(data, true);
    showToast("Nomor surat berhasil dicatat ke buku agenda");
  });

  $("filterNomorJenis").addEventListener("change", renderNomorTable);
  $("filterNomorStatus").addEventListener("change", renderNomorTable);
  $("searchNomor").addEventListener("input", renderNomorTable);

  // Cancel confirmation modal ("Apakah kamu yakin membatalkan penggunaan nomor surat ini? Ya / Tidak")
  $("btnCancelModalNo").addEventListener("click", () => {
    state.pendingCancelNomorId = null;
    $("cancelNomorModal").classList.add("hidden");
  });

  $("btnCancelModalYes").addEventListener("click", async () => {
    const id = state.pendingCancelNomorId;
    if (!id) return;
    $("cancelNomorModal").classList.add("hidden");
    state.pendingCancelNomorId = null;

    const res = await apiFetch(`${API_BASE}/nomor/${id}/toggle`, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ is_used: false }),
    });
    const data = await res.json();
    syncNomorStateFromServer(data, true);
    showToast("Penggunaan nomor surat dibatalkan dan siap digunakan ulang");
  });

  // Edit / Re-activate modal
  $("btnEditModalClose").addEventListener("click", () => {
    $("editNomorModal").classList.add("hidden");
  });

  $("editNomorModalForm").addEventListener("submit", async (e) => {
    e.preventDefault();
    const id = $("editModalNomorId").value;
    const action = $("editModalNomorAction").value;
    const ket = $("editModalKeterangan").value.trim();

    const url = action === "activate" ? `${API_BASE}/nomor/${id}/toggle` : `${API_BASE}/nomor/${id}`;
    const method = action === "activate" ? "POST" : "PUT";
    const body = action === "activate"
      ? JSON.stringify({ is_used: true, keterangan: ket })
      : JSON.stringify({ keterangan: ket });

    const res = await apiFetch(url, {
      method,
      headers: { "Content-Type": "application/json" },
      body,
    });
    const data = await res.json();
    $("editNomorModal").classList.add("hidden");
    syncNomorStateFromServer(data, true);
    showToast(action === "activate" ? "Nomor ditandai sudah digunakan" : "Keterangan nomor diperbarui");
  });

  init();
})();
</script>
@endsection
