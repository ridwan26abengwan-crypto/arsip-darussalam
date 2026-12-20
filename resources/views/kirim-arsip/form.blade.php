<!DOCTYPE html>
<html lang="id" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google" content="notranslate">
    <meta name="robots" content="noindex">
    <title>Aplikasi Arsip Madrasah - Portal Guru</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: linear-gradient(#e8f1ee, #f6f9f8 40%); }
        .banner { background: linear-gradient(135deg, #0b5d3b, #12804f 55%, #c9a227 160%); }
        .banner-img { background-size: cover; background-position: center; }
        .card { background: #fff; border: 1px solid #e3ebe8; border-radius: 14px; box-shadow: 0 2px 10px rgba(16,80,55,.06); }
        .field { width: 100%; border: 1px solid #d5e0dc; border-radius: 8px; padding: 8px 12px; font-size: 14px; background: #fff; }
        .field:focus { outline: 2px solid #1f9d6a55; border-color: #1f9d6a; }
        .lbl { font-size: 12px; font-weight: 600; color: #3b4a45; margin-bottom: 4px; display: block; }
        .dz.over { background: #e6f7ee; border-color: #0b8a55; }
    </style>
    @include('components.favicon')
</head>
<body class="min-h-screen">
@php $bannerImg = file_exists(public_path('images/banner-guru.jpg')) ? asset('images/banner-guru.jpg') : null; @endphp

<header class="banner {{ $bannerImg ? 'banner-img' : '' }} relative overflow-hidden" @if($bannerImg) style="background-image:url('{{ $bannerImg }}')" @endif>
    <div class="absolute top-3 right-4 flex gap-2 text-xs z-10">
        <span class="bg-white/90 rounded-full px-3 py-1 font-semibold text-gray-700"><span class="inline-block w-2 h-2 rounded-full bg-green-500 mr-1"></span>Status: Online</span>
        <span class="hidden sm:inline bg-white/90 rounded-full px-3 py-1 font-semibold text-gray-700">Auto-Sync: Admin Dashboard &bull; Google Drive &bull; Spreadsheet</span>
    </div>
    @unless($bannerImg)
    <div class="max-w-6xl mx-auto px-6 py-14 sm:py-20 text-center text-white relative">
        <div class="text-5xl sm:text-6xl absolute left-6 bottom-4 hidden md:block opacity-90">🕌</div>
        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-wide" style="color:#ffe48a;text-shadow:0 3px 0 #064a2e">APLIKASI ARSIP MADRASAH</h1>
        <div class="inline-block mt-2 px-8 py-1 rounded-md text-2xl sm:text-3xl font-extrabold" style="background:#c9a227;color:#123c2a">MIS DARUSSALAM</div>
        <p class="mt-4"><span class="bg-white/90 text-green-900 text-xs sm:text-sm font-bold rounded-full px-4 py-1.5">PORTAL PENGIRIMAN DOKUMENTASI &amp; FILE GURU (AKSES PUBLIK)</span></p>
    </div>
    @else
    <div class="h-44 sm:h-64"></div>
    @endunless
</header>

<main class="max-w-5xl mx-auto px-4 -mt-6 pb-10 relative">
<form method="POST" action="{{ route('kirim-arsip.store') }}" enctype="multipart/form-data" id="kirimForm" class="card p-5 sm:p-6">
    @csrf
    <h2 class="text-center text-xl sm:text-2xl font-extrabold text-gray-900">FORM PENGISIAN ARSIP &amp; DOKUMENTASI GURU</h2>
    <p class="text-center text-sm text-gray-600 mb-5">Silakan lengkapi data kegiatan dan unggah file pendukung. Data otomatis tersimpan di Dashboard Admin, Google Drive, &amp; Google Sheets.</p>

    @if(session('success'))
        <div class="mb-4 rounded-lg bg-green-50 border border-green-300 text-green-800 px-4 py-3 text-sm font-semibold">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="mb-4 rounded-lg bg-red-50 border border-red-300 text-red-800 px-4 py-3 text-sm">
            <ul class="list-disc pl-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif
    @unless($pinAktif)
        <div class="mb-4 rounded-lg bg-yellow-50 border border-yellow-300 text-yellow-800 px-4 py-3 text-sm">Portal belum aktif: variabel <code>GURU_PORTAL_PIN</code> belum diatur.</div>
    @endunless

    <div class="grid md:grid-cols-2 gap-5">
        <div class="space-y-5">
            <section class="card p-4">
                <h3 class="font-bold text-sm text-green-800 mb-3">INFORMASI GURU</h3>
                <label class="lbl">Nama Lengkap Guru (beserta gelar)</label>
                <input class="field mb-3" name="nama_guru" value="{{ old('nama_guru') }}" placeholder="Ust. Ahmad Fauzi, S.Pd." required>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="lbl">Unit / Tingkat</label>
                        <select class="field" name="unit_guru" required>
                            @foreach($units as $u)<option @selected(old('unit_guru') === $u)>{{ $u }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="lbl">Mata Pelajaran / Tugas</label>
                        <input class="field" name="mapel_guru" value="{{ old('mapel_guru') }}" placeholder="Guru Kelas IV-B / PAI" required>
                    </div>
                </div>
            </section>

            <section class="card p-4">
                <h3 class="font-bold text-sm text-green-800 mb-3">DETAIL DOKUMENTASI &amp; KEGIATAN</h3>
                <label class="lbl">Kategori Dokumen / Arsip</label>
                <select class="field mb-3" name="kategori" required>
                    @foreach($kategori as $k)<option @selected(old('kategori') === $k)>{{ $k }}</option>@endforeach
                </select>
                <div class="grid grid-cols-3 gap-3 mb-3">
                    <div class="col-span-2">
                        <label class="lbl">Nama / Judul Kegiatan</label>
                        <input class="field" name="nama_arsip" value="{{ old('nama_arsip') }}" placeholder="Peringatan Hari Besar Islam" required>
                    </div>
                    <div>
                        <label class="lbl">Tanggal Kegiatan</label>
                        <input type="date" class="field" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                    </div>
                </div>
                <label class="lbl">Deskripsi / Catatan Singkat</label>
                <textarea class="field" rows="3" name="keterangan" placeholder="Ringkasan kegiatan...">{{ old('keterangan') }}</textarea>
            </section>
        </div>

        <div class="space-y-5">
            <section class="card p-4">
                <h3 class="font-bold text-sm text-green-800 mb-3">UNGGAH FILE &amp; DOKUMEN</h3>
                <label id="dz" class="dz block cursor-pointer text-center rounded-xl border-2 border-dashed border-green-500 bg-green-50/50 py-8 px-3">
                    <div class="text-4xl text-green-600">☁</div>
                    <div class="font-bold text-sm text-gray-800 mt-1">SERET &amp; LEPAS FILE DI SINI, ATAU KLIK UNTUK MEMILIH</div>
                    <div class="text-xs text-gray-500 mt-1">Mendukung: PDF, JPG, PNG, WEBP, DOCX, XLSX (Maksimal 10 MB per file)</div>
                    <input type="file" id="files" name="files[]" multiple class="hidden" accept=".pdf,.jpg,.jpeg,.png,.webp,.docx,.xlsx">
                </label>
                <ul id="fileList" class="mt-3 space-y-2 text-sm"></ul>
            </section>

            <section class="card p-4">
                <h3 class="font-bold text-sm text-green-800 mb-3">VERIFIKASI KEAMANAN</h3>
                <label class="lbl">PIN Guru (Verifikasi Akses)</label>
                <input type="password" class="field" name="pin" inputmode="numeric" autocomplete="off" placeholder="••••••" required>
                <p class="text-xs text-gray-500 mt-2">*Masukkan PIN khusus guru MIS Darussalam untuk verifikasi pengiriman.</p>
            </section>
        </div>
    </div>

    <button id="btnKirim" type="submit" class="mt-5 w-full rounded-lg py-3 font-bold text-white text-sm sm:text-base" style="background:linear-gradient(#1fa56e,#0f7c4f)">KIRIM DOKUMEN &amp; SIMPAN KE ARSIP</button>
    <p class="text-center text-xs text-gray-500 mt-3">✓ Data otomatis tersimpan di Database Admin &bull; Terunggah ke Google Drive &bull; Tercatat di Google Spreadsheet</p>
</form>
<p class="text-center text-xs text-gray-500 mt-6">&copy; {{ date('Y') }} MIS Darussalam. Semua Hak Cipta Dilindungi. Sistem Integrasi Cloud.</p>
</main>

<script>
(function () {
    const input = document.getElementById('files'), list = document.getElementById('fileList'), dz = document.getElementById('dz');
    const MAX = 10 * 1024 * 1024, OK = /\.(pdf|jpe?g|png|webp|docx|xlsx)$/i;
    let store = new DataTransfer();
    function size(n) { return n > 1048576 ? (n / 1048576).toFixed(1) + ' MB' : Math.ceil(n / 1024) + ' KB'; }
    function render() {
        list.innerHTML = '';
        Array.from(store.files).forEach((f, i) => {
            const li = document.createElement('li');
            li.className = 'flex items-center justify-between rounded-lg border border-green-200 bg-green-50 px-3 py-2';
            const s = document.createElement('span'); s.textContent = f.name + ' (' + size(f.size) + ')';
            const b = document.createElement('button'); b.type = 'button'; b.textContent = '✕'; b.className = 'text-red-600 font-bold ml-2';
            b.onclick = () => { const d = new DataTransfer(); Array.from(store.files).forEach((x, j) => j !== i && d.items.add(x)); store = d; input.files = store.files; render(); };
            li.append(s, b); list.append(li);
        });
    }
    function add(files) {
        Array.from(files).forEach(f => {
            if (!OK.test(f.name)) return alert(f.name + ': format tidak didukung.');
            if (f.size > MAX) return alert(f.name + ': melebihi 10 MB.');
            store.items.add(f);
        });
        input.files = store.files; render();
    }
    input.addEventListener('change', () => { const picked = Array.from(input.files); input.files = store.files; add(picked); });
    ['dragover', 'dragenter'].forEach(e => dz.addEventListener(e, ev => { ev.preventDefault(); dz.classList.add('over'); }));
    ['dragleave', 'drop'].forEach(e => dz.addEventListener(e, ev => { ev.preventDefault(); dz.classList.remove('over'); }));
    dz.addEventListener('drop', ev => add(ev.dataTransfer.files));
    document.getElementById('kirimForm').addEventListener('submit', () => {
        const b = document.getElementById('btnKirim'); b.disabled = true; b.textContent = 'Mengirim... mohon tunggu';
    });
})();
</script>
</body>
</html>
