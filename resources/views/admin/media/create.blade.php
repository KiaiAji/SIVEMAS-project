@section('title', 'Tambah Media Massa')

<x-app-layout>
    {{-- Tambahkan SweetAlert2 untuk konfirmasi simpan jika perlu --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Penyesuaian py-6 di mobile agar tidak terlalu jauh jaraknya --}}
    <div class="max-w-4xl mx-auto px-4 py-6 md:py-10 space-y-6 md:space-y-8">
        
        {{-- Header & Breadcrumb --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-3 md:gap-4">
                <a href="{{ route('media.index', ['tab' => request('tab', 'Online')]) }}" 
                   class="group flex items-center justify-center w-10 h-10 md:w-12 md:h-12 bg-white border border-slate-200 rounded-xl md:rounded-2xl text-slate-400 hover:text-blue-600 hover:border-blue-100 hover:shadow-lg hover:shadow-blue-500/10 transition-all duration-300">
                    <i class="fa-solid fa-arrow-left group-hover:-translate-x-1 transition-transform text-sm"></i>
                </a>
                <div>
                    <nav class="flex mb-1" aria-label="Breadcrumb">
                        <ol class="inline-flex items-center space-x-1 text-[9px] md:text-[10px] font-bold uppercase tracking-widest">
                            <li class="inline-flex items-center">
                                <a href="{{ route('media.index', ['tab' => request('tab', 'Online')]) }}" class="text-slate-400 hover:text-blue-600">Database</a>
                            </li>
                            <li>
                                <div class="flex items-center">
                                    <i class="fa-solid fa-chevron-right text-slate-300 mx-1 md:mx-2"></i>
                                    <span class="text-blue-600">Tambah</span>
                                </div>
                            </li>
                        </ol>
                    </nav>
                    <h1 class="text-xl md:text-3xl font-black text-slate-800 leading-none">Registrasi Media</h1>
                </div>
            </div>
            
            <div class="hidden md:block">
                <span class="px-4 py-2 bg-blue-50 text-blue-600 rounded-xl text-[10px] font-black uppercase tracking-widest border border-blue-100">
                    Sistem Verifikasi v2.0
                </span>
            </div>
        </div>

        {{-- Main Form Card --}}
        <div class="relative">
            {{-- Decorative Elements - Disesuaikan ukurannya agar tidak overflow di mobile --}}
            <div class="absolute -top-6 -right-6 w-32 h-32 md:w-64 md:h-64 bg-blue-100 rounded-full blur-3xl opacity-40 -z-10"></div>
            <div class="absolute -bottom-6 -left-6 w-32 h-32 md:w-64 md:h-64 bg-indigo-100 rounded-full blur-3xl opacity-40 -z-10"></div>

            {{-- Penyesuaian rounded-3xl di mobile --}}
            <div class="bg-white/80 backdrop-blur-xl rounded-[1.5rem] md:rounded-[2.5rem] shadow-2xl shadow-slate-200/60 border border-white overflow-hidden">
                
                <div class="h-2 bg-gradient-to-r from-blue-600 via-indigo-500 to-blue-400"></div>

                {{-- Padding dikurangi di mobile (p-6), besar di desktop (p-12) --}}
                <form action="{{ route('media.store', ['tab' => request('tab')]) }}" method="POST" class="p-6 md:p-12 space-y-6 md:space-y-8">
                    @csrf
                    
                    {{-- Section 1: Identitas Perusahaan --}}
                    <div class="space-y-5 md:space-y-6">
                        <div class="flex items-center gap-3 pb-2 border-b border-slate-100">
                            <div class="w-7 h-7 md:w-8 md:h-8 rounded-lg bg-blue-600 flex items-center justify-center text-white text-[10px] md:text-xs shadow-lg shadow-blue-200">
                                <i class="fa-solid fa-id-card"></i>
                            </div>
                            <h2 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Identitas Media</h2>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 md:gap-6">
                            {{-- Nama Perusahaan --}}
                            <div class="space-y-2 md:col-span-2 group">
                                <label class="text-[9px] md:text-[10px] font-black text-slate-500 ml-1 uppercase tracking-widest group-focus-within:text-blue-600 transition-colors">Nama Perusahaan (Badan Hukum)</label>
                                <div class="relative">
                                    <i class="fa-solid fa-building absolute left-4 md:left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-blue-500 transition-colors"></i>
                                    <input type="text" name="nama_perusahaan" value="{{ old('nama_perusahaan') }}" placeholder="Contoh: PT. Media Berjaya"
                                        class="w-full pl-11 md:pl-12 pr-5 py-3.5 md:py-4 rounded-xl md:rounded-2xl border-slate-200 bg-slate-50/50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all placeholder:text-slate-300 text-sm font-semibold">
                                </div>
                            </div>

                            {{-- Nama Media --}}
                            <div class="space-y-2 group">
                                <label class="text-[9px] md:text-[10px] font-black text-slate-500 ml-1 uppercase tracking-widest group-focus-within:text-blue-600 transition-colors">Nama Media</label>
                                <div class="relative">
                                    <i class="fa-solid fa-newspaper absolute left-4 md:left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-blue-500 transition-colors"></i>
                                    <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Rakyat Bengkulu" required
                                        class="w-full pl-11 md:pl-12 pr-5 py-3.5 md:py-4 rounded-xl md:rounded-2xl border-slate-200 bg-slate-50/50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all placeholder:text-slate-300 text-sm font-semibold">
                                </div>
                            </div>

                            {{-- Jenis Media --}}
                            <div class="space-y-2 group">
                                <label class="text-[9px] md:text-[10px] font-black text-slate-500 ml-1 uppercase tracking-widest group-focus-within:text-blue-600 transition-colors">Jenis Media</label>
                                <div class="relative">
                                    <i class="fa-solid fa-layer-group absolute left-4 md:left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-blue-500 transition-colors"></i>
                                    <select name="jenis_media" id="jenis_media" required 
                                        class="w-full pl-11 md:pl-12 pr-10 py-3.5 md:py-4 rounded-xl md:rounded-2xl border-slate-200 bg-slate-50/50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all text-sm font-semibold appearance-none">
                                        <option value="" disabled {{ old('jenis_media') ? '' : 'selected' }}>Pilih Kategori...</option>
                                        <option value="Online" {{ old('jenis_media', request('tab')) == 'Online' ? 'selected' : '' }}>Media Online</option>
                                        <option value="Cetak" {{ old('jenis_media', request('tab')) == 'Cetak' ? 'selected' : '' }}>Media Cetak</option>
                                        <option value="Elektronik" {{ old('jenis_media', request('tab')) == 'Elektronik' ? 'selected' : '' }}>Media Elektronik</option>
                                    </select>
                                    <i class="fa-solid fa-chevron-down absolute right-4 md:right-5 top-1/2 -translate-y-1/2 text-slate-300 pointer-events-none text-[10px]"></i>
                                </div>
                            </div>

                            {{-- Link Media --}}
                            <div id="link_media_container" class="space-y-2 md:col-span-2 {{ old('jenis_media', request('tab')) == 'Online' ? '' : 'hidden' }} animate-fade-in-down">
                                <label class="text-[9px] md:text-[10px] font-black text-blue-600 ml-1 uppercase tracking-widest">Link Website <span class="text-rose-500">*</span></label>
                                <div class="relative">
                                    <i class="fa-solid fa-globe absolute left-4 md:left-5 top-1/2 -translate-y-1/2 text-blue-300"></i>
                                    <input type="url" name="link_media" id="link_media_input" value="{{ old('link_media') }}" placeholder="https://www.nama-media.com"
                                        class="w-full pl-11 md:pl-12 pr-5 py-3.5 md:py-4 rounded-xl md:rounded-2xl border-blue-100 bg-blue-50/30 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all placeholder:text-blue-200 text-sm font-semibold">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Section 2: Kontak & Lokasi --}}
                    <div class="space-y-5 md:space-y-6 pt-2">
                        <div class="flex items-center gap-3 pb-2 border-b border-slate-100">
                            <div class="w-7 h-7 md:w-8 md:h-8 rounded-lg bg-emerald-500 flex items-center justify-center text-white text-[10px] md:text-xs shadow-lg shadow-emerald-200">
                                <i class="fa-solid fa-map-location-dot"></i>
                            </div>
                            <h2 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Kontak & Domisili</h2>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 md:gap-6">
                            <div class="space-y-2 group">
                                <label class="text-[9px] md:text-[10px] font-black text-slate-500 ml-1 uppercase tracking-widest group-focus-within:text-blue-600 transition-colors">Pimpinan / Direktur</label>
                                <div class="relative">
                                    <i class="fa-solid fa-user-tie absolute left-4 md:left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-blue-500 transition-colors"></i>
                                    <input type="text" name="nama_pimpinan" value="{{ old('nama_pimpinan') }}" placeholder="Nama pimpinan..."
                                        class="w-full pl-11 md:pl-12 pr-5 py-3.5 md:py-4 rounded-xl md:rounded-2xl border-slate-200 bg-slate-50/50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all text-sm font-semibold text-slate-700">
                                </div>
                            </div>

                            <div class="space-y-2 group">
                                <label class="text-[9px] md:text-[10px] font-black text-slate-500 ml-1 uppercase tracking-widest group-focus-within:text-blue-600 transition-colors">WhatsApp / Telp</label>
                                <div class="relative">
                                    <i class="fa-solid fa-phone absolute left-4 md:left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-blue-500 transition-colors"></i>
                                    <input type="text" name="telp" value="{{ old('telp') }}" placeholder="08..."
                                        class="w-full pl-11 md:pl-12 pr-5 py-3.5 md:py-4 rounded-xl md:rounded-2xl border-slate-200 bg-slate-50/50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all text-sm font-semibold text-slate-700">
                                </div>
                            </div>

                            <div class="space-y-2 group md:col-span-2">
                                <label class="text-[9px] md:text-[10px] font-black text-slate-500 ml-1 uppercase tracking-widest group-focus-within:text-blue-600 transition-colors">Alamat Kantor</label>
                                <div class="relative">
                                    <i class="fa-solid fa-map-pin absolute left-4 md:left-5 top-5 text-slate-300 group-focus-within:text-blue-500 transition-colors"></i>
                                    <textarea name="alamat" rows="3" placeholder="Alamat lengkap..."
                                        class="w-full pl-11 md:pl-12 pr-5 py-3.5 md:py-4 rounded-xl md:rounded-2xl border-slate-200 bg-slate-50/50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all text-sm font-semibold text-slate-700">{{ old('alamat') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Action Buttons - full width di mobile --}}
                    <div class="pt-6 md:pt-8 flex flex-col-reverse md:flex-row justify-end gap-3 md:gap-4 border-t border-slate-100">
                        <a href="{{ route('media.index', ['tab' => request('tab', 'Online')]) }}" 
                           class="w-full md:w-auto px-8 py-3.5 md:py-4 rounded-xl md:rounded-2xl text-[11px] font-black text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-all text-center uppercase tracking-widest">
                            Batal
                        </a>
                        <button type="submit" 
                                class="w-full md:w-auto group px-8 md:px-10 py-3.5 md:py-4 bg-blue-600 text-white rounded-xl md:rounded-2xl font-black text-[11px] uppercase tracking-widest shadow-xl shadow-blue-500/20 hover:bg-blue-700 md:hover:-translate-y-1 transition-all active:scale-95 flex items-center justify-center gap-3">
                            <span>Simpan Media</span>
                            <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Info Box - Mobile Optimized --}}
        <div class="bg-blue-600 rounded-[1.5rem] md:rounded-[2rem] p-6 md:p-8 text-white shadow-xl shadow-blue-500/20 overflow-hidden relative">
            <i class="fa-solid fa-lightbulb absolute -right-4 -bottom-4 text-6xl md:text-8xl text-blue-500 opacity-30"></i>
            <div class="relative z-10 flex gap-4 md:gap-6 items-start">
                <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl bg-white/20 backdrop-blur-md flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-circle-info text-lg md:text-xl"></i>
                </div>
                <div class="space-y-1 md:space-y-2 text-[11px] md:text-sm leading-relaxed">
                    <h4 class="font-black uppercase tracking-widest text-[10px] md:text-xs text-blue-200">Penting:</h4>
                    <p class="font-medium opacity-95">Sistem akan otomatis membuat poin verifikasi sesuai kategori media yang dipilih. Mohon teliti kembali sebelum menyimpan.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Script & Style tetap sama (Sudah responsif) --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const jenisMedia = document.getElementById('jenis_media');
            const linkContainer = document.getElementById('link_media_container');
            const linkInput = document.getElementById('link_media_input');

            function toggleLinkMedia(value) {
                if (value === 'Online') {
                    linkContainer.classList.remove('hidden');
                    linkInput.setAttribute('required', 'required');
                } else {
                    linkContainer.classList.add('hidden');
                    linkInput.removeAttribute('required');
                    linkInput.value = '';
                }
            }

            toggleLinkMedia(jenisMedia.value);

            jenisMedia.addEventListener('change', function () {
                toggleLinkMedia(this.value);
                if (this.value === 'Online') {
                    setTimeout(() => linkInput.focus(), 100);
                }
            });
        });
    </script>

    <style>
        .animate-fade-in-down {
            animation: fadeInDown 0.4s ease-out;
        }
        @keyframes fadeInDown {
            0% { opacity: 0; transform: translateY(-10px); }
            100% { opacity: 1; transform: translateY(0); }
        }
    </style>
</x-app-layout>