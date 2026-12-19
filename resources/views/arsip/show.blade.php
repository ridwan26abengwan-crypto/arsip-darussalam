@php
    $appName = \Illuminate\Support\Facades\Schema::hasTable('settings') ? \App\Models\Setting::getValue('app_name', 'ARSIP DARUSSALAM') : 'ARSIP DARUSSALAM';
    $fileItems = $arsip->files ?? collect();
@endphp
<!DOCTYPE html>
<html lang="id" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $arsip->nama_arsip }} - {{ $appName }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
    @include('components.favicon')
</head>
<body class="bg-[#F4F7F5] min-h-screen flex">
    @include('components.sidebar')

    <main class="flex-1 p-6 sm:p-8 overflow-y-auto">
        <!-- Header Banner Emerald/Gold -->
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#0B4D2B] via-[#0F6337] to-[#177846] text-white p-6 sm:p-8 shadow-xl shadow-emerald-950/15 mb-6">
            <div class="absolute -right-12 -top-12 w-56 h-56 rounded-full bg-[#E8C872]/20 blur-2xl pointer-events-none"></div>
            <div class="relative z-10 flex flex-wrap items-start justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-3">
                        <span class="inline-block px-3 py-1 rounded-full bg-white/15 border border-white/20 text-[#F4D06F] text-xs font-bold uppercase">
                            {{ $arsip->jenis ?? 'Arsip' }}
                        </span>
                        <span class="inline-block px-3 py-1 rounded-full bg-black/20 text-emerald-100 text-xs font-semibold">
                            {{ \Carbon\Carbon::parse($arsip->tanggal ?? $arsip->created_at)->format('d M Y') }} • {{ count($fileItems) }} File
                        </span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">{{ $arsip->nama_arsip }}</h1>
                    @if(!empty($arsip->keterangan))
                        <p class="text-emerald-100/90 text-sm mt-2 max-w-3xl leading-relaxed">
                            {{ $arsip->keterangan }}
                        </p>
                    @endif
                </div>
                <a href="{{ url()->previous() }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#D4AF37] hover:bg-[#E8C872] text-[#08381F] font-bold text-sm shadow-lg hover:-translate-y-0.5 transition-all duration-200 shrink-0">
                    ← Kembali
                </a>
            </div>
        </div>

        <!-- Daftar File / Galeri Preview -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-emerald-900/5">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-6 pb-4 border-b border-gray-100">
                <h2 class="text-lg font-bold text-[#0B4D2B]">Lampiran & Isi File</h2>
                <span class="text-xs font-semibold text-gray-500">Klik foto atau PDF untuk melihat ukuran penuh</span>
            </div>

            @if(count($fileItems) > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($fileItems as $f)
                        @php
                            $path = $f->path_file ?? '';
                            $name = $f->nama_file ?? basename($path);
                            $url = asset('storage/' . ltrim($path, '/'));
                            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                            $tipe = strtolower($f->tipe_file ?? '');

                            $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']) || str_starts_with($tipe, 'image');
                            $isVideo = in_array($ext, ['mp4', 'mov', 'avi', 'mkv', 'webm']) || str_starts_with($tipe, 'video');
                            $isPdf   = ($ext === 'pdf') || str_contains($tipe, 'pdf');
                        @endphp
                        <div class="group rounded-2xl border border-gray-200 overflow-hidden bg-gray-50/50 hover:shadow-lg hover:border-emerald-300 transition-all duration-200 flex flex-col">
                            @if($isImage)
                                <div class="relative aspect-video bg-gray-200 overflow-hidden cursor-pointer" onclick="openLightbox('image', '{{ $url }}', '{{ addslashes($name) }}')">
                                    <img src="{{ $url }}" alt="{{ $name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/30 flex items-center justify-center transition-colors duration-200">
                                        <span class="opacity-0 group-hover:opacity-100 px-3 py-1.5 rounded-full bg-white/90 text-[#0B4D2B] text-xs font-bold shadow">
                                            🔍 Perbesar
                                        </span>
                                    </div>
                                </div>
                            @elseif($isVideo)
                                <div class="relative aspect-video bg-black overflow-hidden">
                                    <video src="{{ $url }}" controls class="w-full h-full object-contain"></video>
                                </div>
                            @elseif($isPdf)
                                <div class="relative aspect-video bg-gray-100 overflow-hidden cursor-pointer" onclick="openLightbox('pdf', '{{ $url }}', '{{ addslashes($name) }}')">
                                    <iframe src="{{ $url }}#toolbar=0&navpanes=0&scrollbar=0" class="w-full h-full pointer-events-none border-0"></iframe>
                                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/30 flex items-center justify-center transition-colors duration-200">
                                        <span class="opacity-0 group-hover:opacity-100 px-3 py-1.5 rounded-full bg-white/95 text-[#0B4D2B] text-xs font-bold shadow">
                                            📄 Lihat PDF Penuh
                                        </span>
                                    </div>
                                </div>
                            @else
                                <div class="aspect-video bg-emerald-50 flex flex-col items-center justify-center p-4 text-center">
                                    <span class="text-4xl mb-2">📄</span>
                                    <span class="text-xs font-bold uppercase px-2.5 py-1 rounded-md bg-emerald-100 text-[#0B4D2B]">{{ $ext ?: 'FILE' }}</span>
                                    <p class="text-[11px] text-gray-500 mt-2">Preview tidak tersedia untuk format ini</p>
                                </div>
                            @endif

                            <div class="p-4 flex flex-col gap-3 bg-white mt-auto">
                                <p class="text-sm font-medium text-gray-700 truncate" title="{{ $name }}">{{ $name }}</p>
                                <div class="flex items-center gap-2">
                                    @if($isPdf)
                                        <button type="button" onclick="openLightbox('pdf', '{{ $url }}', '{{ addslashes($name) }}')" class="flex-1 text-center px-3 py-2 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-[#0B4D2B] text-xs font-bold transition">
                                            Lihat Isi
                                        </button>
                                    @endif
                                    <a href="{{ $url }}" download="{{ $name }}" class="flex-1 text-center px-3 py-2 rounded-lg bg-[#0B4D2B] hover:bg-[#0F6337] text-white text-xs font-bold transition">
                                        Unduh
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12 text-gray-400">
                    <p class="text-sm font-medium">Tidak ada file lampiran pada arsip ini.</p>
                </div>
            @endif
        </div>
    </main>

    <!-- Modal Lightbox (Perbesar Gambar & PDF) -->
    <div id="lightbox" class="fixed inset-0 z-50 hidden bg-black/85 backdrop-blur-sm flex items-center justify-center p-4" onclick="closeLightbox()">
        <button onclick="closeLightbox()" class="absolute top-4 right-5 w-10 h-10 rounded-full bg-white/15 hover:bg-white/30 text-white text-xl font-bold flex items-center justify-center transition z-50">✕</button>
        <div class="max-w-6xl w-full flex flex-col items-center" onclick="event.stopPropagation()">
            <img id="lightbox-img" src="" alt="" class="hidden max-h-[82vh] w-auto rounded-xl shadow-2xl border border-white/10">
            <iframe id="lightbox-pdf" src="" class="hidden w-full h-[82vh] rounded-xl shadow-2xl bg-white border border-white/10"></iframe>
            <div class="mt-4 flex items-center gap-4">
                <p id="lightbox-caption" class="text-white text-sm font-medium truncate max-w-md"></p>
                <a id="lightbox-download" href="" download class="px-4 py-1.5 rounded-lg bg-[#D4AF37] hover:bg-[#E8C872] text-[#08381F] text-xs font-bold transition shrink-0">
                    Unduh File
                </a>
            </div>
        </div>
    </div>

    <script>
        function openLightbox(type, url, caption) {
            const img = document.getElementById('lightbox-img');
            const pdf = document.getElementById('lightbox-pdf');

            if (type === 'pdf') {
                img.classList.add('hidden');
                img.src = '';
                pdf.classList.remove('hidden');
                pdf.src = url;
            } else {
                pdf.classList.add('hidden');
                pdf.src = '';
                img.classList.remove('hidden');
                img.src = url;
            }

            document.getElementById('lightbox-caption').textContent = caption;
            document.getElementById('lightbox-download').href = url;
            document.getElementById('lightbox-download').download = caption;
            document.getElementById('lightbox').classList.remove('hidden');
        }
        function closeLightbox() {
            document.getElementById('lightbox').classList.add('hidden');
            document.getElementById('lightbox-pdf').src = '';
            document.getElementById('lightbox-img').src = '';
        }
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeLightbox();
        });
    </script>
</body>
</html>