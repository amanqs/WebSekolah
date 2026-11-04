<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>E-Kwitansi Pembayaran Resmi - SLB Negeri Grobogan & Jaladhara Digital Studio</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Outfit:wght@600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
    }
    .font-mono {
      font-family: 'JetBrains Mono', monospace;
    }
    .font-display {
      font-family: 'Outfit', sans-serif;
    }
    @media print {
      body {
        background: white !important;
        padding: 0 !important;
      }
      .no-print {
        display: none !important;
      }
      .print-shadow-none {
        box-shadow: none !important;
        border: 1px solid #cbd5e1 !important;
      }
      @page {
        margin: 1cm;
        size: A4 portrait;
      }
    }
  </style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased p-4 sm:p-8 min-h-screen flex flex-col items-center justify-center">

  <!-- Top Action Bar (Screen Only) -->
  <div class="max-w-3xl w-full mb-4 flex flex-wrap items-center justify-between gap-3 no-print">
    <div class="flex items-center gap-2">
      <a href="{{ route('home') }}" class="px-3.5 py-1.5 rounded-xl bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold border border-slate-200 shadow-xs flex items-center gap-1.5 transition">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        <span>Ke Beranda Website</span>
      </a>
      <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
        <span class="w-2 h-2 rounded-full bg-emerald-500 mr-1.5 animate-pulse"></span>
        Status: LUNAS (Verified)
      </span>
    </div>

    <div class="flex items-center gap-2">
      <button onclick="window.print()" class="px-4 py-2 bg-blue-900 hover:bg-blue-800 text-white rounded-xl text-xs font-bold shadow-md transition flex items-center gap-1.5">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
        </svg>
        <span>Cetak / Unduh PDF</span>
      </button>
      <button onclick="navigator.clipboard.writeText('JLD-2026-SLBNG-9981X'); alert('Kode token verifikasi telah disalin!');" class="px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded-xl text-xs font-semibold shadow-xs transition">
        Salin Token
      </button>
    </div>
  </div>

  <!-- E-Kwitansi Document Card -->
  <div class="max-w-3xl w-full bg-white rounded-3xl border border-slate-200/90 shadow-xl overflow-hidden relative print-shadow-none">

    <!-- Header Gradient Line -->
    <div class="h-3 bg-gradient-to-r from-blue-900 via-sky-600 to-amber-400"></div>

    <!-- Security Watermark Background -->
    <div class="absolute inset-0 bg-[radial-gradient(#0f172a08_1px,transparent_1px)] [background-size:16px_16px] pointer-events-none"></div>

    <!-- Center Translucent Stamp Watermark -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 pointer-events-none select-none opacity-[0.05] rotate-[-25deg] z-0">
      <span class="text-8xl sm:text-9xl font-black text-emerald-800 tracking-widest border-8 border-emerald-800 px-8 py-4 rounded-3xl uppercase">
        LUNAS
      </span>
    </div>

    <div class="p-6 sm:p-10 relative z-10 space-y-7">

      <!-- Header Section -->
      <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pb-6 border-b border-slate-200">
        <div>
          <div class="flex items-center gap-2">
            <span class="w-8 h-8 rounded-lg bg-blue-900 text-amber-300 flex items-center justify-center font-black text-sm shadow">
              JD
            </span>
            <span class="text-xs uppercase tracking-widest font-black text-blue-900">JALADHARA DIGITAL STUDIO</span>
          </div>
          <h1 class="font-display font-extrabold text-2xl text-slate-900 mt-1">E-KWITANSI PEMBAYARAN</h1>
          <p class="text-xs text-slate-500 font-mono mt-0.5">Bukti Transaksi Digital Layanan IT & Pembuatan Website</p>
        </div>

        <div class="sm:text-right bg-slate-50 sm:bg-transparent p-3 sm:p-0 rounded-xl w-full sm:w-auto border sm:border-0 border-slate-200">
          <div class="text-[11px] text-slate-500 font-bold uppercase tracking-wider">Nomor Bukti Kas</div>
          <div class="text-sm font-mono font-black text-blue-950">014/E-KWT/JLD/XI/2026</div>
          <div class="text-xs text-slate-600 mt-0.5">Tanggal: <strong>04 November 2026</strong></div>
        </div>
      </div>

      <!-- Core Receipt Info Box -->
      <div class="grid grid-cols-1 md:grid-cols-12 gap-6 bg-slate-50/80 p-5 rounded-2xl border border-slate-200">
        
        <div class="md:col-span-8 space-y-3">
          <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Telah Diterima Dari:</span>
            <div class="text-base font-extrabold text-slate-900">Kepala Sekolah & Bendahara BOS SLB Negeri Grobogan</div>
            <div class="text-xs text-slate-600 mt-0.5">NPSN: 20338986 • Jl. Gajah Mada No. 12, Grobogan, Jawa Tengah</div>
          </div>

          <div class="pt-2">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Untuk Pembayaran:</span>
            <div class="text-xs text-slate-700 leading-relaxed font-medium">
              Pelunasan 100% Pengadaan & Pembuatan Website Resmi Lembaga <strong>SLB Negeri Grobogan</strong> (<a href="https://slbngrobogan.sch.id" class="text-blue-700 font-semibold underline">slbngrobogan.sch.id</a>), Cloud Server NVMe (1 Tahun), Domain Resmi PANDI .sch.id (1 Tahun), Modul PPDB Ramah Disabilitas, Cek Kelulusan NISN, Transparansi Dana BOS, Buku Panduan Pengelolaan & Garansi Sistem.
            </div>
          </div>
        </div>

        <!-- Paid Amount Box -->
        <div class="md:col-span-4 flex flex-col justify-between bg-white p-4 rounded-xl border border-slate-200 shadow-sm text-center">
          <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Jumlah Uang</span>
            <div class="text-2xl sm:text-3xl font-black text-blue-900 mt-1">
              Rp 1.000.000
            </div>
            <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800 uppercase tracking-wider">
              LUNAS (100%)
            </span>
          </div>

          <div class="mt-3 pt-3 border-t border-slate-100">
            <span class="text-[10px] text-slate-400 uppercase font-semibold block">Terbilang</span>
            <span class="text-xs font-bold text-slate-800 italic">"Satu Juta Rupiah"</span>
          </div>
        </div>

      </div>

      <!-- Itemized Table Breakdown -->
      <div class="space-y-2">
        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-600">Rincian Komponen Pembayaran (Itemized Invoice)</h3>
        <div class="overflow-x-auto rounded-xl border border-slate-200">
          <table class="w-full text-xs text-left">
            <thead class="bg-slate-100 text-slate-700 font-bold border-b border-slate-200">
              <tr>
                <th class="py-2.5 px-3">No</th>
                <th class="py-2.5 px-3">Uraian Pekerjaan / Spesifikasi</th>
                <th class="py-2.5 px-3 text-center">Volume</th>
                <th class="py-2.5 px-3 text-right">Subtotal</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-600">
              <tr>
                <td class="py-2 px-3 font-mono">1</td>
                <td class="py-2 px-3 font-semibold text-slate-800">Registrasi Domain Resmi PANDI .sch.id & Cloud Server Hosting NVMe</td>
                <td class="py-2 px-3 text-center">1 Tahun</td>
                <td class="py-2 px-3 text-right font-mono">Rp 350.000</td>
              </tr>
              <tr>
                <td class="py-2 px-3 font-mono">2</td>
                <td class="py-2 px-3 font-semibold text-slate-800">Desain & Pengembangan Website Inklusif Ramah Disabilitas (Desktop & Mobile)</td>
                <td class="py-2 px-3 text-center">1 Paket</td>
                <td class="py-2 px-3 text-right font-mono">Rp 350.000</td>
              </tr>
              <tr>
                <td class="py-2 px-3 font-mono">3</td>
                <td class="py-2 px-3 font-semibold text-slate-800">Modul PPDB Disabilitas, Cek Kelulusan Siswa (NISN) & Transparansi BOS</td>
                <td class="py-2 px-3 text-center">1 Paket</td>
                <td class="py-2 px-3 text-right font-mono">Rp 200.000</td>
              </tr>
              <tr>
                <td class="py-2 px-3 font-mono">4</td>
                <td class="py-2 px-3 font-semibold text-slate-800">Buku Manual Operator CMS, Pendampingan Teknis & Garansi Pemeliharaan</td>
                <td class="py-2 px-3 text-center">1 Paket</td>
                <td class="py-2 px-3 text-right font-mono">Rp 100.000</td>
              </tr>
            </tbody>
            <tfoot class="bg-slate-50 font-bold text-slate-900 border-t border-slate-200">
              <tr>
                <td colspan="3" class="py-2.5 px-3 text-right uppercase">Total Pembayaran Lunas (All-In):</td>
                <td class="py-2.5 px-3 text-right text-blue-900 font-mono text-sm">Rp 1.000.000,-</td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>

      <!-- Authentication / Signature Section -->
      <div class="pt-4 border-t border-slate-200 grid grid-cols-1 sm:grid-cols-3 gap-6 text-center items-end">

        <!-- Column 1: Approval Principal -->
        <div class="space-y-1">
          <span class="text-[11px] text-slate-500 font-medium block">Menyetujui Pembayaran,</span>
          <span class="text-xs font-bold text-slate-800 block">Kepala SLB Negeri Grobogan</span>
          <div class="h-16 flex items-center justify-center">
            <span class="text-[10px] text-slate-400 italic">(Tanda Tangan & Cap Sekolah)</span>
          </div>
          <div class="border-t border-slate-300 pt-1 text-xs font-bold text-slate-800">
            ...............................................
          </div>
          <div class="text-[10px] text-slate-500 font-mono">NIP. ........................................</div>
        </div>

        <!-- Column 2: Digital QR Verification -->
        <div class="flex flex-col items-center justify-center p-3 rounded-2xl bg-slate-50 border border-slate-200">
          <svg class="w-20 h-20 text-slate-800" viewBox="0 0 100 100" fill="currentColor">
            <path d="M10,10 h30 v30 h-30 z M15,15 v20 h20 v-20 z M20,20 h10 v10 h-10 z" />
            <path d="M60,10 h30 v30 h-30 z M65,15 v20 h20 v-20 z M70,20 h10 v10 h-10 z" />
            <path d="M10,60 h30 v30 h-30 z M15,65 v20 h20 v-20 z M20,70 h10 v10 h-10 z" />
            <rect x="45" y="10" width="5" height="15" />
            <rect x="45" y="30" width="10" height="5" />
            <rect x="50" y="45" width="15" height="10" />
            <rect x="10" y="45" width="20" height="5" />
            <rect x="70" y="45" width="20" height="5" />
            <rect x="45" y="65" width="10" height="25" />
            <rect x="65" y="65" width="25" height="5" />
            <rect x="65" y="75" width="10" height="15" />
            <rect x="80" y="80" width="10" height="10" />
          </svg>
          <span class="text-[9px] font-mono font-bold text-slate-700 mt-1">VERIFIKASI DIGITAL ASLI</span>
          <span class="text-[8px] text-slate-500 font-mono">Token: JLD-SLBNG-9981</span>
        </div>

        <!-- Column 3: Payee Jaladhara Digital Studio with Stamp -->
        <div class="space-y-1 relative">
          <span class="text-[11px] text-slate-500 font-medium block">Penerima Kas Resmi,</span>
          <span class="text-xs font-bold text-blue-900 block">Jaladhara Digital Studio</span>
          
          <div class="h-16 flex items-center justify-center relative">
            <div class="border-2 border-emerald-600 rounded-full px-3 py-1 text-emerald-700 font-black text-[10px] uppercase tracking-widest rotate-[-12deg] shadow-xs bg-emerald-50/70">
              ★ LUNAS TUNTAS ★<br><span class="text-[8px] font-mono font-normal">04 NOV 2026</span>
            </div>
          </div>

          <div class="border-t border-slate-300 pt-1 text-xs font-bold text-slate-900">
            Jaladhara Digital Studio
          </div>
          <div class="text-[10px] text-slate-500">Divisi Keuangan & Billing</div>
        </div>

      </div>

      <!-- Legal Footnote -->
      <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-2 text-[10px] text-slate-400">
        <span>Kwitansi elektronik ini sah dan terdaftar resmi pada sistem keuangan Jaladhara Digital Studio.</span>
        <span>Masa Aktif Layanan: 04 Nov 2026 s/d 04 Nov 2027</span>
      </div>

    </div>
  </div>

</body>
</html>
