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
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Nota Pembayaran - ARSIP DARUSSALAM</title>
    @php
        $favLogo = \App\Models\Setting::where('key', 'app_logo')->value('value');
        $favUrl = $favLogo ? asset('storage/' . $favLogo) : asset('favicon.ico');
    @endphp
    <link rel="icon" href="{{ $favUrl }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .table-head-text { color: #ffffff !important; }
    </style>
</head>
<body class="bg-gradient-to-br from-[#F4F9F6] via-[#F8FAF9] to-[#FEFDF8] text-slate-800">
    <div class="flex min-h-screen">
        @include('components.sidebar')

        <main class="flex-1 p-6 lg:p-10">
            <div class="max-w-5xl mx-auto space-y-6">

                <!-- Header Card Berwarna -->
                <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0B4D2B] via-[#0F6338] to-[#137A45] p-6 shadow-lg text-white">
                    <div class="relative z-10 flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <h1 class="text-2xl font-extrabold tracking-tight" style="color: #ffffff;">Cetak Nota Pembayaran</h1>
                            <p class="text-sm text-emerald-100 mt-1">Pilih kelas terlebih dahulu, lalu cetak nota untuk masing-masing siswa.</p>
                        </div>
                        <div class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-xl bg-white/15 backdrop-blur-sm border border-white/25 text-white text-sm font-bold shadow-sm">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#F0D382] animate-pulse"></span>
                            {{ $transaksi->count() }} Data Siswa
                        </div>
                    </div>
                    <!-- Aksen Dekorasi -->
                    <div class="absolute -right-8 -top-10 w-40 h-40 rounded-full bg-white/10"></div>
                    <div class="absolute right-20 -bottom-12 w-28 h-28 rounded-full bg-[#F0D382]/15"></div>
                </div>

                <!-- Bar Filter Kelas -->
                <div class="bg-white rounded-2xl shadow-sm border border-emerald-100 p-4 px-6">
                    <form method="GET" action="{{ route('pembayaran.cetak_nota') }}" class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex flex-wrap items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-center text-[#0B4D2B]">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                                </svg>
                            </div>
                            <label for="kelas" class="text-sm font-bold text-slate-700">Filter Kelas:</label>
                            <select name="kelas" id="kelas" onchange="this.form.submit()"
                                    class="rounded-xl border border-emerald-200 bg-emerald-50/50 px-4 py-2 text-sm font-semibold text-[#0B4D2B] focus:bg-white focus:border-[#0B4D2B] focus:ring-2 focus:ring-emerald-200 focus:outline-none min-w-[220px] transition cursor-pointer">
                                <option value="semua" {{ $kelas === 'semua' ? 'selected' : '' }}>Semua Kelas</option>
                                @foreach($daftarKelas as $k)
                                    <option value="{{ $k }}" {{ $kelas == $k ? 'selected' : '' }}>Kelas {{ $k }}</option>
                                @endforeach
                            </select>
                        </div>

                        @if($kelas !== 'semua' && !empty($kelas))
                            <a href="{{ route('pembayaran.cetak_nota') }}"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-amber-50 border border-amber-200 text-amber-700 hover:bg-amber-100 text-xs font-bold transition">
                                Reset Filter
                            </a>
                        @endif
                    </form>
                </div>

                <!-- Tabel Daftar Siswa (Nama Berwarna, Kelas, Cetak Nota) -->
                <div class="bg-white rounded-2xl shadow-md border border-emerald-100 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gradient-to-r from-[#0B4D2B] to-[#11693B] border-b-2 border-[#F0D382]">
                                    <th class="py-4 px-6 text-xs font-extrabold uppercase tracking-wider w-16 text-center table-head-text">No</th>
                                    <th class="py-4 px-6 text-xs font-extrabold uppercase tracking-wider table-head-text">Nama Siswa</th>
                                    <th class="py-4 px-6 text-xs font-extrabold uppercase tracking-wider text-center w-40 table-head-text">Kelas</th>
                                    <th class="py-4 px-6 text-xs font-extrabold uppercase tracking-wider text-center w-52 table-head-text">Cetak Nota</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm">
                                @forelse($transaksi as $i => $t)
                                    @php
                                        $namaSiswa = $t->siswa->nama_siswa ?? '-';
                                        $inisial = strtoupper(mb_substr(trim($namaSiswa), 0, 1));
                                        $warnaBadge = [
                                            'bg-emerald-50 border-emerald-200 text-emerald-900',
                                            'bg-amber-50 border-amber-200 text-amber-900',
                                            'bg-sky-50 border-sky-200 text-sky-900',
                                            'bg-teal-50 border-teal-200 text-teal-900',
                                        ][$i % 4];
                                        $warnaAvatar = [
                                            'from-emerald-600 to-teal-700',
                                            'from-amber-500 to-orange-600',
                                            'from-sky-600 to-blue-700',
                                            'from-teal-600 to-emerald-700',
                                        ][$i % 4];
                                    @endphp
                                    <tr class="hover:bg-emerald-50/40 transition duration-150">
                                        <td class="py-4 px-6 text-center">
                                            <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-slate-100 text-slate-600 font-bold text-xs">
                                                {{ $i + 1 }}
                                            </span>
                                        </td>
                                        <td class="py-4 px-6">
                                            <div class="inline-flex items-center gap-3 px-3.5 py-2 rounded-xl border shadow-xs {{ $warnaBadge }}">
                                                <span class="w-8 h-8 rounded-lg bg-gradient-to-br {{ $warnaAvatar }} text-white font-extrabold text-xs flex items-center justify-center shadow-sm shrink-0">
                                                    {{ $inisial }}
                                                </span>
                                                <span class="font-bold tracking-wide">{{ $namaSiswa }}</span>
                                            </div>
                                        </td>
                                        <td class="py-4 px-6 text-center">
                                            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold bg-[#FEF7E0] text-[#8A6508] border border-[#F0D382]">
                                                <span class="w-1.5 h-1.5 rounded-full bg-[#C8960C]"></span>
                                                {{ $t->siswa->kelas ? 'Kelas ' . $t->siswa->kelas : '-' }}
                                            </span>
                                        </td>
                                        <td class="py-4 px-6 text-center">
                                            <a href="{{ route('pembayaran.nota', $t->id) }}" target="_blank"
                                               class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-600 to-[#0B4D2B] hover:from-emerald-500 hover:to-emerald-700 active:scale-[0.98] text-white text-xs font-bold shadow-md hover:shadow-lg transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                                </svg>
                                                Cetak Nota
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-12 px-6 text-center">
                                            <div class="inline-flex flex-col items-center gap-2 text-slate-400">
                                                <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                                <span class="text-sm font-semibold">Tidak ada data siswa untuk kelas ini.</span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </main>
    </div>
</body>
</html>