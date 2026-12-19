<!DOCTYPE html>
<html lang="id" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran {{ $jenisAktif->nama_pembayaran }} - ARSIP DARUSSALAM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
    @include('components.favicon')
</head>
<body class="bg-slate-100 min-h-screen flex">
    @include('components.sidebar')

    <main class="flex-1 p-8">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-2xl font-bold text-[#0B4D2B]">Pembayaran {{ $jenisAktif->nama_pembayaran }}</h2>
                <p class="text-sm text-slate-500">Kelola tagihan, cicilan, kekurangan, dan status lunas siswa.</p>
            </div>
            <button type="button" onclick="openTambahModal()" class="px-5 py-2.5 rounded-xl bg-[#0B4D2B] hover:bg-[#08381F] text-white text-sm font-semibold shadow cursor-pointer">
                + Catat Pembayaran
            </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase">Total Tagihan</p>
                <p class="text-xl font-extrabold text-slate-800 mt-1">Rp {{ number_format($totalTagihan, 0, ',', '.') }}</p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-emerald-200 shadow-sm">
                <p class="text-xs font-semibold text-emerald-600 uppercase">Total Terkumpul</p>
                <p class="text-xl font-extrabold text-emerald-700 mt-1">Rp {{ number_format($totalUang, 0, ',', '.') }}</p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-red-200 shadow-sm">
                <p class="text-xs font-semibold text-red-500 uppercase">Total Kekurangan</p>
                <p class="text-xl font-extrabold text-red-600 mt-1">Rp {{ number_format($totalKurang, 0, ',', '.') }}</p>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-5 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm font-medium">{{ $errors->first() }}</div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-600">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">NIS</th>
                        <th class="px-5 py-3.5 font-semibold">Nama Siswa</th>
                        <th class="px-5 py-3.5 font-semibold">Kelas</th>
                        <th class="px-5 py-3.5 font-semibold">Tagihan</th>
                        <th class="px-5 py-3.5 font-semibold">Dibayar</th>
                        <th class="px-5 py-3.5 font-semibold">Sisa / Kurang</th>
                        <th class="px-5 py-3.5 font-semibold">Tanggal</th>
                        <th class="px-5 py-3.5 font-semibold">Status</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($transaksis as $t)
                        @php
                            $tagihan = $jenisAktif->nominal;
                            $sisa = max(0, $tagihan - $t->jumlah_bayar);
                            $st = strtolower($t->status);
                            $badge = match($st) {
                                'lunas' => 'bg-emerald-100 text-emerald-800',
                                'kurang' => 'bg-orange-100 text-orange-800',
                                'cicil' => 'bg-amber-100 text-amber-800',
                                default => 'bg-red-100 text-red-700',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-4 text-slate-600">{{ $t->siswa->nis ?? '-' }}</td>
                            <td class="px-5 py-4 font-semibold text-slate-800">{{ $t->siswa->nama_siswa ?? '-' }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $t->siswa->kelas ?? '-' }}</td>
                            <td class="px-5 py-4 text-slate-600">Rp {{ number_format($tagihan, 0, ',', '.') }}</td>
                            <td class="px-5 py-4 font-semibold text-emerald-700">Rp {{ number_format($t->jumlah_bayar, 0, ',', '.') }}</td>
                            <td class="px-5 py-4 font-semibold {{ $sisa > 0 ? 'text-red-600' : 'text-slate-400' }}">Rp {{ number_format($sisa, 0, ',', '.') }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ \Carbon\Carbon::parse($t->tanggal_bayar)->format('d/m/Y') }}</td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase {{ $badge }}">{{ $t->status }}</span>
                            </td>
                            <td class="px-5 py-4 text-right space-x-1.5 whitespace-nowrap">
                                <button type="button"
                                    onclick="openEditModal('{{ route('pembayaran.update', $t) }}', '{{ addslashes($t->siswa->nama_siswa ?? '') }}', {{ $t->jumlah_bayar }}, '{{ $t->tanggal_bayar }}', '{{ $st }}')"
                                    class="px-3 py-1.5 rounded-lg bg-[#D4AF37]/20 text-[#08381F] font-semibold text-xs hover:bg-[#D4AF37]/40 cursor-pointer">
                                    Edit / Bayar
                                </button>
                                <button type="button"
                                    onclick="openDeleteModal('{{ route('pembayaran.destroy', $t) }}', '{{ addslashes($t->siswa->nama_siswa ?? '') }}')"
                                    class="px-3 py-1.5 rounded-lg bg-red-50 text-red-700 font-semibold text-xs hover:bg-red-100 cursor-pointer">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="px-6 py-10 text-center text-slate-400">Belum ada data pembayaran {{ $jenisAktif->nama_pembayaran }}.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>

    <!-- Modal Tambah Pembayaran -->
    <div id="modalTambah" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
        <div class="w-full max-w-xl bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 bg-[#0B4D2B] text-white flex items-center justify-between">
                <h3 class="text-lg font-bold">Catat Pembayaran {{ strtoupper($kategori) }}</h3>
                <button type="button" onclick="closeModal('modalTambah')" class="text-emerald-200 hover:text-white text-2xl leading-none cursor-pointer">×</button>
            </div>
            <form action="{{ route('pembayaran.store') }}" method="POST" class="p-6 space-y-3.5 text-sm">
                @csrf
                <input type="hidden" name="kategori" value="{{ $kategori }}">
                    @php
                        $listSiswaModal = \App\Models\Siswa::orderBy('kelas')->orderBy('nama_siswa')->get();
                    @endphp
                    <div class="p-3.5 rounded-xl bg-emerald-50/80 border border-emerald-200">
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="pilihSiswaModal" class="text-xs font-extrabold uppercase tracking-wider text-[#0B4D2B]">
                                Pilih Data Siswa
                            </label>
                            <a href="{{ route('siswa.index') }}" class="text-xs font-bold text-emerald-700 hover:underline">
                                + Kelola Data Siswa
                            </a>
                        </div>
                        <select id="pilihSiswaModal" onchange="isiSiswaDariDropdown(this)"
                                class="w-full px-3.5 py-2 rounded-xl border border-emerald-300 bg-white text-sm font-semibold text-slate-800 outline-none focus:border-[#0B4D2B]">
                            <option value="">-- Pilih Siswa / Ketik Manual --</option>
                            @foreach($listSiswaModal as $s)
                                <option value="{{ $s->id }}"
                                        data-nis="{{ $s->nis }}"
                                        data-nama="{{ $s->nama_siswa }}"
                                        data-kelas="{{ $s->kelas }}">
                                    {{ $s->nama_siswa }} — Kelas {{ $s->kelas }} (NIS: {{ $s->nis }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">NIS Siswa</label>
                        <input type="text" name="nis" required placeholder="Contoh: 2026001" class="w-full px-4 py-2 rounded-xl border border-slate-300 outline-none focus:border-[#0B4D2B]">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Kelas</label>
                        <select name="kelas" required class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-700/20">
    <option value="">-- Pilih Kelas --</option>
    <option value="I">Kelas I</option>
    <option value="II">Kelas II</option>
    <option value="III">Kelas III</option>
    <option value="IV">Kelas IV</option>
    <option value="V">Kelas V</option>
    <option value="VI">Kelas VI</option>
</select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap Siswa</label>
                    <input type="text" name="nama_siswa" required placeholder="Masukkan nama siswa" class="w-full px-4 py-2 rounded-xl border border-slate-300 outline-none focus:border-[#0B4D2B]">
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Total Tagihan (Rp)</label>
                        <input type="number" name="nominal_tagihan" required value="{{ $jenisAktif->nominal }}" class="w-full px-4 py-2 rounded-xl border border-slate-300 outline-none focus:border-[#0B4D2B]">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Jumlah Dibayar (Rp)</label>
                        <input type="number" name="jumlah_bayar" required value="0" min="0" class="w-full px-4 py-2 rounded-xl border border-slate-300 outline-none focus:border-[#0B4D2B]">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Tanggal</label>
                        <input type="date" name="tanggal_bayar" value="{{ date('Y-m-d') }}" required class="w-full px-4 py-2 rounded-xl border border-slate-300 outline-none focus:border-[#0B4D2B]">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Status Pembayaran</label>
                        <select name="status" class="w-full px-4 py-2 rounded-xl border border-slate-300 outline-none focus:border-[#0B4D2B]">
                            <option value="lunas">Lunas</option>
                            <option value="kurang">Kurang</option>
                            <option value="cicil">Cicil</option>
                            <option value="belum lunas">Belum Lunas</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="closeModal('modalTambah')" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 font-semibold text-sm cursor-pointer">Batal</button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#0B4D2B] hover:bg-[#08381F] text-white font-bold text-sm shadow cursor-pointer">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit / Update Cicilan -->
    <div id="modalEdit" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 bg-[#0B4D2B] text-white flex items-center justify-between">
                <h3 class="text-lg font-bold">Update Pembayaran</h3>
                <button type="button" onclick="closeModal('modalEdit')" class="text-emerald-200 hover:text-white text-2xl leading-none cursor-pointer">×</button>
            </div>
            <form id="formEdit" method="POST" action="" class="p-6 space-y-4">
                @csrf @method('PUT')
                <p class="text-sm text-slate-600">Siswa: <strong id="editNamaSiswa" class="text-slate-800"></strong></p>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Total Sudah Dibayar (Rp)</label>
                    <input id="editJumlah" type="number" name="jumlah_bayar" required min="0" class="w-full px-4 py-2 rounded-xl border border-slate-300 outline-none focus:border-[#0B4D2B]">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Tanggal Update</label>
                    <input id="editTanggal" type="date" name="tanggal_bayar" required class="w-full px-4 py-2 rounded-xl border border-slate-300 outline-none focus:border-[#0B4D2B]">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Status Pembayaran</label>
                    <select id="editStatus" name="status" class="w-full px-4 py-2 rounded-xl border border-slate-300 outline-none focus:border-[#0B4D2B]">
                        <option value="lunas">Lunas</option>
                        <option value="kurang">Kurang</option>
                        <option value="cicil">Cicil</option>
                        <option value="belum lunas">Belum Lunas</option>
                    </select>
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="closeModal('modalEdit')" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 font-semibold text-sm cursor-pointer">Batal</button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#0B4D2B] hover:bg-[#08381F] text-white font-bold text-sm shadow cursor-pointer">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Hapus Modern -->
    <div id="modalHapus" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl border border-slate-200 p-6 text-center">
            <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-red-100 flex items-center justify-center text-red-600">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </div>
            <h3 class="text-xl font-bold text-slate-800">Hapus Data Pembayaran?</h3>
            <p class="text-sm text-slate-500 mt-2">Data pembayaran atas nama <strong id="hapusNamaSiswa" class="text-slate-800"></strong> akan dihapus permanen.</p>
            <form id="formHapus" method="POST" action="" class="mt-6 flex justify-center gap-3">
                @csrf @method('DELETE')
                <button type="button" onclick="closeModal('modalHapus')" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 font-semibold text-sm cursor-pointer">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold text-sm shadow cursor-pointer">Ya, Hapus</button>
            </form>
        </div>
    </div>

    <script>
                function isiSiswaDariDropdown(sel) {
            const opt = sel.options[sel.selectedIndex];
            if (!opt || !opt.value) return;
            const form = sel.closest('form');
            if (!form) return;
            const inputNis = form.querySelector('[name="nis"]');
            const inputNama = form.querySelector('[name="nama_siswa"]');
            const inputKelas = form.querySelector('[name="kelas"]');
            if (inputNis) inputNis.value = opt.dataset.nis || '';
            if (inputNama) inputNama.value = opt.dataset.nama || '';
            if (inputKelas) inputKelas.value = opt.dataset.kelas || 'I';
        }
        function openTambahModal() {
            const m = document.getElementById('modalTambah');
            m.classList.remove('hidden'); m.classList.add('flex');
        }
        function openEditModal(url, nama, jumlah, tanggal, status) {
            document.getElementById('formEdit').action = url;
            document.getElementById('editNamaSiswa').textContent = nama;
            document.getElementById('editJumlah').value = jumlah;
            document.getElementById('editTanggal').value = tanggal;
            document.getElementById('editStatus').value = status;
            const m = document.getElementById('modalEdit');
            m.classList.remove('hidden'); m.classList.add('flex');
        }
        function openDeleteModal(url, nama) {
            document.getElementById('formHapus').action = url;
            document.getElementById('hapusNamaSiswa').textContent = nama;
            const m = document.getElementById('modalHapus');
            m.classList.remove('hidden'); m.classList.add('flex');
        }
        function closeModal(id) {
            const m = document.getElementById(id);
            m.classList.add('hidden'); m.classList.remove('flex');
        }
    </script>
</body>
</html>