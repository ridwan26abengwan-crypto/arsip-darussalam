<style id="arsip-smooth-motion">
    :root {
        --ease-smooth: cubic-bezier(0.22, 1, 0.36, 1);
    }

    @keyframes arsipFadeUp {
        from {
            opacity: 0;
            transform: translateY(8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    main {
        animation: arsipFadeUp 0.38s var(--ease-smooth) both;
    }

    aside a,
    aside button,
    nav a,
    nav button {
        transition:
            background-color 240ms var(--ease-smooth),
            color 240ms var(--ease-smooth),
            transform 240ms var(--ease-smooth),
            box-shadow 240ms var(--ease-smooth),
            border-color 240ms var(--ease-smooth) !important;
        will-change: transform, background-color;
    }

    aside a:hover,
    nav a:hover {
        transform: translateX(3px);
    }

    aside a:active,
    nav a:active {
        transform: translateX(1px) scale(0.99);
    }

    aside a svg,
    nav a svg,
    a svg,
    button svg {
        transition: transform 240ms var(--ease-smooth) !important;
    }

    aside a:hover svg,
    nav a:hover svg {
        transform: scale(1.08);
    }

    a,
    button,
    select {
        transition:
            background-color 220ms var(--ease-smooth),
            color 220ms var(--ease-smooth),
            border-color 220ms var(--ease-smooth),
            box-shadow 220ms var(--ease-smooth),
            transform 220ms var(--ease-smooth);
    }

    a:active,
    button:active {
        transform: scale(0.985);
    }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
        }
    }
</style>
@php
    $appName = \Illuminate\Support\Facades\Schema::hasTable('settings')
        ? \App\Models\Setting::getValue('app_name', 'ARSIP DARUSSALAM')
        : 'ARSIP DARUSSALAM';
    $logoPath = \Illuminate\Support\Facades\Schema::hasTable('settings')
        ? \App\Models\Setting::getValue('app_logo')
        : null;
@endphp
<style>
    @keyframes pageFadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Tema Selaras Halaman Login: Krem Hangat + Hijau Zamrud + Emas */
    body {
        background:
            radial-gradient(circle at top right, rgba(232, 200, 114, 0.16), transparent 40%),
            radial-gradient(circle at bottom left, rgba(22, 110, 65, 0.10), transparent 45%),
            linear-gradient(135deg, #FBF8F1 0%, #F4F7F4 55%, #F9F5EA 100%) !important;
        background-attachment: fixed !important;
    }

    main {
        animation: pageFadeIn 0.45s cubic-bezier(0.22, 1, 0.36, 1) both;
        padding-top: 4.5rem !important;
    }

    /* Kartu & Tabel Bergaya Frosted Cream Glass */
    main .bg-white {
        background-color: rgba(255, 255, 255, 0.88) !important;
        backdrop-filter: blur(10px);
        border-color: rgba(212, 175, 55, 0.25) !important;
        box-shadow: 0 8px 28px rgba(11, 77, 43, 0.06);
    }

    /* Header Tabel Bernuansa Hijau Lembut & Emas */
    main table thead {
        background: linear-gradient(90deg, rgba(11, 77, 43, 0.08), rgba(212, 175, 55, 0.10)) !important;
        border-bottom: 1px solid rgba(212, 175, 55, 0.30) !important;
    }

    main table thead th {
        color: #0B4D2B !important;
    }
</style>

<!-- Tombol Logout & Profil di Pojok Kanan Atas (Berlaku di Semua Halaman) -->
<div class="fixed top-4 right-6 z-40 flex items-center gap-3">
    <div class="hidden sm:flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/90 backdrop-blur-md border border-[#D4AF37]/40 shadow-sm text-xs font-semibold text-[#0B4D2B]">
        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
        <span>{{ auth()->user()->name ?? 'Admin' }}</span>
    </div>
    <form method="POST" action="{{ url('/logout') }}">
        @csrf
        <button type="submit" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-gradient-to-r from-[#0B4D2B] to-[#166E41] hover:from-red-600 hover:to-red-700 text-white text-xs font-bold shadow-md hover:shadow-lg hover:-translate-y-0.5 active:translate-y-0 border border-[#D4AF37]/40 transition-all duration-200 cursor-pointer">
            
            <span>Keluar</span>
        </button>
    </form>
</div>

@include('components.loading')

<aside class="w-64 bg-gradient-to-b from-[#0B4D2B] via-[#0F5A34] to-[#07361E] text-white flex flex-col justify-between min-h-screen p-5 shrink-0 shadow-2xl border-r-[3px] border-[#D4AF37]/60 z-20 sticky top-0 h-screen overflow-y-auto shrink-0">
    <div>
        <div class="pb-5 mb-6 border-b border-[#E8C872]/30 flex items-center gap-3">
            @if($logoPath)
                <img src="{{ asset('storage/' . $logoPath) }}" alt="Logo" class="w-11 h-11 object-contain rounded-full bg-white p-1 shadow-md border-2 border-[#E8C872] shrink-0 transition-transform duration-300 hover:scale-105">
            @endif
            <div class="min-w-0">
                <h1 class="text-sm font-extrabold text-[#F4D06F] leading-tight truncate tracking-wide">{{ $appName }}</h1>
                <p class="text-[11px] text-emerald-100/80 font-medium">MIS Darussalam</p>
            </div>
        </div>

        <nav class="space-y-1.5 text-sm">
            @php
                $navBase = 'flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200';
                $navActive = 'bg-gradient-to-r from-[#D4AF37] to-[#F0D382] text-[#08381F] font-bold shadow-md shadow-amber-950/25 translate-x-1';
                $navIdle = 'text-emerald-50/90 hover:bg-white/10 hover:text-[#F4D06F] hover:translate-x-1';
            @endphp

            <a href="{{ route('dashboard') }}" class="{{ $navBase }} {{ request()->routeIs('dashboard') ? $navActive : $navIdle }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('siswa.index') }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('siswa.*') ? 'bg-[#E5C158] text-[#0B4D2B] font-bold shadow-sm' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                </svg>
                <span>Data Siswa</span>
            </a>

            <a href="{{ route('arsip.index', ['jenis' => 'dokumentasi']) }}" class="{{ $navBase }} {{ request()->routeIs('arsip.*') && request('jenis') === 'dokumentasi' ? $navActive : $navIdle }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span>Arsip Dokumentasi</span>
            </a>

            <a href="{{ route('arsip.index', ['jenis' => 'file']) }}" class="{{ $navBase }} {{ request()->routeIs('arsip.*') && request('jenis') === 'file' ? $navActive : $navIdle }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Arsip File</span>
            </a>

            <a href="{{ route('arsip.index', ['jenis' => 'sarana', 'kelas' => 'I']) }}" class="{{ $navBase }} {{ request()->routeIs('arsip.*') && request('jenis') === 'sarana' ? $navActive : $navIdle }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                <span>Sarana Pembelajaran</span>
            </a>

            <div class="pt-3 pb-1 px-4 text-[10px] font-bold uppercase tracking-widest text-[#F0D382]/70">Keuangan</div>

            <a href="{{ route('pembayaran.index', ['kategori' => 'lks']) }}" class="{{ $navBase }} {{ request()->routeIs('pembayaran.*') && request('kategori', 'lks') === 'lks' ? $navActive : $navIdle }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                <span>Pembayaran LKS</span>
            </a>

            <a href="{{ route('pembayaran.index', ['kategori' => 'seragam']) }}" class="{{ $navBase }} {{ request()->routeIs('pembayaran.*') && request('kategori') === 'seragam' ? $navActive : $navIdle }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                <span>Pembayaran Seragam</span>
            </a>
            <a href="{{ route('pembayaran.rekap') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('pembayaran.rekap') ? 'bg-emerald-800 text-amber-300' : 'text-emerald-100 hover:bg-emerald-800/60' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Rekap Pembayaran</span>
            </a>
            <a href="{{ route('pembayaran.cetak_nota') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('pembayaran.cetak_nota', 'pembayaran.nota') ? 'bg-emerald-800 text-amber-300' : 'text-emerald-100 hover:bg-emerald-800/60' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Cetak Nota</span>
            </a>

            <div class="pt-3 pb-1 px-4 text-[10px] font-bold uppercase tracking-widest text-[#F0D382]/70">Sistem</div>

            <a href="{{ route('setting.index') }}" class="{{ $navBase }} {{ request()->routeIs('setting.*') ? $navActive : $navIdle }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span>Pengaturan & Logo</span>
            </a>
            <a href="{{ route('pegawai.index') }}" class="{{ $navBase }} {{ request()->routeIs('pegawai.*') ? $navActive : $navIdle }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                <span>Data Guru, Kepsek & Bendahara</span>
            </a>
</nav>
    </div>

    <div class="pt-4 border-t border-[#E8C872]/25 text-center">
        <p class="text-[11px] text-[#F0D382]/70">&copy; 2026 MIS Darussalam</p>
    </div>
</aside>
