<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Tangan Peduli Backoffice</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex items-center justify-center p-4 relative overflow-hidden">

    <!-- Dekorasi Background Mewah -->
    <div class="absolute inset-0 pointer-events-none opacity-40">
        <div class="absolute -top-40 -left-40 w-[500px] h-[500px] rounded-full bg-emerald-300 blur-3xl opacity-30"></div>
        <div class="absolute -bottom-40 -right-40 w-[500px] h-[500px] rounded-full bg-teal-300 blur-3xl opacity-30"></div>
    </div>

    <!-- Container Card Utama -->
    <div class="relative w-full max-w-md bg-white rounded-[32px] border border-slate-100 shadow-2xl shadow-slate-200/50 p-8 md:p-10 z-10">
        
        <!-- Header & Logo Brand -->
        <div class="text-center mb-8">
            <div class="inline-flex h-12 w-12 rounded-full bg-gradient-to-tr from-emerald-600 to-teal-400 items-center justify-center shadow-lg shadow-emerald-500/20 text-white mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"></path>
                </svg>
            </div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight">Selamat Datang Kembali</h2>
            <p class="text-slate-400 text-sm font-medium mt-1">Masuk ke Dashboard Admin <span class="text-emerald-600 font-bold">TanganPeduli</span></p>
        </div>

        <!-- Session Status / Validasi Error Bawaan Laravel -->
        @if (session('status'))
            <div class="mb-4 font-medium text-sm text-green-600 bg-green-50 p-3 rounded-xl border border-green-200">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 text-red-600 text-sm p-3 rounded-xl">
                <ul class="list-disc pl-4 space-y-1 font-medium">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Login -->
        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <!-- Input Email -->
            <div>
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Alamat Email</label>
                <div class="relative flex items-center">
                    <svg class="w-5 h-5 text-slate-400 absolute left-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"></path>
                    </svg>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com"
                        class="w-full bg-slate-50 border border-slate-200/80 rounded-xl pl-12 pr-4 py-3.5 text-sm text-slate-800 placeholder-slate-400 font-medium focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                </div>
            </div>

            <!-- Input Password -->
            <div>
                <div class="flex justify-between items-center mb-2">
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Kata Sandi</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 transition-colors">Lupa Sandi?</a>
                    @endif
                </div>
                <div class="relative flex items-center">
                    <svg class="w-5 h-5 text-slate-400 absolute left-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"></path>
                    </svg>
                    <input id="password" type="password" name="password" required placeholder="••••••••"
                        class="w-full bg-slate-50 border border-slate-200/80 rounded-xl pl-12 pr-4 py-3.5 text-sm text-slate-800 placeholder-slate-400 font-medium focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                </div>
            </div>

            <!-- Remember Me Checkbox -->
            <div class="flex items-center">
                <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 text-emerald-600 bg-slate-50 border-slate-300 rounded focus:ring-emerald-500 focus:ring-2">
                <label for="remember_me" class="ml-2 text-sm font-semibold text-slate-500 select-none cursor-pointer">Ingat Perangkat Ini</label>
            </div>

            <!-- Tombol Submit Masuk -->
            <div class="pt-2">
                <button type="submit" class="w-full text-center bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-bold py-3.5 px-4 rounded-xl transition-all shadow-lg shadow-emerald-600/20 active:scale-[0.98] cursor-pointer">
                    Masuk Sekarang
                </button>
            </div>
        </form>

        <!-- Link Kembali Ke Halaman Publik -->
        <div class="text-center mt-8 pt-4 border-t border-slate-100">
            <a href="/" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-400 hover:text-slate-600 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"></path></svg>
                Kembali ke Beranda Utama
            </a>
        </div>
    </div>

</body>
</html>