<!DOCTYPE html>
<html lang="id" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        @if($jenis === 'sarana') Arsip Sarana Pembelajaran Kelas {{ $kelas }}
        @elseif($jenis === 'file') Arsip File
        @else Arsip Dokumentasi @endif - ARSIP DARUSSALAM
    </title>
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
                <h2 class="text-2xl font-bold text-[#0B4D2B]">
                    @if($jenis === 'sarana')
                        Arsip Sarana Pembelajaran — Kelas {{ $kelas }}
                    @elseif($jenis === 'file')
                        Arsip File
                    @else
                        Arsip Dokumentasi
                    @endif
                </h2>
                <p class="text-sm text-slate-500">
                    @if($jenis === 'sarana')
                        Kelola perangkat, modul, media, dan buku pembelajaran per kelas.
                    @else
                        Kelola data dan unggah banyak file sekaligus.
                    @endif
                </p>
            </div>
            <button type="button" onclick="openModal()" class="px-5 py-2.5 rounded-xl bg-[#0B4D2B] hover:bg-[#08381F] text-white text-sm font-semibold shadow cursor-pointer">
                + Tambah Arsip
            </button>
        </div>

        @if($jenis === 'sarana')
            <!-- Pilihan Kelas I - VI -->
            <div class="flex flex-wrap gap-2 mb-6">
                @foreach($daftarKelas as $k)
                    <a href="{{ route('arsip.index', ['jenis' => 'sarana', 'kelas' => $k]) }}"
                       class="px-5 py-2 rounded-xl text-sm font-bold border transition {{ $kelas === $k ? 'bg-[#0B4D2B] text-[#F4D06F] border-[#0B4D2B] shadow' : 'bg-white text-slate-700 border-slate-200 hover:bg-emerald-50' }}">
                        Kelas {{ $k }}
                    </a>
                @endforeach
            </div>
        @endif

        @if(session('success'))
            <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="mb-5 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm font-medium">{{ $errors->first() }}</div>
        @endif

        @php
    $driveFolders = config('arsip_drive.folders', []);
    $mediaParam = request('media');
    $driveKey = ($jenis === 'dokumentasi' && $mediaParam === 'video')
        ? 'video'
        : (($jenis === 'dokumentasi' && $mediaParam === 'foto') ? 'foto' : $jenis);
    $activeDrive = $driveFolders[$driveKey] ?? ($driveFolders['file'] ?? null);
@endphp
<div class="flex flex-wrap items-center gap-2 mb-6">
    @foreach(['foto' => '01 Foto', 'video' => '02 Video', 'file' => '03 File', 'sarana' => '04 Sarana'] as $key => $badge)
        @if(!empty($driveFolders[$key]['url']))
            @php $isCurrent = ($driveKey === $key); @endphp
            <a href="{{ $driveFolders[$key]['url'] }}" target="_blank" rel="noopener noreferrer"
               class="px-3.5 py-2 rounded-xl text-xs font-bold border transition inline-flex items-center gap-1.5 {{ $isCurrent ? 'bg-emerald-900 text-[#F4D06F] border-emerald-900 shadow' : 'bg-white text-slate-700 border-slate-200 hover:bg-emerald-50' }}">
                <span>📁 {{ $badge }}</span>
            </a>
        @endif
    @endforeach
    @if(!empty($activeDrive['url']))
        <a href="{{ $activeDrive['url'] }}" target="_blank" rel="noopener noreferrer"
           class="ml-auto px-4 py-2 rounded-xl text-xs font-bold bg-amber-50 text-amber-900 border border-amber-200 hover:bg-amber-100 transition inline-flex items-center gap-1.5">
            <span>Buka {{ $activeDrive['label'] }} ↗</span>
        </a>
    @endif
</div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-600">
                    <tr>
                        <th class="px-6 py-3.5 font-semibold">Nama Arsip</th>
                        @if($jenis === 'sarana')
                            <th class="px-6 py-3.5 font-semibold">Kelas</th>
                        @endif
                        <th class="px-6 py-3.5 font-semibold">Tanggal</th>
                        <th class="px-6 py-3.5 font-semibold">Jumlah File</th>
                        <th class="px-6 py-3.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @php
    if (request('media') && isset($arsips)) {
        $mediaFilter = request('media');
        $imgExts = ['jpg','jpeg','png','webp','gif'];
        $vidExts = ['mp4','mov','avi','mkv','webm'];
        $arsips = $arsips->filter(function($a) use ($mediaFilter, $imgExts, $vidExts) {
            if (!isset($a->files) || count($a->files) === 0) return false;
            foreach ($a->files as $ff) {
                $ext = strtolower(pathinfo($ff->path_file ?? '', PATHINFO_EXTENSION));
                $tipe = strtolower($ff->tipe_file ?? '');
                if ($mediaFilter === 'foto' && (in_array($ext, $imgExts) || str_starts_with($tipe, 'image'))) return true;
                if ($mediaFilter === 'video' && (in_array($ext, $vidExts) || str_starts_with($tipe, 'video'))) return true;
            }
            return false;
        });
    }
@endphp
@if(str_contains(strtolower(request()->fullUrl()), 'dokumentasi') || (isset($jenis) && str_contains(strtolower($jenis), 'dokumentasi')))
<div id="dok-filter-tabs" class="flex flex-wrap items-center gap-2 mb-5">
    <a href="{{ request()->fullUrlWithQuery(['media' => null]) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition {{ !request('media') ? 'bg-[#0B4D2B] text-white shadow' : 'bg-white text-gray-600 border border-gray-200 hover:bg-emerald-50' }}">
        Semua Dokumentasi
    </a>
    <a href="{{ request()->fullUrlWithQuery(['media' => 'foto']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition {{ request('media') === 'foto' ? 'bg-[#0B4D2B] text-white shadow' : 'bg-white text-gray-600 border border-gray-200 hover:bg-emerald-50' }}">
        📷 Foto
    </a>
    <a href="{{ request()->fullUrlWithQuery(['media' => 'video']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition {{ request('media') === 'video' ? 'bg-[#0B4D2B] text-white shadow' : 'bg-white text-gray-600 border border-gray-200 hover:bg-emerald-50' }}">
        🎥 Video
    </a>
</div>
@endif
@forelse($arsips as $item)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4 font-semibold text-slate-800">
                                {{ $item->nama_arsip }}
                                @php $kat = $item->files->groupBy(fn($f) => $f->kategori_media)->map->count(); @endphp
                                <div class="flex flex-wrap gap-1 mt-1">
                                    @if($kat->get('foto'))<span class="px-2 py-0.5 rounded-full bg-sky-50 text-sky-700 border border-sky-200 text-[11px] font-bold">📷 {{ $kat['foto'] }} Foto</span>@endif
                                    @if($kat->get('video'))<span class="px-2 py-0.5 rounded-full bg-purple-50 text-purple-700 border border-purple-200 text-[11px] font-bold">🎥 {{ $kat['video'] }} Video</span>@endif
                                    @if($kat->get('dokumen'))<span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-[11px] font-bold">📄 {{ $kat['dokumen'] }} Dokumen</span>@endif
                                    @if($item->kategori_kirim)<span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 border border-slate-200 text-[11px] font-bold">🏷 {{ $item->kategori_kirim }}</span>@endif
                                    @if($item->sumber === 'portal-guru')<span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 text-[11px] font-bold">Portal Guru{{ $item->nama_guru ? ' · ' . $item->nama_guru : '' }}</span>@endif
                                </div>
                                @if($item->keterangan)
                                    <p class="text-xs font-normal text-slate-500 mt-0.5">{{ $item->keterangan }}</p>
                                @endif
                            </td>
                            @if($jenis === 'sarana')
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-xs font-bold">Kelas {{ $item->kelas }}</span>
                                </td>
                            @endif
                            <td class="px-6 py-4 text-slate-600">{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                            <td class="px-6 py-4"><span class="px-2.5 py-1 rounded-full bg-emerald-50 text-[#0B4D2B] text-xs font-semibold">{{ $item->files_count }} file</span></td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('arsip.show', $item) }}" class="px-3 py-1.5 rounded-lg bg-[#D4AF37]/20 text-[#08381F] font-semibold text-xs hover:bg-[#D4AF37]/40">Lihat</a>
                                <button type="button"
                                    onclick="openDeleteModal('{{ route('arsip.destroy', $item) }}', '{{ addslashes($item->nama_arsip) }}')"
                                    class="px-3 py-1.5 rounded-lg bg-red-50 text-red-700 font-semibold text-xs hover:bg-red-100 cursor-pointer">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $jenis === 'sarana' ? 5 : 4 }}" class="px-6 py-10 text-center text-slate-400">
                                Belum ada data arsip{{ $jenis === 'sarana' ? ' untuk Kelas ' . $kelas : '' }}. Klik tombol <strong>+ Tambah Arsip</strong> untuk memulai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>

    <!-- Modal Pop-Up Tambah Arsip -->
    <div id="modalTambahArsip" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
        <div class="w-full max-w-xl bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 bg-[#0B4D2B] text-white flex items-center justify-between">
                <h3 class="text-lg font-bold">
                    @if($jenis === 'sarana') Tambah Sarana Pembelajaran (Kelas {{ $kelas }})
                    @else Tambah Arsip {{ ucfirst($jenis) }} @endif
                </h3>
                <button type="button" onclick="closeModal()" class="text-emerald-200 hover:text-white text-2xl leading-none cursor-pointer">×</button>
            </div>

            <form action="{{ route('arsip.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                @csrf
                <input type="hidden" name="jenis" value="{{ $jenis }}">

                @if($jenis === 'sarana')
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Pilih Kelas</label>
                        <select name="kelas" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-[#0B4D2B] outline-none">
                            @foreach($daftarKelas as $k)
                                <option value="{{ $k }}" {{ $kelas === $k ? 'selected' : '' }}>Kelas {{ $k }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                @if($jenis !== 'sarana')
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Kategori</label>
                        <select name="kategori_arsip" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-[#0B4D2B] outline-none">
                            <option value="">— Pilih kategori —</option>
                            @foreach(\App\Support\KategoriArsip::semua() as $namaKat => $jenisKat)
                                @if($jenisKat === $jenis)
                                    <option value="{{ $namaKat }}" @selected(old('kategori_arsip') === $namaKat)>{{ $namaKat }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                @endif

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Arsip</label>
                    <input type="text" name="nama_arsip" value="{{ old('nama_arsip') }}" required placeholder="{{ $jenis === 'sarana' ? 'Contoh: Modul Matematika Semester 1' : 'Contoh: Dokumentasi Wisuda 2026' }}"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-[#0B4D2B] outline-none">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-[#0B4D2B] outline-none">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Keterangan (Opsional)</label>
                    <textarea name="keterangan" rows="3" placeholder="Catatan tambahan..."
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-[#0B4D2B] outline-none">{{ old('keterangan') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Pilih File (Bisa Banyak Sekaligus)</label>
                    <input type="file" name="files[]" multiple required
                        class="block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-emerald-50 file:text-[#0B4D2B] file:font-semibold hover:file:bg-emerald-100 cursor-pointer">
                    <p class="text-xs text-slate-400 mt-1">Mendukung PDF, Word, Excel, PowerPoint, Foto, Video, dll. (maks 50MB per file).</p>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="closeModal()" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 font-semibold text-sm hover:bg-slate-50 cursor-pointer">Batal</button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#0B4D2B] hover:bg-[#08381F] text-white font-bold text-sm shadow cursor-pointer">Simpan Arsip</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Pop-Up Konfirmasi Hapus Modern -->
    <div id="modalHapusArsip" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl border border-slate-200 p-6 text-center">
            <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-red-100 flex items-center justify-center text-red-600">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </div>
            <h3 class="text-xl font-bold text-slate-800">Hapus Arsip?</h3>
            <p class="text-sm text-slate-500 mt-2">
                Anda yakin ingin menghapus arsip <strong id="namaArsipHapus" class="text-slate-800"></strong> beserta seluruh filenya? Tindakan ini tidak dapat dibatalkan.
            </p>
            <form id="formHapusArsip" method="POST" action="" class="mt-6 flex justify-center gap-3">
                @csrf @method('DELETE')
                <button type="button" onclick="closeDeleteModal()" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 font-semibold text-sm hover:bg-slate-50 cursor-pointer">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold text-sm shadow cursor-pointer">Ya, Hapus</button>
            </form>
        </div>
    </div>

    <script>
        function openModal() {
            const modal = document.getElementById('modalTambahArsip');
            modal.classList.remove('hidden'); modal.classList.add('flex');
        }
        function closeModal() {
            const modal = document.getElementById('modalTambahArsip');
            modal.classList.add('hidden'); modal.classList.remove('flex');
        }
        function openDeleteModal(actionUrl, namaArsip) {
            document.getElementById('formHapusArsip').action = actionUrl;
            document.getElementById('namaArsipHapus').textContent = '"' + namaArsip + '"';
            const modal = document.getElementById('modalHapusArsip');
            modal.classList.remove('hidden'); modal.classList.add('flex');
        }
        function closeDeleteModal() {
            const modal = document.getElementById('modalHapusArsip');
            modal.classList.add('hidden'); modal.classList.remove('flex');
        }
        document.getElementById('modalTambahArsip').addEventListener('click', function(e) { if (e.target === this) closeModal(); });
        document.getElementById('modalHapusArsip').addEventListener('click', function(e) { if (e.target === this) closeDeleteModal(); });
        @if($errors->any()) openModal(); @endif
    </script>
</body>
</html>