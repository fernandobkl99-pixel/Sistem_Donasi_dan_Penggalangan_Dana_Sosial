<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Donasi - Tangan Peduli</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">

    <div class="max-w-md w-full space-y-8 bg-white p-8 rounded-2xl border border-slate-100 shadow-sm">
        
        <!-- Header Kampanye Terpilih -->
        <div class="text-center">
            <span class="text-xs font-bold text-emerald-600 uppercase tracking-widest">Anda Akan Berdonasi Untuk:</span>
            <h2 class="mt-2 text-xl font-black text-slate-900 leading-snug">
                {{ $kampanye->judul_kampanye ?? 'Program Kebaikan' }}
            </h2>
            <p class="mt-2 text-xs text-slate-500">
                Target: <span class="font-bold text-slate-700">Rp {{ number_format($kampanye->target_dana ?? 0, 0, ',', '.') }}</span>
            </p>
        </div>

        <!-- Form Transaksi -->
        <form class="mt-8 space-y-6" action="{{ route('proses.donasi') }}" method="POST">
            @csrf
            
            <!-- Hidden Input ID Kampanye -->
            <input type="hidden" name="kampanye_id" value="{{ $kampanye->id ?? '' }}">

            <div class="space-y-4">
                <!-- 1. Nama Donatur -->
                <div>
                    <label for="nama_donatur" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nama Lengkap</label>
                    <input id="nama_donatur" name="nama_donatur" type="text" required 
                        class="appearance-none rounded-xl relative block w-full px-4 py-3 border border-slate-200 placeholder-slate-400 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all" 
                        placeholder="Masukkan nama Anda (atau Hamba Allah)">
                </div>

                <!-- 2. Nominal Donasi -->
                <div>
                    <label for="nominal" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nominal Donasi (Rp)</label>
                    <div class="relative">
                        <span class="absolute left-4 top-3.5 text-sm font-bold text-slate-400">Rp</span>
                        <input id="nominal" name="nominal" type="number" min="10000" required 
                            class="appearance-none rounded-xl relative block w-full pl-12 pr-4 py-3 border border-slate-200 placeholder-slate-400 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all" 
                            placeholder="Minimal Rp 10.000">
                    </div>
                </div>

                <!-- 3. Nomor Handphone -->
                <div>
                    <label for="nomor_hp" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nomor WhatsApp / HP</label>
                    <input id="nomor_hp" name="nomor_hp" type="text" required 
                        class="appearance-none rounded-xl relative block w-full px-4 py-3 border border-slate-200 placeholder-slate-400 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all" 
                        placeholder="Contoh: 081234567890">
                </div>

                <!-- 4. Metode Pembayaran -->
                <div>
                    <label for="metode_pembayaran" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Metode Pembayaran</label>
                    <select id="metode_pembayaran" name="metode_pembayaran" required 
                        class="appearance-none rounded-xl relative block w-full px-4 py-3 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all bg-white">
                        <option value="Transfer Bank Mandiri">Transfer Bank Mandiri</option>
                        <option value="Transfer Bank BCA">Transfer Bank BCA</option>
                        <option value="Transfer Bank BRI">Transfer Bank BRI</option>
                        <option value="GOPAY">GOPAY / QRIS</option>
                    </select>
                </div>
            </div>

            <!-- Tombol Kirim Donasi -->
            <div>
                <button type="submit" class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-bold rounded-xl text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition-all shadow-md shadow-emerald-600/10 cursor-pointer">
                    Lanjutkan Pembayaran
                </button>
            </div>
            
            <div class="text-center">
                <a href="{{ route('home') }}" class="text-xs text-slate-400 hover:text-slate-600 font-semibold transition-all">
                    ← Kembali ke Beranda
                </a>
            </div>
        </form>
    </div>

</body>
</html>