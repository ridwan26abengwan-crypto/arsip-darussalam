<!DOCTYPE html>
<html lang="id" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - {{ $appName }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
    @include('components.favicon')
</head>
<body class="bg-[#F4F7F5] min-h-screen flex">
    @include('components.sidebar')

    <main class="flex-1 p-8 overflow-y-auto">
        <div class="max-w-4xl">
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-[#0B4D2B]">Pengaturan Aplikasi & Akun</h2>
                <p class="text-sm text-slate-500">Kelola identitas madrasah, alamat sekolah, logo aplikasi, serta username dan password administrator.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Kartu 1: Pengaturan Aplikasi, Alamat & Logo -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6">
                    <div class="flex items-center gap-3 pb-4 mb-5 border-b border-slate-100">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-[#0B4D2B] flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-800">Identitas, Alamat & Logo</h3>
                            <p class="text-xs text-slate-500">Identitas lembaga & tampilan aplikasi</p>
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('setting.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                        @csrf
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Aplikasi</label>
                            <input type="text" name="app_name" value="{{ old('app_name', $appName) }}" required
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-[#0B4D2B] focus:ring-2 focus:ring-emerald-500/20 outline-none transition">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Alamat Sekolah</label>
                            <textarea name="school_address" rows="3" placeholder="Contoh: Jl. Raya Cilamaya No. 123, Kec. Cilamaya Wetan, Kab. Karawang"
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-[#0B4D2B] focus:ring-2 focus:ring-emerald-500/20 outline-none transition">{{ old('school_address', $schoolAddress) }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Logo Sekolah / Aplikasi</label>
                            <div class="flex items-center gap-4">
                                <div class="w-20 h-20 rounded-xl border-2 border-dashed border-slate-300 bg-slate-50 flex items-center justify-center overflow-hidden shrink-0">
                                    @if($appLogo)
                                        <img src="{{ asset('storage/' . $appLogo) }}" alt="Logo" class="w-full h-full object-contain p-1">
                                    @else
                                        <span class="text-xs text-slate-400">Belum ada</span>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <input type="file" name="app_logo" accept="image/png,image/jpeg,image/webp"
                                        class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:bg-emerald-50 file:text-[#0B4D2B] file:font-semibold hover:file:bg-emerald-100 cursor-pointer">
                                    <p class="text-[11px] text-slate-400 mt-1.5">PNG, JPG, WEBP (maks. 2MB). Disarankan PNG transparan.</p>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="w-full py-2.5 rounded-xl bg-[#0B4D2B] hover:bg-[#08381F] text-white font-bold text-sm shadow-sm hover:-translate-y-0.5 transition-all duration-200 cursor-pointer">
                            Simpan Pengaturan
                        </button>
                    </form>
                </div>

                <!-- Kartu 2: Keamanan Akun (Ubah Username & Password) -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6">
                    <div class="flex items-center gap-3 pb-4 mb-5 border-b border-slate-100">
                        <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-800">Keamanan Akun Admin</h3>
                            <p class="text-xs text-slate-500">Ubah username & password login Anda</p>
                        </div>
                    </div>

                    @if(session('success_account'))
                        <div class="mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">{{ session('success_account') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm font-medium">{{ $errors->first()}}</div>
                    @endif

                    <form action="{{ route('setting.account') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Admin</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-[#0B4D2B] focus:ring-2 focus:ring-emerald-500/20 outline-none transition">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Username Login</label>
                            <input type="text" name="username" value="{{ old('username', $user->username) }}" required
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-[#0B4D2B] focus:ring-2 focus:ring-emerald-500/20 outline-none transition">
                        </div>

                        <div class="pt-2 border-t border-slate-100">
                            <p class="text-[11px] text-slate-400 mb-3">Kosongkan kolom password di bawah ini jika Anda hanya ingin mengubah username.</p>

                            <div class="space-y-3">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Password Lama</label>
                                    <input type="password" name="current_password" placeholder="Masukkan password saat ini"
                                        class="w-full px-4 py-2 rounded-xl border border-slate-300 text-sm focus:border-[#0B4D2B] outline-none transition">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Password Baru</label>
                                    <input type="password" name="new_password" placeholder="Minimal 6 karakter"
                                        class="w-full px-4 py-2 rounded-xl border border-slate-300 text-sm focus:border-[#0B4D2B] outline-none transition">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Password Baru</label>
                                    <input type="password" name="new_password_confirmation" placeholder="Ulangi password baru"
                                        class="w-full px-4 py-2 rounded-xl border border-slate-300 text-sm focus:border-[#0B4D2B] outline-none transition">
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="w-full py-2.5 rounded-xl bg-[#D4AF37] hover:bg-[#c39f2e] text-[#08381F] font-bold text-sm shadow-sm hover:-translate-y-0.5 transition-all duration-200 cursor-pointer">
                            Update Username & Password
                        </button>
                    </form>
                </div>

                <!-- Kartu 3: Pengaturan Halaman Guru -->
                <div id="portal-guru" class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6">
                    <div class="flex items-center gap-3 pb-4 mb-5 border-b border-slate-100">
                        <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-700 flex items-center justify-center text-lg">🧑‍🏫</div>
                        <div>
                            <h3 class="text-base font-bold text-slate-800">Halaman Pengiriman Guru</h3>
                            <p class="text-xs text-slate-500">Atur halaman publik tempat guru mengirim arsip & dokumentasi</p>
                        </div>
                    </div>

                    @if(session('success_portal'))
                        <div class="mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">{{ session('success_portal') }}</div>
                    @endif

                    <div class="mb-5 flex flex-wrap items-center gap-2 p-3 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="text-xs font-semibold text-slate-500">Link untuk guru:</span>
                        <input id="portalUrl" readonly value="{{ $portal['url'] }}" class="flex-1 min-w-[240px] px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-sm">
                        <button type="button" onclick="navigator.clipboard.writeText(document.getElementById('portalUrl').value); this.textContent='Tersalin';" class="px-3 py-1.5 rounded-lg bg-[#0B4D2B] text-white text-xs font-bold cursor-pointer">Salin</button>
                        <a href="{{ $portal['url'] }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded-lg bg-amber-100 text-amber-900 text-xs font-bold">Buka halaman</a>
                    </div>

                    <form action="{{ route('setting.portal') }}" method="POST" class="space-y-4">
                        @csrf
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="portal_aktif" value="1" class="w-5 h-5 accent-emerald-700" {{ $portal['aktif'] ? 'checked' : '' }}>
                            <span class="text-sm font-semibold text-slate-700">Halaman pengiriman guru aktif <span class="font-normal text-slate-500">(matikan untuk menutup sementara)</span></span>
                        </label>
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1">Judul form</label>
                                <input type="text" name="portal_judul" required maxlength="150" value="{{ old('portal_judul', $portal['judul']) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-[#0B4D2B] outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1">Pesan setelah berhasil kirim</label>
                                <input type="text" name="portal_sukses" maxlength="200" value="{{ old('portal_sukses', $portal['sukses']) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-[#0B4D2B] outline-none">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Keterangan di bawah judul</label>
                            <textarea name="portal_subjudul" rows="2" maxlength="400" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-[#0B4D2B] outline-none">{{ old('portal_subjudul', $portal['subjudul']) }}</textarea>
                        </div>
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1">Pilihan Unit / Tingkat <span class="font-normal text-slate-400">(satu per baris)</span></label>
                                <textarea name="portal_unit" rows="5" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-[#0B4D2B] outline-none font-mono text-sm">{{ old('portal_unit', $portal['unit']) }}</textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1">Kategori arsip <span class="font-normal text-slate-400">(satu per baris: Nama | dokumentasi atau file)</span></label>
                                <textarea name="portal_kategori" rows="5" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-[#0B4D2B] outline-none font-mono text-sm">{{ old('portal_kategori', $portal['kategori']) }}</textarea>
                                <p class="text-xs text-slate-400 mt-1">Dipakai juga di form admin. Kosongkan lalu simpan untuk kembali ke daftar bawaan. "dokumentasi" = menu Arsip Dokumentasi, "file" = Arsip File.</p>
                            </div>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#0B4D2B] hover:bg-[#08381F] text-white font-bold text-sm shadow cursor-pointer">Simpan Pengaturan Halaman Guru</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
