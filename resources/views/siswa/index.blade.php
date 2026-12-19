<!DOCTYPE html>
<html lang="id" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - ARSIP DARUSSALAM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
    @include('components.favicon')
</head>
<body class="bg-[#F8FAF9] text-slate-800">
    <div class="flex min-h-screen">
        @include('components.sidebar')

        <main class="flex-1 p-6 lg:p-10">
            <div class="max-w-6xl mx-auto space-y-6">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-extrabold text-[#0B4D2B] tracking-tight">Data Siswa</h1>
                        <p class="text-sm text-slate-500 mt-1">Kelola master data siswa terpisah agar saat input pembayaran tinggal pilih dari daftar.</p>
                    </div>
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-bold">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        {{ $siswas->count() }} Siswa
                    </div>
                </div>

                @if(session('success'))
                    <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm font-semibold text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm font-semibold text-rose-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <!-- Form Tambah Siswa Baru -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6">
                    <h2 class="text-sm font-extrabold uppercase tracking-wider text-[#0B4D2B] mb-4">Tambah Siswa Baru</h2>
                    <form method="POST" action="{{ route('siswa.store') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1.5">NIS</label>
                            <input type="text" name="nis" value="{{ old('nis') }}" required placeholder="Contoh: 2026001"
                                   class="w-full rounded-xl border border-slate-300 bg-slate-50/60 px-3.5 py-2.5 text-sm focus:bg-white focus:border-[#0B4D2B] focus:outline-none">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-slate-600 mb-1.5">Nama Lengkap Siswa</label>
                            <input type="text" name="nama_siswa" value="{{ old('nama_siswa') }}" required placeholder="Nama siswa"
                                   class="w-full rounded-xl border border-slate-300 bg-slate-50/60 px-3.5 py-2.5 text-sm focus:bg-white focus:border-[#0B4D2B] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1.5">Kelas</label>
                            <div class="flex gap-2">
                                <select name="kelas" required
                                        class="w-full rounded-xl border border-slate-300 bg-slate-50/60 px-3.5 py-2.5 text-sm font-semibold focus:bg-white focus:border-[#0B4D2B] focus:outline-none">
                                    @foreach($daftarKelas as $k)
                                        <option value="{{ $k }}" {{ old('kelas') == $k ? 'selected' : '' }}>Kelas {{ $k }}</option>
                                    @endforeach
                                </select>
                                <button type="submit"
                                        class="px-5 py-2.5 rounded-xl bg-[#0B4D2B] hover:bg-emerald-700 text-white text-sm font-bold shrink-0 transition">
                                    Simpan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Filter & Pencarian -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-4 px-6">
                    <form method="GET" action="{{ route('siswa.index') }}" class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex flex-wrap items-center gap-3">
                            <select name="kelas" onchange="this.form.submit()"
                                    class="rounded-xl border border-slate-300 bg-slate-50/60 px-4 py-2 text-sm font-semibold text-slate-700 focus:border-[#0B4D2B] focus:outline-none">
                                <option value="semua" {{ $kelas === 'semua' ? 'selected' : '' }}>Semua Kelas</option>
                                @foreach($daftarKelas as $k)
                                    <option value="{{ $k }}" {{ $kelas == $k ? 'selected' : '' }}>Kelas {{ $k }}</option>
                                @endforeach
                            </select>
                            <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari nama atau NIS..."
                                   class="rounded-xl border border-slate-300 bg-slate-50/60 px-4 py-2 text-sm focus:bg-white focus:border-[#0B4D2B] focus:outline-none min-w-[220px]">
                            <button type="submit"
                                    class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                                Cari
                            </button>
                        </div>
                        @if($kelas !== 'semua' || $cari !== '')
                            <a href="{{ route('siswa.index') }}" class="text-xs font-bold text-slate-500 hover:text-[#0B4D2B]">Reset</a>
                        @endif
                    </form>
                </div>

                <!-- Tabel Data Siswa -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-[#0B4D2B] text-white">
                                    <th class="py-3.5 px-5 text-xs font-bold uppercase w-14 text-center">No</th>
                                    <th class="py-3.5 px-5 text-xs font-bold uppercase w-36">NIS</th>
                                    <th class="py-3.5 px-5 text-xs font-bold uppercase">Nama Siswa</th>
                                    <th class="py-3.5 px-5 text-xs font-bold uppercase w-32 text-center">Kelas</th>
                                    <th class="py-3.5 px-5 text-xs font-bold uppercase w-44 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm">
                                @forelse($siswas as $i => $s)
                                    <tr class="hover:bg-emerald-50/40 transition">
                                        <td class="py-3.5 px-5 text-center text-slate-400 font-semibold">{{ $i + 1 }}</td>
                                        <td class="py-3.5 px-5 font-mono text-xs font-bold text-slate-700">{{ $s->nis }}</td>
                                        <td class="py-3.5 px-5 font-bold text-slate-800">{{ $s->nama_siswa }}</td>
                                        <td class="py-3.5 px-5 text-center">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                                Kelas {{ $s->kelas }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-5 text-center">
                                            <div class="inline-flex items-center justify-center gap-2">
                                                <button type="button"
                                                        onclick="bukaEditSiswa({{ $s->id }}, '{{ addslashes($s->nis) }}', '{{ addslashes($s->nama_siswa) }}', '{{ $s->kelas }}')"
                                                        class="px-3 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-800 text-xs font-bold transition">
                                                    Edit
                                                </button>
                                                <form method="POST" action="{{ route('siswa.destroy', $s->id) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 border border-rose-200 text-rose-700 text-xs font-bold transition">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-10 px-6 text-center text-slate-400 font-medium">
                                            Belum ada data siswa. Silakan tambahkan pada form di atas.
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

    <!-- Modal Edit Siswa -->
    <div id="modalEditSiswa" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl border border-slate-200">
            <h3 class="text-lg font-extrabold text-[#0B4D2B] mb-4">Edit Data Siswa</h3>
            <form id="formEditSiswa" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">NIS</label>
                    <input type="text" id="editNis" name="nis" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0B4D2B] focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Nama Siswa</label>
                    <input type="text" id="editNama" name="nama_siswa" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0B4D2B] focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Kelas</label>
                    <select id="editKelas" name="kelas" required
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm font-semibold focus:border-[#0B4D2B] focus:outline-none">
                        @foreach($daftarKelas as $k)
                            <option value="{{ $k }}">Kelas {{ $k }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="tutupEditSiswa()"
                            class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-4 py-2 rounded-xl bg-[#0B4D2B] hover:bg-emerald-700 text-xs font-bold text-white">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function bukaEditSiswa(id, nis, nama, kelas) {
            const modal = document.getElementById('modalEditSiswa');
            const form = document.getElementById('formEditSiswa');
            form.action = "{{ url('/siswa') }}/" + id;
            document.getElementById('editNis').value = nis;
            document.getElementById('editNama').value = nama;
            document.getElementById('editKelas').value = kelas;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        function tutupEditSiswa() {
            const modal = document.getElementById('modalEditSiswa');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>

    <!-- Modal Pop-Up Konfirmasi Hapus Data Siswa -->
    <div id="modalHapusSiswa" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl border border-slate-200 p-6 text-center">
            <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-red-100 flex items-center justify-center text-red-600">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </div>
            <h3 class="text-xl font-bold text-slate-800">Hapus Data Siswa?</h3>
            <p class="text-sm text-slate-500 mt-2">
                Anda yakin ingin menghapus data siswa <strong id="namaSiswaHapus" class="text-slate-800">ini</strong>? Tindakan ini tidak dapat dibatalkan.
            </p>
            <div class="mt-6 flex justify-center gap-3">
                <button type="button" onclick="closeDeleteSiswaModal()" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 font-semibold text-sm hover:bg-slate-50 cursor-pointer">Batal</button>
                <button type="button" id="btnKonfirmasiHapusSiswa" class="px-5 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold text-sm shadow cursor-pointer">Ya, Hapus</button>
            </div>
        </div>
    </div>

    <script>
        (function () {
            let pendingDeleteForm = null;
            const modal = document.getElementById('modalHapusSiswa');
            const labelNama = document.getElementById('namaSiswaHapus');
            const btnConfirm = document.getElementById('btnKonfirmasiHapusSiswa');

            window.openDeleteSiswaModal = function (form, namaSiswa) {
                pendingDeleteForm = form;
                labelNama.textContent = namaSiswa ? '"' + namaSiswa + '"' : 'ini';
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            };

            window.closeDeleteSiswaModal = function () {
                pendingDeleteForm = null;
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            };

            if (btnConfirm) {
                btnConfirm.addEventListener('click', function () {
                    if (pendingDeleteForm) {
                        const target = pendingDeleteForm;
                        target.dataset.confirmed = '1';
                        pendingDeleteForm = null;
                        target.submit();
                    }
                });
            }

            if (modal) {
                modal.addEventListener('click', function (e) {
                    if (e.target === modal) closeDeleteSiswaModal();
                });
            }

            document.querySelectorAll('form[method="POST"]').forEach(function (form) {
                const hasDeleteMethod = !!form.querySelector('input[name="_method"][value="DELETE"]');
                const actionAttr = (form.getAttribute('action') || '').toLowerCase();
                if (hasDeleteMethod && actionAttr.includes('siswa')) {
                    form.addEventListener('submit', function (e) {
                        if (form.dataset.confirmed === '1') return;
                        e.preventDefault();
                        const row = form.closest('tr');
                        const nama = form.dataset.namaSiswa || (row ? row.cells[2]?.textContent?.trim() : '');
                        openDeleteSiswaModal(form, nama);
                    });
                }
            });
        })();
    </script>
</body>
</html>