@section('title', 'Edit Media Massa')

<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 py-8 space-y-6">
        {{-- Header --}}
        <div class="flex items-center gap-4">
            {{-- UPDATE: Menambahkan parameter tab pada link kembali --}}
            <a href="{{ route('media.index', ['tab' => request('tab', $media->jenis_media)]) }}" class="p-2.5 bg-white border border-gray-200 rounded-xl text-gray-400 hover:text-blue-600 transition shadow-sm">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-2xl font-black text-slate-800 tracking-tight uppercase">Edit Data Media</h1>
                <p class="text-sm text-slate-500">Perbarui informasi identitas untuk <span class="font-bold text-blue-600">{{ $media->nama }}</span></p>
            </div>
        </div>

        {{-- Edit Card --}}
        <div class="bg-white rounded-[2rem] shadow-xl border border-slate-100 overflow-hidden">
            
            {{-- Alert Error --}}
            @if ($errors->any())
                <div class="m-8 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-xl">
                    <div class="flex">
                        <i class="fa-solid fa-circle-exclamation text-red-500 mt-1"></i>
                        <div class="ml-3">
                            <h3 class="text-sm font-bold text-red-800">Gagal memperbarui data:</h3>
                            <ul class="mt-1 text-xs text-red-700 list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            {{-- UPDATE: Action form menyertakan parameter tab agar redirect kembali ke tab yang benar --}}
            <form action="{{ route('media.update', [$media->id, 'tab' => request('tab', $media->jenis_media)]) }}" method="POST" class="p-8 space-y-6">
                @csrf
                @method('PUT')
                
                {{-- Input Hidden --}}
                <input type="hidden" name="jenis_media" value="{{ $media->jenis_media }}">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Nama Media --}}
                    <div class="space-y-2">
                        <label class="text-sm font-black text-slate-700 ml-1 uppercase tracking-wider">Nama Perusahaan/Media</label>
                        <input type="text" name="nama" value="{{ old('nama', $media->nama) }}" required
                            class="w-full px-5 py-3.5 rounded-2xl border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all font-bold text-slate-800">
                    </div>

                    {{-- Link Media - Hanya muncul jika jenis_media adalah Online --}}
                    @if($media->jenis_media == 'Online')
                    <div class="space-y-2">
                        <label class="text-sm font-black text-slate-700 ml-1 uppercase tracking-wider">Link Website (Wajib Online)</label>
                        <input type="url" name="link_media" value="{{ old('link_media', $media->link_media) }}"
                            placeholder="https://www.contoh.com"
                            class="w-full px-5 py-3.5 rounded-2xl border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all">
                        <p class="text-[10px] text-slate-400 ml-2">*Wajib gunakan https:// atau http://</p>
                    </div>
                    @endif

                    {{-- Nama Pimpinan --}}
                    <div class="space-y-2">
                        <label class="text-sm font-black text-slate-700 ml-1 uppercase tracking-wider">Nama Pimpinan</label>
                        <input type="text" name="nama_pimpinan" value="{{ old('nama_pimpinan', $media->nama_pimpinan) }}"
                            class="w-full px-5 py-3.5 rounded-2xl border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all">
                    </div>

                    {{-- Telp/WA --}}
                    <div class="space-y-2">
                        <label class="text-sm font-black text-slate-700 ml-1 uppercase tracking-wider">No. Telp / WA</label>
                        <input type="text" name="telp" value="{{ old('telp', $media->telp) }}"
                            class="w-full px-5 py-3.5 rounded-2xl border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all">
                    </div>
                </div>

                {{-- Periode --}}
                <div class="space-y-2">
                    <label class="text-sm font-black text-slate-700 ml-1 uppercase tracking-wider">Periode Kerja Sama</label>
                    <input type="text" name="periode" value="{{ old('periode', $media->periode) }}"
                        class="w-full px-5 py-3.5 rounded-2xl border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all">
                </div>

                {{-- Alamat --}}
                <div class="space-y-2">
                    <label class="text-sm font-black text-slate-700 ml-1 uppercase tracking-wider">Alamat Kantor</label>
                    <textarea name="alamat" rows="3"
                        class="w-full px-5 py-3.5 rounded-2xl border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all">{{ old('alamat', $media->alamat) }}</textarea>
                </div>

                {{-- Action Buttons --}}
                <div class="pt-6 flex flex-col md:flex-row justify-end gap-4 border-t border-slate-50">
                    {{-- UPDATE: Link kembali dengan parameter tab --}}
                    <a href="{{ route('media.index', ['tab' => request('tab', $media->jenis_media)]) }}" 
                        class="px-8 py-4 rounded-2xl text-sm font-bold text-slate-400 hover:text-slate-600 hover:bg-slate-50 transition-all text-center uppercase tracking-widest">
                        Kembali
                    </a>
                    <button type="submit" 
                        class="px-10 py-4 bg-amber-500 text-white rounded-2xl font-black text-sm uppercase tracking-widest shadow-xl shadow-amber-100 hover:bg-amber-600 transition-all transform active:scale-95">
                        <i class="fa-solid fa-save mr-2"></i> Perbarui Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>