<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donasi Berhasil - Tangan Peduli</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center py-12 px-4">

    <div class="max-w-md w-full text-center bg-white p-8 rounded-2xl border border-slate-100 shadow-sm space-y-6">
        
        <!-- Icon Sukses Semacam Centang Hijau -->
        <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-emerald-50 border border-emerald-100 shadow-sm shadow-emerald-500/10">
            <svg class="h-8 w-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>

        <div>
            <h2 class="text-2xl font-black text-slate-900">Terima Kasih, Orang Baik!</h2>
            <p class="mt-2 text-sm text-slate-500 px-2">
                Niat tulus Anda telah tercatat di sistem kami. Silakan selesaikan pembayaran agar donasi dapat diverifikasi oleh admin.
            </p>
        </div>

        <!-- Detail Instruksi Transfer -->
        <div class="bg-slate-50 rounded-xl p-5 border border-slate-100 text-left space-y-3">
            <div class="flex justify-between items-center pb-2 border-b border-slate-200/60">
                <span class="text-xs font-bold text-slate-400 uppercase">Metode</span>
                <span class="text-sm font-bold text-slate-800">{{ session('metode') ?? 'Transfer Bank' }}</span>
            </div>
            
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase block mb-1">Nomor Rekening Tujuan</span>
                <span class="text-base font-black text-emerald-600 tracking-wide block">123-45678-9012 (A.N Tangan Peduli)</span>
            </div>

            <div class="pt-2 border-t border-slate-200/60 flex justify-between items-center">
                <span class="text-xs font-bold text-slate-400 uppercase">Jumlah Transfer</span>
                <span class="text-base font-black text-slate-900">Rp {{ number_format(session('nominal') ?? 50000, 0, ',', '.') }}</span>
            </div>
        </div>

        <p class="text-[11px] text-amber-600 bg-amber-50 border border-amber-100 rounded-lg p-3 font-medium">
            ⚠️ Status donasi Anda saat ini adalah <strong>Pending</strong>. Uang yang ditransfer akan otomatis memperbarui progress dana kampanye setelah dikonfirmasi oleh Admin Backoffice.
        </p>

        <div>
            <a href="{{ route('home') }}" class="inline-flex w-full justify-center py-3 px-4 text-sm font-bold rounded-xl text-white bg-slate-900 hover:bg-slate-800 transition-all shadow-sm cursor-pointer">
                Kembali ke Beranda
            </a>
        </div>
    </div>

</body>
</html>