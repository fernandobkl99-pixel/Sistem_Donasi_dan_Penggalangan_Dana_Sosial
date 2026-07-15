<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tangan Peduli - Wujudkan Kepedulianmu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        /* Kustomisasi scrollbar agar lebih estetik */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col">

    <!-- Navbar Premium -->
    <nav class="sticky top-0 z-50 bg-white/90 backdrop-blur-lg border-b border-slate-200/50 shadow-sm transition-all">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <div class="flex items-center gap-3 cursor-pointer" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">
                <div class="h-10 w-10 rounded-full bg-gradient-to-tr from-emerald-600 to-teal-400 flex items-center justify-center shadow-lg shadow-emerald-500/30 text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"></path></svg>
                </div>
                <span class="text-xl font-extrabold tracking-tight text-slate-900">Tangan<span class="text-emerald-600">Peduli</span></span>
            </div>
            <a href="/backoffice/kampanye" class="inline-flex items-center gap-2 text-sm font-bold text-slate-600 hover:text-emerald-600 bg-slate-100/80 hover:bg-emerald-50 px-5 py-2.5 rounded-full transition-all border border-transparent hover:border-emerald-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"></path></svg>
                Ruang Admin
            </a>
        </div>
    </nav>

    <!-- Hero Section Berdimensi -->
    <header class="relative overflow-hidden bg-white border-b border-slate-200/50">
        <!-- Dekorasi Background -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full max-w-7xl pointer-events-none opacity-30">
            <div class="absolute -top-24 -left-24 w-96 h-96 rounded-full bg-emerald-400 blur-3xl opacity-20"></div>
            <div class="absolute top-24 -right-24 w-96 h-96 rounded-full bg-teal-400 blur-3xl opacity-20"></div>
        </div>

        <div class="relative max-w-4xl mx-auto text-center px-6 pt-24 pb-20">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-bold bg-white text-emerald-700 border border-slate-200 shadow-sm mb-6">
                <span class="relative flex h-2 w-2">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                </span>
                Sistem Transparan & Terverifikasi Oracle XE
            </div>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-slate-900 tracking-tight leading-[1.1] mb-6">
                Kebaikan Kecil Anda,<br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-teal-500">Harapan Besar Mereka.</span>
            </h1>
            <p class="text-base md:text-lg text-slate-500 max-w-2xl mx-auto font-medium leading-relaxed">
                Platform penggalangan dana terpercaya. Salurkan donasi Anda hari ini dan jadilah alasan seseorang tersenyum esok hari.
            </p>
        </div>
    </header>

    <!-- Kumpulan Gambar Dummy Berkualitas Tinggi (Unsplash) -->
    @php
        $dummyImages = [
            'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1593113589914-07599c10e15f?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1578357078586-491adf1aa5ba?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1559027615-cd4628902d4a?auto=format&fit=crop&w=800&q=80'
        ];
    @endphp
    
    <!-- Search Bar Section -->
    <section class="max-w-3xl mx-auto px-4 -mt-8 relative z-10 mb-12">
        <form action="{{ route('home') }}" method="GET" class="flex gap-2 p-2 bg-white rounded-2xl border border-slate-200/80 shadow-xl shadow-slate-200/40">
            <div class="flex-grow relative flex items-center">
                <svg class="w-5 h-5 text-slate-400 absolute left-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari program kebaikan" 
                    class="w-full bg-transparent pl-12 pr-4 py-3 text-sm text-slate-800 placeholder-slate-400 font-medium focus:outline-none">
                
                @if(!empty($search))
                    <a href="{{ route('home') }}" class="text-xs text-slate-400 hover:text-slate-600 font-bold mr-2">
                        Hapus Filter
                    </a>
                @endif
            </div>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm px-6 py-3 rounded-xl transition-all shadow-md shadow-emerald-600/10 cursor-pointer">
                Cari
            </button>
        </form>
    </section>

    <!-- Main Content Area -->
    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 w-full">
        <div class="flex items-end justify-between mb-10">
            <div>
                <h2 class="text-2xl md:text-3xl font-black text-slate-900 tracking-tight">Sedang Membutuhkan Bantuan</h2>
                <p class="text-slate-500 text-sm mt-1">Pilih program kebaikan yang ingin Anda dukung hari ini.</p>
            </div>
            <div class="hidden md:block">
                <span class="text-sm font-bold text-slate-500 bg-white border border-slate-200 px-4 py-2 rounded-xl shadow-sm">Total: <span class="text-emerald-600">{{ count($kampanyes) }} Program</span></span>
            </div>
        </div>

        <!-- Grid Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($kampanyes as $kampanye)
                @php
                    $target = $kampanye->target_dana ?? 0;
                    $terkumpul = $kampanye->dana_terkumpul ?? 0;
                    $persen = $target > 0 ? min(($terkumpul / $target) * 100, 100) : 0;
                    // Pilih gambar secara acak berdasarkan urutan loop
                    $image = $dummyImages[$loop->index % count($dummyImages)];
                @endphp
                
                <!-- Kartu Donasi Premium -->
                <div class="group flex flex-col bg-white rounded-[24px] shadow-sm hover:shadow-2xl hover:shadow-emerald-900/5 hover:-translate-y-2 transition-all duration-300 border border-slate-100 overflow-hidden">
                    
                    <!-- Area Gambar -->
                    <div class="relative h-56 overflow-hidden bg-slate-200">
                        <!-- Lencana Kategori melayang di atas gambar -->
                        <div class="absolute top-4 left-4 z-10">
                            <span class="bg-white/90 backdrop-blur-md text-emerald-700 text-[10px] font-black uppercase tracking-wider px-3 py-1.5 rounded-full shadow-sm">
                                {{ $kampanye->kategori ?? 'Kemanusiaan' }}
                            </span>
                        </div>
                        <!-- Lencana Sisa Waktu -->
                        @if(isset($kampanye->batas_waktu))
                        <div class="absolute top-4 right-4 z-10">
                            <span class="bg-black/50 backdrop-blur-md text-white text-[11px] font-semibold px-3 py-1.5 rounded-full shadow-sm flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                {{ \Carbon\Carbon::parse($kampanye->batas_waktu)->diffForHumans() }}
                            </span>
                        </div>
                        @endif
                        
                        <!-- Gambar dengan efek zoom in saat dihover -->
                        <img src="{{ $image }}" alt="{{ $kampanye->judul_kampanye }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-in-out">
                        
                        <!-- Gradien gelap di bagian bawah gambar agar menyatu dengan teks -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>

                    <!-- Area Konten -->
                    <div class="p-6 flex-grow flex flex-col justify-between">
                        <div>
                            <h3 class="font-bold text-slate-900 text-[17px] leading-tight line-clamp-2 group-hover:text-emerald-600 transition-colors mb-2">
                                {{ $kampanye->judul_kampanye }}
                            </h3>
                            <!-- Nama Penggalang Dana (Opsional) -->
                            <div class="flex items-center gap-2 mb-4">
                                <div class="w-5 h-5 rounded-full bg-emerald-100 flex items-center justify-center">
                                    <svg class="w-3 h-3 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                                </div>
                                <span class="text-xs font-medium text-slate-500">TanganPeduli Official</span>
                            </div>
                        </div>

                        <!-- Progress Section -->
                        <div class="mt-4">
                            <div class="flex justify-between items-end mb-2">
                                <div>
                                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-0.5">Terkumpul</span>
                                    <span class="text-sm font-black text-emerald-600">Rp {{ number_format($terkumpul, 0, ',', '.') }}</span>
                                </div>
                                <div class="text-right">
                                    <span class="text-xs font-bold text-slate-600">{{ round($persen, 1) }}%</span>
                                </div>
                            </div>
                            <!-- Bar Progress yang lebih modern -->
                            <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden mb-1">
                                <div class="bg-emerald-500 h-full rounded-full relative" style="width: {{ $persen }}%">
                                    <div class="absolute top-0 right-0 bottom-0 left-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGRlZnM+PHBhdHRlcm4gaWQ9InBhdHRlcm4iIHdpZHRoPSI0MCIgaGVpZ2h0PSI0MCIgcGF0dGVyblVuaXRzPSJ1c2VyU3BhY2VPblVzZSI+PHBhdGggZD0iTTAgNDBMNDAgMEgwTDQwIDQwWk00MCA0MEwwIDBWMDBMNDAgNDBaIiBmaWxsPSJ3aGl0ZSIgZmlsbC1vcGFjaXR5PSIwLjEiLz48L3BhdHRlcm4+PC9kZWZzPjxyZWN0IHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIGZpbGw9InVybCgjcGF0dGVybikiLz48L3N2Zz4=')]"></div>
                                </div>
                            </div>
                            <div class="flex justify-between items-center mt-1.5">
                                <span class="text-[11px] font-medium text-slate-400">Target: Rp {{ number_format($target, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Donasi di bagian paling bawah -->
                    <div class="p-6 pt-0">
                        <a href="{{ route('donasi.form', ['kampanye_id' => $kampanye->id]) }}" class="block w-full text-center bg-white border-2 border-emerald-500 text-emerald-600 hover:bg-emerald-500 hover:text-white hover:border-transparent font-bold py-3 px-4 rounded-xl transition-all duration-300">
                            Donasi Sekarang
                        </a>
                    </div>
                </div>
            @empty
    <div class="col-span-full flex flex-col items-center justify-center bg-white rounded-3xl border border-dashed border-slate-300 py-20 px-6 text-center">
        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-4">
            <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
        </div>
        <h3 class="text-base font-bold text-slate-900 mb-1">Kampanye Tidak Ditemukan</h3>
        <p class="text-slate-500 text-sm font-medium">Tidak ada hasil yang cocok untuk kata kunci "{{ $search }}". Coba cari kata kunci lain.</p>
        <a href="{{ route('home') }}" class="mt-4 inline-flex items-center text-xs font-bold text-emerald-600 bg-emerald-50 hover:bg-emerald-100 px-4 py-2 rounded-lg transition-all">
            Lihat Semua Kampanye
        </a>
    </div>
@endforelse
        </div>
    </main>

    <!-- Footer Super Simple -->
    <footer class="bg-white border-t border-slate-200 mt-auto">
        <div class="max-w-7xl mx-auto px-6 py-8 flex flex-col md:flex-row items-center justify-between gap-4">
            <p class="text-sm font-medium text-slate-500">
                &copy; {{ date('Y') }} TanganPeduli. Hak Cipta Dilindungi.
            </p>
            <div class="flex gap-4">
                <span class="text-sm font-bold text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full">Sistem Basis Data Oracle XE</span>
            </div>
        </div>
    </footer>

</body>
</html>