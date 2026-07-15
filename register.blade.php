<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Tangan Peduli</title>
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
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m10.5-2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"></path>
                </svg>
            </div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight">Buat Akun Baru</h2>
            <p class="text-slate-400 text-sm font-medium mt-1">Bergabunglah dengan gerakan kebaikan <span class="text-emerald-600 font-bold">TanganPeduli</span></p>
        </div>

        <!-- Validasi Error Bawaan Laravel -->
        @if ($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 text-red-600 text-sm p-3 rounded-xl">
                <ul class="list-disc pl-4 space-y-1 font-medium">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Register -->
        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <!-- Input Nama Lengkap -->
            <div>
                <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nama Lengkap</label>
                <div class="relative flex items-center">
                    <svg class="w-5 h-5 text-slate-400 absolute left-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"></path>
                    </svg>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Masukkan nama lengkap Anda"
                        class="w-full bg-slate-50 border border-slate-200/80 rounded-xl pl-12 pr-4 py-3 text-sm text-slate-800 placeholder-slate-400 font-medium focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                </div>
            </div>

            <!-- Input Email -->
            <div>
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Alamat Email</label>
                <div class="relative flex items-center">
                    <svg class="w-5 h-5 text-slate-400 absolute left-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"></path>
                    </svg>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com"
                        class="w-full bg-slate-50 border border-slate-200/80 rounded-xl pl-12 pr-4 py-3 text-sm text-slate-800 placeholder-slate-400 font-medium focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                </div>
            </div>

            <!-- Input Password -->
            <div>
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Kata Sandi</label>
                <div class="relative flex items-center">
                    <svg class="w-5 h-5 text-slate-400 absolute left-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"></path>
                    </svg>
                    <input id="password" type="password" name="password" required placeholder="Minimal 8 karakter"
                        class="w-full bg-slate-50 border border-slate-200/80 rounded-xl pl-12 pr-4 py-3 text-sm text-slate-800 placeholder-slate-400 font-medium focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                </div>
            </div>

            <!-- Input Konfirmasi Password -->
            <div>
                <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Konfirmasi Kata Sandi</label>
                <div class="relative flex items-center">
                    <svg class="w-5 h-5 text-slate-400 absolute left-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z"></path>
                    </svg>
                    <input id="password_confirmation" type="password" name="password_confirmation" required placeholder="Ulangi kata sandi"
                        class="w-full bg-slate-50 border border-slate-200/80 rounded-xl pl-12 pr-4 py-3 text-sm text-slate-800 placeholder-slate-400 font-medium focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                </div>
            </div>

            <!-- Tombol Submit Daftar -->
            <div class="pt-4">
                <button type="submit" class="w-full text-center bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-bold py-3.5 px-4 rounded-xl transition-all shadow-lg shadow-emerald-600/20 active:scale-[0.98] cursor-pointer">
                    Daftar Sekarang
                </button>
            </div>
        </form>

        <!-- Navigasi ke Halaman Login -->
        <div class="text-center mt-8 pt-4 border-t border-slate-100">
            <p class="text-xs font-semibold text-slate-400">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="text-emerald-600 hover:text-emerald-700 font-bold transition-colors ml-1">Masuk di sini</a>
            </p>
        </div>
    </div>

</body>
</html>