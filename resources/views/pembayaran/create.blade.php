<!DOCTYPE html>
<html lang="id" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catat Pembayaran - ARSIP DARUSSALAM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
    @include('components.favicon')
</head>
<body class="bg-slate-100 min-h-screen p-6 lg:p-8 flex justify-center items-start">
    @php
        $daftarSiswa = \App\Models\Siswa::orderBy('kelas')->orderBy('nama_siswa')->get();
    @endphp

    <div class="w-full max-w-2xl bg-white rounded-2xl shadow-sm border border-slate-200 p-6 lg:p-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-extrabold text-[#0B4D2B]">Catat Pembayaran {{ strtoupper($kategori ?? 'LKS') }}</h2>
                <p class="text-xs text-slate-500 mt-0.5">Pilih siswa dari daftar agar NIS, Nama, dan Kelas terisi otomatis.</p>
            </div>
            <a href="{{ route('pembayaran.index', ['kategori' =>
        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
         $kategori ?? 'lks']) }}"
               class="text-sm font-semibold text-slate-500 hover:text-[#0B4D2B]">
                Ã¢â€ Â Kembali
            </a>
        </div>

        @if($errors->any())
            <div class="mb-5 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm font-semibold text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('pembayaran.store') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="kategori" value="{{ $kategori ?? 'lks' }}">

            <div class="p-4 rounded-xl bg-emerald-50/70 border border-emerald-200">
                <div class="flex items-center justify-between mb-1.5">
                    <label for="pilih_siswa" class="text-xs font-extrabold uppercase tracking-wider text-[#0B4D2B]">
                        Pilih Data Siswa
                    </label>
                    <a href="{{ route('siswa.index') }}" class="text-xs font-bold text-emerald-700 hover:underline">
        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        
                        + Kelola Data Siswa
                    </a>
                </div>
                <select id="pilih_siswa" onchange="isiOtomatisSiswa(this)"
                        class="w-full rounded-xl border border-emerald-300 bg-white px-3.5 py-2.5 text-sm font-semibold text-slate-800 focus:border-[#0B4D2B] focus:outline-none">
                    <option value="">-- Pilih Siswa (atau isi manual di bawah) --</option>
                    @foreach($daftarSiswa as $s)
                        <option value="{{ $s->id }}"
                                data-nis="{{ $s->nis }}"
                                data-nama="{{ $s->nama_siswa }}"
                                data-kelas="{{ $s->kelas }}">
                            {{ $s->nama_siswa }} Ã¢â‚¬â€ Kelas {{ $s->kelas }} (NIS: {{ $s->nis }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="nis" class="block text-xs font-bold text-slate-700 mb-1">NIS</label>
                    <input type="text" id="nis" name="nis" value="{{ old('nis') }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#0B4D2B] focus:outline-none">
                </div>
                <div class="md:col-span-2">
                    <label for="nama_siswa" class="block text-xs font-bold text-slate-700 mb-1">Nama Siswa</label>
                    <input type="text" id="nama_siswa" name="nama_siswa" value="{{ old('nama_siswa') }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#0B4D2B] focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="kelas" class="block text-xs font-bold text-slate-700 mb-1">Kelas</label>
                    <select id="kelas" name="kelas" required
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold focus:border-[#0B4D2B] focus:outline-none">
                        @foreach(['I', 'II', 'III', 'IV', 'V', 'VI'] as $k)
                            <option value="{{ $k }}" {{ old('kelas') == $k ? 'selected' : '' }}>Kelas {{ $k }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="tanggal_bayar" class="block text-xs font-bold text-slate-700 mb-1">Tanggal Bayar</label>
                    <input type="date" id="tanggal_bayar" name="tanggal_bayar" value="{{ old('tanggal_bayar', date('Y-m-d')) }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#0B4D2B] focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="nominal_tagihan" class="block text-xs font-bold text-slate-700 mb-1">Total Tagihan (Rp)</label>
                    <input type="number" id="nominal_tagihan" name="nominal_tagihan" value="{{ old('nominal_tagihan', 0) }}" min="1" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#0B4D2B] focus:outline-none">
                </div>
                <div>
                    <label for="jumlah_bayar" class="block text-xs font-bold text-slate-700 mb-1">Jumlah Bayar (Rp)</label>
                    <input type="number" id="jumlah_bayar" name="jumlah_bayar" value="{{ old('jumlah_bayar', 0) }}" min="0" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#0B4D2B] focus:outline-none">
                </div>
                <div>
                    <label for="status" class="block text-xs font-bold text-slate-700 mb-1">Status</label>
                    <select id="status" name="status" required
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold focus:border-[#0B4D2B] focus:outline-none">
                        @foreach(['lunas', 'kurang', 'cicil', 'belum lunas'] as $st)
                            <option value="{{ $st }}" {{ old('status') == $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="pt-3 flex justify-end gap-3">
                <a href="{{ route('pembayaran.index', ['kategori' => $kategori ?? 'lks']) }}"
                   class="px-5 py-2.5 rounded-xl border border-slate-200 text-sm font-bold text-slate-600 hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-[#0B4D2B] hover:bg-emerald-700 text-sm font-bold text-white shadow-sm transition">
                    Simpan Pembayaran
                </button>
            </div>
        </form>
    </div>

    <script>
        function isiOtomatisSiswa(selectEl) {
            const opt = selectEl.options[selectEl.selectedIndex];
            if (!opt || !opt.value) return;
            document.getElementById('nis').value = opt.dataset.nis || '';
            document.getElementById('nama_siswa').value = opt.dataset.nama || '';
            document.getElementById('kelas').value = opt.dataset.kelas || 'I';
        }
    </script>
</body>
</html>