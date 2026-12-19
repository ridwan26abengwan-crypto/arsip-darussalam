<!DOCTYPE html>
<html lang="id" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru, Kepala Sekolah & Bendahara - {{ $appName }}</title>
    @php
        $favLogo = \App\Models\Setting::where('key', 'app_logo')->value('value');
        $favUrl = $favLogo ? asset('storage/' . $favLogo) : asset('favicon.ico');
        $kelasList = $daftarKelas ?? ['I', 'II', 'III', 'IV', 'V', 'VI'];
        $selectedJabatan = old('jabatan', 'Guru');
    @endphp
    <link rel="icon" href="{{ $favUrl }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
</head>
<body class="bg-[#F4F7F5] min-h-screen flex text-slate-800">
    @include('components.sidebar')

    <main class="flex-1 p-6 lg:p-8 overflow-y-auto">
        <div class="max-w-6xl mx-auto space-y-6">
            <div class="rounded-2xl bg-gradient-to-r from-[#0B4D2B] via-[#0F6338] to-[#137A45] p-6 text-white shadow-md">
                <h1 class="text-2xl font-extrabold">Data Guru, Kepala Sekolah & Bendahara</h1>
                <p class="text-sm text-emerald-100 mt-1">Kelola data pimpinan madrasah, bendahara, dan dewan guru.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-white rounded-2xl border border-emerald-100 p-5 shadow-xs">
                    <p class="text-xs font-bold uppercase tracking-wider text-emerald-700">Kepala Sekolah Aktif</p>
                    <p class="text-lg font-extrabold text-slate-900 mt-1">{{ $kepalaSekolah->nama ?? 'Belum diatur' }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">NIP: {{ $kepalaSekolah->nip ?? '-' }}</p>
                </div>
                <div class="bg-white rounded-2xl border border-amber-100 p-5 shadow-xs">
                    <p class="text-xs font-bold uppercase tracking-wider text-amber-700">Bendahara Aktif</p>
                    <p class="text-lg font-extrabold text-slate-900 mt-1">{{ $bendahara->nama ?? 'Belum diatur' }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">NIP: {{ $bendahara->nip ?? '-' }}</p>
                </div>
            </div>

            @if(session('success'))
                <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm font-semibold whitespace-nowrap shrink-0">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <!-- Form Tambah Pegawai -->
                <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
                    <h2 class="text-base font-bold text-slate-900 mb-4">Tambah Data Pegawai</h2>
                    <form action="{{ route('pegawai.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Jabatan</label>
                            <select id="jabatanSelect" name="jabatan" required onchange="toggleKelasField()" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:border-[#0B4D2B] outline-none">
                                <option value="Guru" {{ $selectedJabatan === 'Guru' ? 'selected' : '' }}>Guru</option>
                                <option value="Kepala Sekolah" {{ $selectedJabatan === 'Kepala Sekolah' ? 'selected' : '' }}>Kepala Sekolah</option>
                                <option value="Bendahara" {{ $selectedJabatan === 'Bendahara' ? 'selected' : '' }}>Bendahara</option>
                            </select>
                        </div>

                        

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap</label>
                            <input type="text" name="nama" value="{{ old('nama') }}" required placeholder="Nama lengkap & gelar"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-[#0B4D2B] outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">NIP / NUPTK (Opsional)</label>
                            <input type="text" name="nip" value="{{ old('nip') }}" placeholder="Nomor induk"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-[#0B4D2B] outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">No. HP / WA (Opsional)</label>
                            <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-[#0B4D2B] outline-none">
                        </div>
                        <div>
    <label class="block text-xs font-bold text-slate-700 mb-1.5">Penetapan Guru Kelas (I-VI)</label>
    <select name="kelas" class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 shadow-xs focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
        <option value="">-- Pilih Kelas (I-VI) --</option>
        @foreach(($daftarKelas ?? ['I', 'II', 'III', 'IV', 'V', 'VI']) as $kls)
            <option value="{{ $kls }}" {{ old('kelas') == $kls ? 'selected' : '' }}>Kelas {{ $kls }}</option>
        @endforeach
    </select>
</div>

<button type="submit" class="w-full py-2.5 rounded-xl bg-[#0B4D2B] hover:bg-[#08381F] text-white font-bold text-sm shadow-xs transition cursor-pointer">
                            Simpan Data
                        </button>
                    </form>
                </div>

                <!-- Tabel Pegawai -->
                <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                        <h2 class="text-base font-bold text-slate-900">Daftar Guru, Kepala Sekolah & Bendahara</h2>
                        <form method="GET" action="{{ route('pegawai.index') }}" class="flex items-center gap-2">
                            <select name="jabatan" onchange="this.form.submit()" class="px-3 py-1.5 rounded-xl border border-slate-300 text-xs font-bold bg-slate-50">
                                <option value="semua" {{ $filterJabatan === 'semua' ? 'selected' : '' }}>Semua Jabatan</option>
                                <option value="Kepala Sekolah" {{ $filterJabatan === 'Kepala Sekolah' ? 'selected' : '' }}>Kepala Sekolah</option>
                                <option value="Bendahara" {{ $filterJabatan === 'Bendahara' ? 'selected' : '' }}>Bendahara</option>
                                <option value="Guru" {{ $filterJabatan === 'Guru' ? 'selected' : '' }}>Guru</option>
                            </select>
                        </form>
                    </div>

                    <div class="overflow-x-auto overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
    <tr class="border-b border-emerald-900/10 text-[11px] font-bold uppercase tracking-wider text-emerald-900">
        <th class="py-3.5 px-4 text-left whitespace-nowrap w-14">NO</th>
        <th class="py-3.5 px-4 text-left whitespace-nowrap">NAMA &amp; NIP</th>
        <th class="py-3.5 px-4 text-center whitespace-nowrap">JABATAN</th>
        <th class="py-3.5 px-4 text-center whitespace-nowrap">GURU KELAS</th>
        <th class="py-3.5 px-4 text-left whitespace-nowrap">NO. HP</th>
        <th class="py-3.5 px-4 text-right whitespace-nowrap w-28">AKSI</th>
    </tr>
</thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($pegawai as $idx => $p)
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="py-3 pr-3 font-semibold text-slate-500">{{ $idx + 1 }}</td>
                                        <td class="py-3 px-3 whitespace-nowrap align-middle">
                                            <p class="font-bold text-slate-900">{{ $p->nama }}</p>
                                            <p class="text-xs text-slate-500">NIP: {{ $p->nip ?: '-' }}</p>
                                        </td>
                                        <td class="py-3 px-3">
                                            <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 whitespace-nowrap shrink-0">
                                                {{ $p->jabatan }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-3 text-xs font-bold text-slate-700">
                                            {{ ($p->jabatan === 'Guru' && !empty($p->kelas)) ? 'Kelas ' . $p->kelas : '-' }}
                                        </td>
                                        <td class="py-3 px-3 text-xs text-slate-600">
                                            {{ $p->no_hp ?: '-' }}
                                        </td>
                                        <td class="py-3 pl-3 text-right">
                                            <form action="{{ route('pegawai.destroy', $p->id) }}" method="POST" data-confirm-delete="1" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                
    
</div>

<button type="submit" class="px-3 py-1 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100 text-xs font-bold cursor-pointer whitespace-nowrap shrink-0">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-8 text-center text-slate-400 text-sm">
                                            Belum ada data guru, kepala sekolah, atau bendahara.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        function toggleKelasField() {
            const jabatan = document.getElementById('jabatanSelect').value;
            const wrapper = document.getElementById('guruKelasWrapper');
            const select = document.getElementById('kelasSelect');
            if (jabatan === 'Guru') {
                wrapper.classList.remove('hidden');
                select.required = true;
            } else {
                wrapper.classList.add('hidden');
                select.required = false;
                select.value = '';
            }
        }
        toggleKelasField();
    </script>
</body>
</html>

<div id="deletePegawaiModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/50 backdrop-blur-[2px] p-4">
    <div class="w-full max-w-sm rounded-2xl border border-[#E8C872]/50 bg-[#FFFDF7] p-6 shadow-2xl">
        <div class="flex items-start gap-3.5">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-rose-100 text-rose-700">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-sm font-bold text-slate-900">Konfirmasi Hapus Data</h3>
                <p id="deletePegawaiText" class="mt-1 text-xs leading-relaxed text-slate-600">Apakah Anda yakin ingin menghapus data pegawai ini? Tindakan ini tidak dapat dibatalkan.</p>
            </div>
        </div>
        <div class="mt-5 flex items-center justify-end gap-2.5">
            <button type="button" id="cancelDeletePegawaiBtn" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                Batal
            </button>
            <button type="button" id="confirmDeletePegawaiBtn" class="rounded-xl bg-rose-600 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-rose-700">
                Ya, Hapus
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('deletePegawaiModal');
    const cancelBtn = document.getElementById('cancelDeletePegawaiBtn');
    const confirmBtn = document.getElementById('confirmDeletePegawaiBtn');
    const descEl = document.getElementById('deletePegawaiText');
    let pendingForm = null;

    function openDeleteModal(form) {
        pendingForm = form;
        const nama = form.getAttribute('data-nama') || '';
        descEl.textContent = nama
            ? `Hapus data pegawai "${nama}"? Tindakan ini tidak dapat dibatalkan.`
            : 'Hapus data pegawai ini? Tindakan ini tidak dapat dibatalkan.';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeDeleteModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        pendingForm = null;
    }

    document.querySelectorAll('form[data-confirm-delete="1"]').forEach(form => {
        form.addEventListener('submit', function (e) {
            if (form.dataset.confirmed === '1') return;
            e.preventDefault();
            openDeleteModal(form);
        });
    });

    cancelBtn?.addEventListener('click', closeDeleteModal);
    confirmBtn?.addEventListener('click', function () {
        if (!pendingForm) return;
        pendingForm.dataset.confirmed = '1';
        pendingForm.submit();
    });

    modal?.addEventListener('click', function (e) {
        if (e.target === modal) closeDeleteModal();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
            closeDeleteModal();
        }
    });
});
</script>