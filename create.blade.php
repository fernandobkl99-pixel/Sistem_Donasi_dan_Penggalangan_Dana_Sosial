<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-black text-xl text-slate-800 leading-tight">
                {{ __('Tambah Kampanye Baru') }}
            </h2>
            <a href="{{ route('kampanye.index') }}" class="inline-flex items-center justify-center bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold px-4 py-2.5 rounded-xl transition-all">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-[calc(100vh-64px)]">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Alert Error jika inputan salah -->
            @if(session('error'))
                <div class="mb-6 p-4 bg-rose-50 border border-rose-100 text-rose-800 rounded-xl text-sm font-semibold flex items-center shadow-sm">
                    <svg class="w-5 h-5 mr-2 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white border border-slate-100 shadow-sm rounded-2xl overflow-hidden p-8">
                <form action="{{ route('kampanye.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- 1. Judul Kampanye -->
                    <div>
                        <label for="judul_kampanye" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nama / Judul Kampanye</label>
                        <input type="text" name="judul_kampanye" id="judul_kampanye" value="{{ old('judul_kampanye') }}" 
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all text-slate-800" 
                            placeholder="Contoh: Sedekah Pangan Lansia Dhuafa" required>
                        @error('judul_kampanye')
                            <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- 2. Target Dana -->
                        <div>
                            <label for="target_dana" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Target Dana (Rupiah)</label>
                            <div class="relative">
                                <span class="absolute left-4 top-3.5 text-sm font-bold text-slate-400">Rp</span>
                                <input type="number" name="target_dana" id="target_dana" value="{{ old('target_dana') }}" 
                                    class="w-full pl-12 pr-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all text-slate-800" 
                                    placeholder="50000000" required>
                            </div>
                            @error('target_dana')
                                <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- 3. Batas Waktu -->
                        <div>
                            <label for="batas_waktu" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Batas Waktu Kampanye</label>
                            <input type="date" name="batas_waktu" id="batas_waktu" value="{{ old('batas_waktu') }}" 
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all text-slate-800" required>
                            @error('batas_waktu')
                                <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- 4. Deskripsi Lengkap -->
                    <div>
                        <label for="deskripsi_lengkap" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Deskripsi Detail Kampanye</label>
                        <textarea name="deskripsi_lengkap" id="deskripsi_lengkap" rows="5" 
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all text-slate-800" 
                            placeholder="Tuliskan latar belakang, kondisi saat ini, dan rencana penyaluran bantuan..." required>{{ old('deskripsi_lengkap') }}</textarea>
                        @error('deskripsi_lengkap')
                            <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tombol Submit -->
                    <div class="pt-4 border-t border-slate-100 flex justify-end">
                        <button type="submit" class="w-full md:w-auto px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm rounded-xl transition-all shadow-sm shadow-emerald-600/15 cursor-pointer">
                            Simpan & Terbitkan Kampanye
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>