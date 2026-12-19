<!DOCTYPE html>
<html lang="id" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Arsip - ARSIP DARUSSALAM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
    @include('components.favicon')
</head>
<body class="bg-slate-100 min-h-screen p-8 flex justify-center items-start">
    <div class="w-full max-w-2xl bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-[#0B4D2B]">Tambah Arsip {{ ucfirst($jenis) }}</h2>
            <a href="{{ route('arsip.index', ['jenis' => $jenis]) }}" class="text-sm text-slate-500 hover:underline">← Kembali</a>
        </div>

        @if($errors->any())
            <div class="mb-5 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('arsip.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            <input type="hidden" name="jenis" value="{{ $jenis }}">

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Arsip</label>
                <input type="text" name="nama_arsip" required placeholder="Contoh: Dokumentasi Wisuda 2026" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-[#0B4D2B] outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tanggal</label>
                <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-[#0B4D2B] outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Keterangan (Opsional)</label>
                <textarea name="keterangan" rows="3" placeholder="Catatan tambahan..." class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-[#0B4D2B] outline-none"></textarea>
            </div>

            <div id="media-category-box" class="hidden mb-5">
    <label class="block text-sm font-bold text-[#0B4D2B] mb-2">Kategori Dokumentasi <span class="text-red-500">*</span></label>
    <div class="grid grid-cols-2 gap-3">
        <label class="cursor-pointer">
            <input type="radio" name="media_kategori" value="foto" class="peer hidden" checked onchange="updateFileAccept()">
            <div class="p-3 rounded-xl border-2 border-gray-200 peer-checked:border-[#0B4D2B] peer-checked:bg-emerald-50 text-center font-bold text-sm text-gray-600 peer-checked:text-[#0B4D2B] transition">
                📷 Foto (JPG, PNG, WEBP)
            </div>
        </label>
        <label class="cursor-pointer">
            <input type="radio" name="media_kategori" value="video" class="peer hidden" onchange="updateFileAccept()">
            <div class="p-3 rounded-xl border-2 border-gray-200 peer-checked:border-[#0B4D2B] peer-checked:bg-emerald-50 text-center font-bold text-sm text-gray-600 peer-checked:text-[#0B4D2B] transition">
                🎥 Video (MP4, MOV, MKV)
            </div>
        </label>
    </div>
    <p id="media-accept-hint" class="text-xs text-emerald-700 mt-2 font-medium">Mode saat ini: hanya menerima file gambar (Foto).</p>
</div>
<div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Pilih File (Bisa Banyak Sekaligus)</label>
                <input type="file" name="files[]" multiple required class="block w-full text-sm text-slate-600 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:bg-emerald-50 file:text-[#0B4D2B] file:font-semibold hover:file:bg-emerald-100">
                <p class="text-xs text-slate-400 mt-1">Mendukung Foto, Video, PDF, Word, Excel, PNG, dll. (maks 50MB per file).</p>
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-[#0B4D2B] hover:bg-[#08381F] text-white font-bold text-sm shadow">Simpan Arsip</button>
        </form>
    </div>
<script>
function updateFileAccept() {
    const jenisEl = document.querySelector('[name="jenis"]');
    const box = document.getElementById('media-category-box');
    const fileInput = document.querySelector('input[name="files[]"]');
    const hint = document.getElementById('media-accept-hint');
    if (!box || !fileInput) return;

    const jenisVal = jenisEl ? jenisEl.value.toLowerCase() : '';
    const isDok = jenisVal.includes('dokumentasi') || window.location.href.toLowerCase().includes('dokumentasi');

    if (isDok) {
        box.classList.remove('hidden');
        const checked = document.querySelector('input[name="media_kategori"]:checked');
        const kat = checked ? checked.value : 'foto';
        if (kat === 'video') {
            fileInput.setAttribute('accept', 'video/*,.mp4,.mov,.avi,.mkv,.webm');
            if (hint) hint.textContent = 'Mode saat ini: hanya menerima file Video (MP4, MOV, MKV, dll).';
        } else {
            fileInput.setAttribute('accept', 'image/*,.jpg,.jpeg,.png,.webp,.gif');
            if (hint) hint.textContent = 'Mode saat ini: hanya menerima file Gambar/Foto (JPG, PNG, WEBP, dll).';
        }
    } else {
        box.classList.add('hidden');
        fileInput.removeAttribute('accept');
    }
}
document.addEventListener('DOMContentLoaded', function() {
    const jenisEl = document.querySelector('[name="jenis"]');
    if (jenisEl) jenisEl.addEventListener('change', updateFileAccept);
    updateFileAccept();
});
</script>
</body>
</html>