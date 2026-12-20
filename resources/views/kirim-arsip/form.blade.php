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
        body { font-family: 'Plus Jakarta Sans', sans-serif; min-height: 100vh;
            background:
              radial-gradient(900px 500px at 8% 35%, rgba(16,185,129,.18), transparent 60%),
              radial-gradient(800px 500px at 95% 45%, rgba(245,184,0,.18), transparent 60%),
              radial-gradient(700px 500px at 50% 100%, rgba(56,189,248,.16), transparent 60%),
              linear-gradient(#e6f4ee, #f7faf6 45%, #eef6f4); }
        .banner { background: linear-gradient(135deg, #0b5d3b, #12804f 55%, #c9a227 160%); }
        .card { background: #fff; border: 1px solid #e3ebe8; border-radius: 16px; box-shadow: 0 2px 10px rgba(16,80,55,.06); }
        .glass { background: rgba(255,255,255,.86); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,.9); border-radius: 22px; box-shadow: 0 20px 50px -18px rgba(8,70,45,.35); }
        .sec { position: relative; overflow: hidden; border-radius: 16px; padding: 18px; border: 1px solid; box-shadow: 0 6px 18px -10px rgba(0,0,0,.18); }
        .sec::before { content: ''; position: absolute; inset: 0 0 auto 0; height: 5px; }
        .sec-guru { background: linear-gradient(160deg, #ecfdf5, #fff 60%); border-color: #a7f3d0; }
        .sec-guru::before { background: linear-gradient(90deg, #059669, #34d399); }
        .sec-detail { background: linear-gradient(160deg, #fffbeb, #fff 60%); border-color: #fde68a; }
        .sec-detail::before { background: linear-gradient(90deg, #d97706, #fbbf24); }
        .sec-upload { background: linear-gradient(160deg, #ecfeff, #fff 60%); border-color: #a5f3fc; }
        .sec-upload::before { background: linear-gradient(90deg, #0891b2, #38bdf8); }
        .sec h3 { display: flex; align-items: center; gap: 10px; font-weight: 800; font-size: 14px; letter-spacing: .02em; margin: 4px 0 14px; color: #14342a; }
        .step { width: 26px; height: 26px; border-radius: 999px; display: inline-flex; align-items: center; justify-content: center; font-size: 13px; color: #fff; box-shadow: 0 4px 10px -3px rgba(0,0,0,.35); }
        .sec-guru .step { background: linear-gradient(135deg, #059669, #34d399); }
        .sec-detail .step { background: linear-gradient(135deg, #d97706, #fbbf24); }
        .sec-upload .step { background: linear-gradient(135deg, #0891b2, #38bdf8); }
        .field { width: 100%; border: 1px solid #d5e0dc; border-radius: 10px; padding: 9px 12px; font-size: 14px; background: rgba(255,255,255,.95); transition: .15s; }
        .field:hover { border-color: #9ccbb8; }
        .sec-guru .field:focus { outline: 3px solid #10b98133; border-color: #10b981; }
        .sec-detail .field:focus { outline: 3px solid #f59e0b33; border-color: #f59e0b; }
        .lbl { font-size: 12px; font-weight: 700; color: #3b4a45; margin-bottom: 4px; display: block; }
        .dz { background: linear-gradient(135deg, #ecfeff, #f0fdf4); transition: .2s; }
        .dz:hover, .dz.over { background: linear-gradient(135deg, #cffafe, #dcfce7); border-color: #0891b2; transform: translateY(-1px); }
        .btn-kirim { background: linear-gradient(135deg, #047857, #10b981 55%, #f5b800 160%); box-shadow: 0 12px 24px -10px rgba(4,120,87,.6); transition: .2s; }
        .btn-kirim:hover { transform: translateY(-2px); box-shadow: 0 16px 28px -10px rgba(4,120,87,.7); filter: brightness(1.05); }
        .btn-kirim:disabled { opacity: .7; cursor: wait; transform: none; }
        .judul { background: linear-gradient(90deg, #065f46, #059669 50%, #b45309); -webkit-background-clip: text; background-clip: text; color: transparent; }
    </style>
    @include('components.favicon')
</head>
<body class="min-h-screen">
@php $bannerImg = file_exists(public_path('images/banner-guru.jpg')) ? asset('images/banner-guru.jpg') : null; @endphp

<header class="relative">
    @if($bannerImg)
        <img src="{{ $bannerImg }}" alt="Aplikasi Arsip Madrasah MIS Darussalam - Portal Pengiriman Dokumentasi &amp; File Guru"
             class="block w-full aspect-[16/9] max-h-[520px] object-cover" style="object-position:center 30%">
        <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-[#e8f1ee] to-transparent pointer-events-none"></div>
    @else
    <div class="banner relative overflow-hidden">
    <div class="absolute top-3 right-4 flex gap-2 text-xs z-10">
        <span class="bg-white/90 rounded-full px-3 py-1 font-semibold text-gray-700"><span class="inline-block w-2 h-2 rounded-full bg-green-500 mr-1"></span>Status: Online</span>
        <span class="hidden sm:inline bg-white/90 rounded-full px-3 py-1 font-semibold text-gray-700">Auto-Sync: Admin Dashboard &bull; Google Drive &bull; Spreadsheet</span>
    </div>
    <div class="max-w-6xl mx-auto px-6 py-14 sm:py-20 text-center text-white relative">
        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-wide" style="color:#ffe48a;text-shadow:0 3px 0 #064a2e">APLIKASI ARSIP MADRASAH</h1>
        <div class="inline-block mt-2 px-8 py-1 rounded-md text-2xl sm:text-3xl font-extrabold" style="background:#c9a227;color:#123c2a">MIS DARUSSALAM</div>
        <p class="mt-4"><span class="bg-white/90 text-green-900 text-xs sm:text-sm font-bold rounded-full px-4 py-1.5">PORTAL PENGIRIMAN DOKUMENTASI &amp; FILE GURU (AKSES PUBLIK)</span></p>
    </div>
    </div>
    @endif
</header>

<main class="max-w-5xl mx-auto px-4 -mt-10 sm:-mt-14 pb-10 relative">
<form method="POST" action="{{ route('kirim-arsip.store') }}" enctype="multipart/form-data" id="kirimForm" class="glass p-5 sm:p-8">
    @csrf
    <h2 class="text-center text-xl sm:text-2xl font-extrabold judul">{{ $judul }}</h2>
    <p class="text-center text-sm text-gray-600 mb-5">{{ $subjudul }}</p>

    @if(session('success'))
        <div class="mb-4 rounded-lg bg-green-50 border border-green-300 text-green-800 px-4 py-3 text-sm font-semibold">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="mb-4 rounded-lg bg-red-50 border border-red-300 text-red-800 px-4 py-3 text-sm">
            <ul class="list-disc pl-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="grid md:grid-cols-2 gap-5 items-start">
        <div class="space-y-5">
            <section class="sec sec-guru">
                <h3><span class="step">1</span>INFORMASI GURU</h3>
                <label class="lbl">Nama Lengkap Guru (beserta gelar)</label>
                <input class="field mb-3" name="nama_guru" value="{{ old('nama_guru') }}" placeholder="Ust. Ahmad Fauzi, S.Pd." required>
                <div class="grid grid-cols-1 gap-3">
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

            <section class="sec sec-detail">
                <h3><span class="step">2</span>DETAIL DOKUMENTASI &amp; KEGIATAN</h3>
                <label class="lbl">Kategori Dokumen / Arsip</label>
                <select class="field mb-3" name="kategori" required>
                    @foreach($kategori as $k)<option @selected(old('kategori') === $k)>{{ $k }}</option>@endforeach
                </select>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-3">
                    <div class="sm:col-span-2">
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
            <section class="sec sec-upload">
                <h3><span class="step">3</span>UNGGAH FILE &amp; DOKUMEN</h3>
                <label id="dz" class="dz block cursor-pointer text-center rounded-xl border-2 border-dashed border-cyan-500 py-16 px-3">
                    <svg class="mx-auto w-12 h-12 text-cyan-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 18a4 4 0 01-.5-7.97A5.5 5.5 0 0117 8.5a4.5 4.5 0 01.5 9H7zm5-4v-5m0 0l-2 2m2-2l2 2"/></svg>
                    <div class="font-bold text-sm text-gray-800 mt-1">SERET &amp; LEPAS FILE DI SINI, ATAU KLIK UNTUK MEMILIH</div>
                    <div id="dzHint" class="text-xs text-gray-500 mt-1"></div>
                    <input type="file" id="files" name="files[]" multiple class="hidden" accept="">
                </label>
                <ul id="fileList" class="mt-3 space-y-2 text-sm"></ul>
            </section>

        </div>
    </div>

    <button id="btnKirim" type="submit" class="btn-kirim mt-6 w-full rounded-xl py-3.5 font-extrabold text-white text-sm sm:text-base tracking-wide cursor-pointer">KIRIM DOKUMEN &amp; SIMPAN KE ARSIP</button>
    <p class="text-center text-xs text-gray-500 mt-3">✓ Data otomatis tersimpan di Database Admin &bull; Terunggah ke Google Drive &bull; Tercatat di Google Spreadsheet</p>
</form>
<p class="text-center text-xs text-gray-500 mt-6">&copy; {{ date('Y') }} MIS Darussalam. Semua Hak Cipta Dilindungi. Sistem Integrasi Cloud.</p>
</main>

<script>
(function () {
    const input = document.getElementById('files'), list = document.getElementById('fileList'), dz = document.getElementById('dz');
    const MAX = 10 * 1024 * 1024;
    const JENIS = @json($kategoriJenis);
    const MODE = {
        dokumentasi: { re: /\.(jpe?g|png|webp)$/i, accept: '.jpg,.jpeg,.png,.webp', hint: 'Mendukung: JPG, JPEG, PNG, WEBP' },
        file: { re: /\.(pdf|docx?|xlsx?|zip)$/i, accept: '.pdf,.doc,.docx,.xls,.xlsx,.zip', hint: 'Mendukung: PDF, Word (DOC/DOCX), Excel (XLS/XLSX), ZIP' }
    };
    const sel = document.querySelector('select[name=kategori]');
    let mode = MODE.file, OK = mode.re;
    let store = new DataTransfer();
    function applyMode() {
        mode = MODE[JENIS[sel.value] === 'dokumentasi' ? 'dokumentasi' : 'file'];
        OK = mode.re;
        input.accept = mode.accept;
        document.getElementById('dzHint').textContent = mode.hint + ' (Maksimal 10 MB per file)';
        // buang file yang tidak cocok dengan kategori baru
        const d = new DataTransfer(); let dropped = 0;
        Array.from(store.files).forEach(f => OK.test(f.name) ? d.items.add(f) : dropped++);
        store = d; input.files = store.files; render();
        if (dropped) alert(dropped + ' file dihapus dari daftar karena tidak sesuai kategori yang dipilih.');
    }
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
    sel.addEventListener('change', applyMode);
    applyMode();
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
