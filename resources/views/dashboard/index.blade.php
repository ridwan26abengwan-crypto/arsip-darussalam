@php
    $appName = \Illuminate\Support\Facades\Schema::hasTable('settings') ? \App\Models\Setting::getValue('app_name', 'ARSIP DARUSSALAM') : 'ARSIP DARUSSALAM';
    $jmlDok = \Illuminate\Support\Facades\Schema::hasTable('arsips') ? \App\Models\Arsip::where('jenis', 'dokumentasi')->count() : 0;
    $jmlFile = \Illuminate\Support\Facades\Schema::hasTable('arsips') ? \App\Models\Arsip::where('jenis', 'file')->count() : 0;
    $jmlSarana = \Illuminate\Support\Facades\Schema::hasTable('arsips') ? \App\Models\Arsip::where('jenis', 'sarana')->count() : 0;
    $jmlTransaksi = \Illuminate\Support\Facades\Schema::hasTable('transaksis') ? \App\Models\Transaksi::count() : 0;
@endphp
<!DOCTYPE html>
<html lang="id" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - {{ $appName }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
    @include('components.favicon')
</head>
<body class="bg-[#F4F7F5] min-h-screen flex">
    @include('components.sidebar')

    <main class="flex-1 p-8 overflow-y-auto">
        <!-- Hero Banner -->
        <div class="relative overflow-hidden rounded-3xl bg-[#0B4D2B] bg-cover bg-right text-white p-8 shadow-xl shadow-emerald-950/15 mb-8" style="background-image: linear-gradient(90deg, rgba(11,77,43,1) 0%, rgba(11,77,43,1) 60%, rgba(11,77,43,0.15) 100%), url('{{ asset('images/dashboard-banner.jpg') }}');">
            <div class="absolute -right-12 -top-12 w-56 h-56 rounded-full bg-[#E8C872]/20 blur-2xl pointer-events-none"></div>
            <div class="relative z-10 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full bg-white/15 border border-white/20 text-[#F4D06F] text-xs font-bold mb-3">
                        MIS Darussalam • {{ date('d M Y') }}
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Selamat Datang, {{ auth()->user()->name ?? 'Admin' }}</h2>
                    <p class="text-emerald-100/90 text-sm mt-1">Dashboard Utama — {{ $appName }}</p>
                </div>
                <a href="{{ route('arsip.index', ['jenis' => 'dokumentasi']) }}" class="px-5 py-2.5 rounded-xl bg-[#D4AF37] hover:bg-[#E8C872] text-[#08381F] font-bold text-sm shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                    + Kelola Arsip
                </a>
            </div>
        </div>

        <!-- Kartu Statistik Modern -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
            <a href="{{ route('arsip.index', ['jenis' => 'dokumentasi']) }}" class="group bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border-t-4 border-t-[#0B4D2B]">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Arsip Dokumentasi</p>
                <p class="text-3xl font-extrabold text-slate-800 mt-2 group-hover:text-[#0B4D2B] transition-colors">{{ $jmlDok }}</p>
                <p class="text-xs text-slate-400 mt-1">Album foto & video</p>
            </a>

            <a href="{{ route('arsip.index', ['jenis' => 'file']) }}" class="group bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border-t-4 border-t-[#D4AF37]">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Arsip File</p>
                <p class="text-3xl font-extrabold text-slate-800 mt-2 group-hover:text-[#B59226] transition-colors">{{ $jmlFile }}</p>
                <p class="text-xs text-slate-400 mt-1">Berkas surat & PDF</p>
            </a>

            <a href="{{ route('arsip.index', ['jenis' => 'sarana', 'kelas' => 'I']) }}" class="group bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border-t-4 border-t-emerald-500">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Sarana Pembelajaran</p>
                <p class="text-3xl font-extrabold text-slate-800 mt-2 group-hover:text-emerald-600 transition-colors">{{ $jmlSarana }}</p>
                <p class="text-xs text-slate-400 mt-1">Modul Kelas I – VI</p>
            </a>

            <a href="{{ route('pembayaran.index', ['kategori' => 'lks']) }}" class="group bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border-t-4 border-t-amber-500">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Transaksi</p>
                <p class="text-3xl font-extrabold text-slate-800 mt-2 group-hover:text-amber-600 transition-colors">{{ $jmlTransaksi }}</p>
                <p class="text-xs text-slate-400 mt-1">LKS & Seragam</p>
            </a>
        </div>

        </div>
    
        <!-- ANALITIK PEMBAYARAN LKS & SERAGAM -->
        @php
            $jenisLks = \App\Models\JenisPembayaran::where('nama_pembayaran', 'like', '%LKS%')->first();
            $jenisSeragam = \App\Models\JenisPembayaran::where('nama_pembayaran', 'like', '%Seragam%')->first();

            $lksList = $jenisLks ? \App\Models\Transaksi::where('jenis_pembayaran_id', $jenisLks->id)->get() : collect();
            $seragamList = $jenisSeragam ? \App\Models\Transaksi::where('jenis_pembayaran_id', $jenisSeragam->id)->get() : collect();

            $lksTagihan = $lksList->sum('total_tagihan');
            $lksBayar = $lksList->sum('jumlah_bayar');
            $lksKurang = max(0, $lksTagihan - $lksBayar);
            $lksLunas = $lksList->filter(fn($t) => strtolower($t->status ?? '') === 'lunas' || ($t->total_tagihan > 0 && $t->jumlah_bayar >= $t->total_tagihan))->count();
            $lksBelum = max(0, $lksList->count() - $lksLunas);

            $seragamTagihan = $seragamList->sum('total_tagihan');
            $seragamBayar = $seragamList->sum('jumlah_bayar');
            $seragamKurang = max(0, $seragamTagihan - $seragamBayar);
            $seragamLunas = $seragamList->filter(fn($t) => strtolower($t->status ?? '') === 'lunas' || ($t->total_tagihan > 0 && $t->jumlah_bayar >= $t->total_tagihan))->count();
            $seragamBelum = max(0, $seragamList->count() - $seragamLunas);
        @endphp

        <div class="mt-8 space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-xl font-extrabold text-[#0B4D2B] tracking-tight">Analitik Pembayaran LKS & Seragam</h2>
                    <p class="text-sm text-slate-500">Ringkasan dana terkumpul, kekurangan, dan progres pelunasan siswa.</p>
                </div>
                <a href="{{ route('pembayaran.rekap') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-[#0B4D2B] text-xs font-bold transition">
                    Lihat Rekap Lengkap →
                </a>
            </div>

            <!-- Kartu Ringkasan LKS & Seragam -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Kartu LKS -->
                <div class="bg-white rounded-2xl shadow-sm border border-emerald-100 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 text-xs font-bold">
                            Pembayaran LKS
                        </span>
                        <span class="text-xs font-semibold text-slate-500">{{ $lksList->count() }} Transaksi</span>
                    </div>
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div class="p-3 rounded-xl bg-emerald-50/60 border border-emerald-100">
                            <p class="text-[11px] font-bold uppercase text-emerald-700">Terkumpul</p>
                            <p class="text-lg font-extrabold text-[#0B4D2B] mt-0.5">Rp {{ number_format($lksBayar, 0, ',', '.') }}</p>
                        </div>
                        <div class="p-3 rounded-xl bg-rose-50/60 border border-rose-100">
                            <p class="text-[11px] font-bold uppercase text-rose-700">Sisa / Kurang</p>
                            <p class="text-lg font-extrabold text-rose-700 mt-0.5">Rp {{ number_format($lksKurang, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between text-xs font-semibold text-slate-600 pt-2 border-t border-slate-100">
                        <span class="text-emerald-700">✓ {{ $lksLunas }} Lunas</span>
                        <span class="text-amber-600">• {{ $lksBelum }} Belum Lunas</span>
                    </div>
                </div>

                <!-- Kartu Seragam -->
                <div class="bg-white rounded-2xl shadow-sm border border-amber-100 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-xs font-bold">
                            Pembayaran Seragam
                        </span>
                        <span class="text-xs font-semibold text-slate-500">{{ $seragamList->count() }} Transaksi</span>
                    </div>
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div class="p-3 rounded-xl bg-emerald-50/60 border border-emerald-100">
                            <p class="text-[11px] font-bold uppercase text-emerald-700">Terkumpul</p>
                            <p class="text-lg font-extrabold text-[#0B4D2B] mt-0.5">Rp {{ number_format($seragamBayar, 0, ',', '.') }}</p>
                        </div>
                        <div class="p-3 rounded-xl bg-rose-50/60 border border-rose-100">
                            <p class="text-[11px] font-bold uppercase text-rose-700">Sisa / Kurang</p>
                            <p class="text-lg font-extrabold text-rose-700 mt-0.5">Rp {{ number_format($seragamKurang, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between text-xs font-semibold text-slate-600 pt-2 border-t border-slate-100">
                        <span class="text-emerald-700">✓ {{ $seragamLunas }} Lunas</span>
                        <span class="text-amber-600">• {{ $seragamBelum }} Belum Lunas</span>
                    </div>
                </div>
            </div>

            <!-- Grafik Perbandingan LKS & Seragam -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                <h3 class="text-sm font-bold text-slate-700 mb-4">Grafik Perbandingan Dana Terkumpul vs Kekurangan (Rp)</h3>
                <div class="h-64">
                    <canvas id="chartPembayaran"></canvas>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const ctx = document.getElementById('chartPembayaran');
                if (!ctx) return;
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: ['Pembayaran LKS', 'Pembayaran Seragam'],
                        datasets: [
                            {
                                label: 'Terkumpul (Rp)',
                                data: [{{ (int)$lksBayar }}, {{ (int)$seragamBayar }}],
                                backgroundColor: '#0B4D2B',
                                borderRadius: 8,
                            },
                            {
                                label: 'Sisa / Kurang (Rp)',
                                data: [{{ (int)$lksKurang }}, {{ (int)$seragamKurang }}],
                                backgroundColor: '#E11D48',
                                borderRadius: 8,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'bottom' },
                            tooltip: {
                                callbacks: {
                                    label: function (c) {
                                        return c.dataset.label + ': Rp ' + Number(c.raw).toLocaleString('id-ID');
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function (v) {
                                        return 'Rp ' + Number(v).toLocaleString('id-ID');
                                    }
                                }
                            }
                        }
                    }
                });
            });
        </script>
    </main>
</body>
</html>