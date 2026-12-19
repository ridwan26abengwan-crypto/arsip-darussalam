<!DOCTYPE html>
<html lang="id" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Pembayaran - ARSIP DARUSSALAM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @media print {
            .no-print, aside, nav { display: none !important; }
            body { background: white !important; display: block !important; }
            main { padding: 0 !important; width: 100% !important; }
            .print-shadow-none { box-shadow: none !important; border: none !important; }
            @page { size: A4 landscape; margin: 12mm; }
        }
    </style>
    @include('components.favicon')
</head>
<body class="bg-slate-100 min-h-screen flex">
    <div class="no-print">
        @include('components.sidebar')
    </div>

    <main class="flex-1 p-8 overflow-x-hidden">
        <!-- Header & Tombol Aksi -->
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6 no-print">
            <div>
                <h2 class="text-2xl font-bold text-[#0B4D2B]">Rekap Pembayaran Siswa</h2>
                <p class="text-sm text-slate-500">Pilih kategori LKS atau Seragam untuk melihat ringkasan, mengunduh, atau mencetak laporan.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('pembayaran.rekap.export', ['kategori' => $kategori, 'kelas' => $kelas]) }}"
                   class="px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold shadow-sm transition">
                    ↓ Unduh Excel (CSV)
                </a>
                <button onclick="window.print()"
                        class="px-4 py-2.5 rounded-xl bg-[#0B4D2B] hover:bg-emerald-900 text-white text-sm font-semibold shadow-sm transition">
                    🖨 Cetak Langsung
                </button>
            </div>
        </div>

        <!-- Filter Kategori & Kelas -->
        <form method="GET" action="{{ route('pembayaran.rekap') }}"
              class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4 mb-6 no-print">
            <div class="flex flex-wrap items-end gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Jenis Pembayaran</label>
                    <select name="kategori" onchange="this.form.submit()"
                            class="rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-[#0B4D2B] focus:outline-none">
                        <option value="semua" {{ $kategori === 'semua' ? 'selected' : '' }}>Semua (LKS & Seragam)</option>
                        <option value="lks" {{ $kategori === 'lks' ? 'selected' : '' }}>Pembayaran LKS</option>
                        <option value="seragam" {{ $kategori === 'seragam' ? 'selected' : '' }}>Pembayaran Seragam</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Filter Kelas</label>
                    <select name="kelas" onchange="this.form.submit()"
                            class="rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-[#0B4D2B] focus:outline-none">
                        <option value="semua" {{ $kelas === 'semua' ? 'selected' : '' }}>Semua Kelas (I–VI)</option>
                        @foreach(['I','II','III','IV','V','VI'] as $k)
                            <option value="{{ $k }}" {{ $kelas === $k ? 'selected' : '' }}>Kelas {{ $k }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </form>

        <!-- Kop Khusus Cetak -->
        <div class="hidden print:block text-center border-b-2 border-[#0B4D2B] pb-3 mb-5">
            <h2 class="text-xl font-bold uppercase text-[#0B4D2B]">Laporan Rekapitulasi Pembayaran</h2>
            <p class="text-sm font-semibold">ARSIP DARUSSALAM</p>
            <p class="text-xs text-slate-600 mt-1">
                Kategori: {{ strtoupper($kategori) }}  | 
                Kelas: {{ $kelas === 'semua' ? 'Semua (I–VI)' : $kelas }}  | 
                Dicetak: {{ date('d/m/Y H:i') }}
            </p>
        </div>

        <!-- Kartu Ringkasan -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm print-shadow-none">
                <p class="text-xs font-semibold text-slate-500 uppercase">Total Tagihan</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">Rp {{ number_format($totalTagihan, 0, ',', '.') }}</p>
            </div>
            <div class="bg-[#0B4D2B] text-white rounded-2xl p-5 shadow-sm print-shadow-none print:text-black print:border">
                <p class="text-xs font-semibold text-amber-300 uppercase print:text-slate-600">Total Sudah Dibayar</p>
                <p class="text-2xl font-bold mt-1">Rp {{ number_format($totalBayar, 0, ',', '.') }}</p>
            </div>
            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm print-shadow-none">
                <p class="text-xs font-semibold text-slate-500 uppercase">Total Sisa / Kekurangan</p>
                <p class="text-2xl font-bold text-red-600 mt-1">Rp {{ number_format($totalSisa, 0, ',', '.') }}</p>
            </div>
        </div>

        <!-- Tabel Data -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-x-auto print-shadow-none">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#0B4D2B] text-amber-200 text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3 text-center">No</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">NIS</th>
                        <th class="px-4 py-3">Nama Siswa</th>
                        <th class="px-4 py-3 text-center">Kelas</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3 text-right">Tagihan (Rp)</th>
                        <th class="px-4 py-3 text-right">Dibayar (Rp)</th>
                        <th class="px-4 py-3 text-right">Sisa (Rp)</th>
                        <th class="px-4 py-3 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($transaksi as $i => $t)
                        @php
                            $tagihan = $t->jenisPembayaran->nominal ?? 0;
                            $sisa = max(0, $tagihan - $t->jumlah_bayar);
                        @endphp
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 text-center">{{ $i + 1 }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ \Carbon\Carbon::parse($t->tanggal_bayar)->format('d/m/Y') }}</td>
                            <td class="px-4 py-3">{{ $t->siswa->nis ?? '-' }}</td>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $t->siswa->nama_siswa ?? '-' }}</td>
                            <td class="px-4 py-3 text-center">{{ $t->siswa->kelas ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $t->jenisPembayaran->nama_pembayaran ?? '-' }}</td>
                            <td class="px-4 py-3 text-right">{{ number_format($tagihan, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right font-semibold text-[#0B4D2B]">{{ number_format($t->jumlah_bayar, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right text-red-600">{{ number_format($sisa, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                    {{ strtolower($t->status) === 'lunas' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ strtoupper($t->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-4 py-8 text-center text-slate-400">
                                Belum ada data pembayaran untuk filter ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>