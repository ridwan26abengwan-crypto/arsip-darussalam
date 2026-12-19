<!DOCTYPE html>
<html lang="id" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google" content="notranslate">
    <title>Login Admin - ARSIP DARUSSALAM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; margin: 0; }
        .login-bg {
            background-image: url("{{ asset('images/login.bg.jpeg') }}");
            background-size: 100% 100%;
            background-attachment: fixed;
            background-position: center top;
            background-repeat: no-repeat;
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .animate-card { animation: fadeUp 0.65s cubic-bezier(0.22, 1, 0.36, 1) both; }
    </style>
    @include('components.favicon')
</head>
<body class="login-bg min-h-screen w-full flex items-center justify-center lg:justify-end px-4 sm:px-12 lg:pr-16 pb-6 pt-6 relative overflow-x-hidden">
    <div class="fixed inset-0 bg-gradient-to-r from-black/5 via-transparent to-black/20 pointer-events-none"></div>

    @php
        $appName = \Illuminate\Support\Facades\Schema::hasTable('settings') ? \App\Models\Setting::getValue('app_name', 'ARSIP DARUSSALAM') : 'ARSIP DARUSSALAM';
    @endphp

    <div class="animate-card relative z-10 w-full max-w-[360px] bg-white/88 backdrop-blur-md rounded-3xl shadow-2xl border border-white/70 p-7">
        <div class="flex flex-col items-center text-center mb-5">
            <div class="w-14 h-14 mb-2 rounded-full bg-white p-1.5 shadow-md border-2 border-[#D4AF37] flex items-center justify-center overflow-hidden">
                <img src="{{ asset('images/logo.png?v=kemenag') }}" alt="Logo {{ $appName }}" class="w-full h-full object-contain">
            </div>
            <span class="inline-block px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-[#0B4D2B] text-[10px] font-bold uppercase tracking-wider mb-1.5">
                Portal Administrator
            </span>
            <h1 class="text-xl sm:text-2xl font-extrabold text-[#0B4D2B] tracking-tight">Login Admin</h1>
            <p class="text-slate-600 text-xs mt-0.5">Masuk untuk mengelola {{ $appName }}</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ url('/login') }}" class="space-y-3.5">
            @csrf

            <div>
                <label for="username" class="block text-xs font-semibold text-slate-700 mb-1">Username / Email</label>
                <div class="relative group">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 group-focus-within:text-[#0B4D2B] transition-colors pointer-events-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                        </svg>
                    </span>
                    <input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus placeholder="Masukkan username atau email"
                        class="w-full pl-9 pr-3 py-2.5 bg-white/95 rounded-xl border border-slate-300 text-slate-800 placeholder-slate-400 text-sm focus:outline-none focus:border-[#0B4D2B] focus:ring-4 focus:ring-emerald-500/20 transition-all duration-200">
                </div>
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">Password</label>
                <div class="relative group">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 group-focus-within:text-[#0B4D2B] transition-colors pointer-events-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                        </svg>
                    </span>
                    <input id="password" type="password" name="password" required placeholder="••••••••••"
                        class="w-full pl-9 pr-9 py-2.5 bg-white/95 rounded-xl border border-slate-300 text-slate-800 placeholder-slate-400 text-sm focus:outline-none focus:border-[#0B4D2B] focus:ring-4 focus:ring-emerald-500/20 transition-all duration-200">
                    <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-[#0B4D2B] transition-colors focus:outline-none cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.364.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between text-xs pt-0.5">
                <label class="flex items-center gap-2 text-slate-700 cursor-pointer select-none">
                    <input type="checkbox" name="remember" class="w-3.5 h-3.5 rounded border-slate-300 text-[#0B4D2B] focus:ring-[#0B4D2B]">
                    <span>Ingat Saya</span>
                </label>
                <a href="#" onclick="alert('Silakan hubungi Administrator MIS Darussalam untuk reset password.'); return false;" class="font-semibold text-[#0B4D2B] hover:text-[#B59226] transition-colors">Lupa Password?</a>
            </div>

            <button type="submit" class="w-full py-2.5 rounded-xl bg-gradient-to-r from-[#0B4D2B] to-[#166E41] hover:from-[#08381F] hover:to-[#0B4D2B] text-white font-bold text-sm shadow-lg shadow-emerald-950/25 hover:shadow-xl hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 cursor-pointer">
                Masuk ke Dashboard →
            </button>
        </form>

        <p class="text-center text-[11px] text-slate-600 mt-4">© 2026 MIS Darussalam • {{ $appName }}</p>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>
