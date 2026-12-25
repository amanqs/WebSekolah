<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Terjadi Kendala Teknis</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased min-h-screen flex items-center justify-center p-4">
    <div class="max-w-xl w-full mx-auto text-center bg-white rounded-3xl p-8 sm:p-10 border border-slate-200/80 shadow-sm">
        <div class="w-20 h-20 rounded-3xl bg-rose-50 text-rose-600 flex items-center justify-center mx-auto mb-6 border border-rose-200 shadow-sm">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </div>

        <span class="inline-block px-4 py-1.5 rounded-full bg-rose-100 text-rose-800 text-xs font-extrabold uppercase tracking-wider mb-4 border border-rose-200">
            Server Error 500
        </span>

        <h1 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight mb-4">
            Terjadi Kendala Teknis
        </h1>

        <p class="text-slate-600 text-sm sm:text-base leading-relaxed mb-8">
            Sistem kami sedang mengalami pemeliharaan atau kendala sementara. Mohon coba muat ulang halaman ini beberapa saat lagi.
        </p>

        <div class="flex flex-wrap items-center justify-center gap-3">
            <button onclick="window.location.reload();" class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-blue-900 text-white font-bold text-sm hover:bg-blue-800 shadow-md transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                <span>Muat Ulang Halaman</span>
            </button>
            <a href="/" class="px-6 py-3 rounded-2xl border border-slate-300 text-slate-700 font-bold text-sm hover:bg-sky-50 transition">
                Ke Halaman Utama
            </a>
        </div>
    </div>
</body>
</html>
