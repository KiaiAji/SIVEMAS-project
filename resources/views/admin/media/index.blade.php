@section('title', 'Data Media Massa')

<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 md:py-8 space-y-6 md:space-y-10" x-data="{ tab: '{{ $currentTab }}' }">
        
        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 text-center md:text-left">
            <div>
                <h1 class="text-xl md:text-3xl font-black text-slate-800 tracking-tight uppercase">Data Media Massa</h1>
                <p class="text-xs md:text-sm text-slate-500 mt-1">Kelola informasi identitas dan legalitas media berdasarkan kategori.</p>
            </div>
            <div>
                <a href="{{ route('media.create', ['tab' => $currentTab]) }}" class="inline-flex items-center justify-center w-full md:w-auto gap-2 bg-blue-600 text-white px-8 py-3.5 rounded-2xl font-bold text-sm shadow-lg shadow-blue-200 hover:bg-blue-700 transition-all active:scale-95">
                    <i class="fa-solid fa-plus text-xs"></i> Tambah Media Massa
                </a>
            </div>
        </div>

        {{-- Navigasi Tab --}}
        <div class="flex bg-slate-100 p-1 md:p-1.5 rounded-full md:rounded-[2.5rem] w-full md:w-fit mx-auto shadow-inner border border-slate-200 overflow-x-auto no-scrollbar">
            @foreach(['Online' => 'blue', 'Cetak' => 'emerald', 'Elektronik' => 'purple'] as $label => $color)
                <a href="{{ route('media.index', ['tab' => $label]) }}" 
                    class="flex-1 md:flex-none text-center px-4 md:px-10 py-2.5 rounded-full text-[10px] md:text-xs font-black uppercase tracking-wider transition-all duration-300 whitespace-nowrap {{ $currentTab === $label ? 'bg-white shadow-md text-'.$color.'-600' : 'text-slate-500 hover:text-slate-700' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        @php
            $kategoris = [
                'Online' => ['icon' => 'globe', 'color' => 'blue', 'code' => 'ONL'],
                'Cetak' => ['icon' => 'newspaper', 'color' => 'emerald', 'code' => 'CET'],
                'Elektronik' => ['icon' => 'tv', 'color' => 'purple', 'code' => 'ELE']
            ];
        @endphp

        <div class="relative">
            @foreach($kategoris as $jenis => $style)
                @if($currentTab === $jenis)
                <div x-show="tab === '{{ $jenis }}'" 
                     x-transition:enter="transition ease-out duration-300"
                     class="space-y-6">
                    
                    <div class="flex items-center gap-4 ml-2 border-b border-slate-100 pb-4">
                        <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl md:rounded-2xl bg-{{ $style['color'] }}-50 text-{{ $style['color'] }}-600 flex items-center justify-center shadow-sm">
                            <i class="fa-solid fa-{{ $style['icon'] }} text-base md:text-lg"></i>
                        </div>
                        <div>
                            <h2 class="text-lg md:text-xl font-black text-slate-800 uppercase tracking-tight">Media {{ $jenis }}</h2>
                            <p class="text-[9px] md:text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                                TOTAL DATA: {{ $mediaRaw->total() }} MEDIA
                            </p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        @if(isset($media[$jenis]) && $media[$jenis]->count() > 0)
                            @foreach($media[$jenis] as $item)
                                <div class="bg-white px-6 py-6 md:px-10 md:py-6 rounded-3xl md:rounded-[4rem] shadow-sm border border-slate-100 flex flex-col lg:flex-row lg:items-center justify-between gap-4 lg:gap-6 hover:shadow-md hover:border-{{ $style['color'] }}-200 transition-all duration-300">
                                    
                                    <div class="flex-1 min-w-[200px]">
                                        <div class="flex flex-col">
                                            <h3 class="text-lg md:text-xl font-black text-slate-700 uppercase tracking-tight leading-tight">{{ $item->nama }}</h3>
                                            <span class="text-[11px] md:text-xs font-bold text-{{ $style['color'] }}-600 uppercase mt-1">{{ $item->nama_perusahaan }}</span>
                                            
                                            {{-- LOGIKA PENOMORAN INDEPENDEN BERDASARKAN TOTAL DATA PER KATEGORI --}}
                                            <span class="text-[8px] md:text-[9px] text-slate-400 font-bold tracking-[0.2em] uppercase mt-2">
                                                @php
                                                    $displayNumber = $mediaRaw->total() - ($mediaRaw->firstItem() + $loop->index) + 1;
                                                @endphp
                                                ID: #{{ $style['code'] }}-{{ str_pad($displayNumber, 3, '0', STR_PAD_LEFT) }}
                                            </span>
                                        </div>
                                    </div>

                                    <div class="flex-1 md:border-l border-slate-100 md:pl-10">
                                        <div class="flex flex-col gap-1.5">
                                            <div class="flex items-center gap-2.5 text-slate-700">
                                                <i class="fa-solid fa-user-tie text-[10px] text-slate-400"></i>
                                                <span class="text-xs font-black uppercase tracking-tight">{{ $item->nama_pimpinan ?? '-' }}</span>
                                            </div>
                                            @if($jenis === 'Online')
                                                <div class="flex items-center gap-2.5 text-blue-500 overflow-hidden">
                                                    <i class="fa-solid fa-link text-[10px]"></i>
                                                    <a href="{{ $item->link_media }}" target="_blank" class="text-[10px] font-bold hover:underline truncate max-w-full italic">{{ $item->link_media }}</a>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="flex-1 md:border-l border-slate-100 md:pl-10">
                                        <div class="flex flex-col gap-1.5 text-slate-400">
                                            <div class="flex items-center gap-2.5">
                                                <i class="fa-solid fa-location-dot text-[10px]"></i>
                                                <span class="text-[10px] font-bold uppercase truncate max-w-full md:max-w-[250px]">{{ $item->alamat ?? '-' }}</span>
                                            </div>
                                            <div class="flex items-center gap-2.5">
                                                <i class="fa-solid fa-phone text-[10px]"></i>
                                                <span class="text-[10px] font-bold">{{ $item->telp ?? '-' }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between lg:justify-end gap-6 pt-4 border-t border-slate-50 lg:pt-0 lg:border-none">
                                        <div class="xl:block">
                                            <span class="px-4 md:px-6 py-2 rounded-full bg-slate-50 text-slate-500 text-[10px] md:text-[11px] font-black uppercase tracking-widest border border-slate-100">
                                                {{ $item->periode ?? '2026' }}
                                            </span>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <a href="{{ route('media.edit', [$item->id, 'tab' => $currentTab]) }}" class="w-10 h-10 md:w-11 md:h-11 flex items-center justify-center rounded-xl md:rounded-2xl bg-orange-50 text-orange-500 hover:bg-orange-500 hover:text-white transition-all shadow-sm">
                                                <i class="fa-solid fa-pen-to-square text-sm"></i>
                                            </a>
                                            <form action="{{ route('media.destroy', [$item->id, 'tab' => $currentTab]) }}" method="POST" onsubmit="return confirm('Hapus media ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="w-10 h-10 md:w-11 md:h-11 flex items-center justify-center rounded-xl md:rounded-2xl bg-rose-50 text-rose-500 hover:bg-rose-500 hover:text-white transition-all shadow-sm">
                                                    <i class="fa-solid fa-trash text-sm"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="bg-white p-8 md:p-12 rounded-3xl md:rounded-[4rem] border-2 border-dashed border-slate-100 text-center">
                                <i class="fa-solid fa-folder-open text-slate-200 text-3xl mb-3 block"></i>
                                <p class="text-slate-400 text-[10px] md:text-xs font-bold italic uppercase tracking-widest">Data {{ $jenis }} belum tersedia</p>
                            </div>
                        @endif
                    </div>
                </div>
                @endif
            @endforeach
        </div>

        {{-- Pagination --}}
        @if ($mediaRaw->hasPages())
            <div class="mt-8 md:mt-12 bg-white px-6 py-5 md:px-10 md:py-5 rounded-3xl md:rounded-[4rem] shadow-sm border border-slate-100 flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="text-[9px] md:text-[10px] font-bold text-slate-400 uppercase tracking-[0.15em] text-center md:text-left">
                    Showing <span class="text-slate-700">{{ $mediaRaw->firstItem() }}</span> to 
                    <span class="text-slate-700">{{ $mediaRaw->lastItem() }}</span> of 
                    <span class="text-slate-700">{{ $mediaRaw->total() }}</span> results
                </div>

                <nav class="flex items-center gap-1.5 md:gap-2">
                    @if ($mediaRaw->onFirstPage())
                        <span class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center rounded-lg md:rounded-xl bg-slate-50 text-slate-300 border border-slate-100 cursor-not-allowed">
                            <i class="fa-solid fa-chevron-left text-[9px]"></i>
                        </span>
                    @else
                        <a href="{{ $mediaRaw->appends(['tab' => $currentTab])->previousPageUrl() }}" class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center rounded-lg md:rounded-xl bg-slate-100 text-slate-600 hover:bg-blue-600 hover:text-white transition-all border border-slate-200 shadow-sm">
                            <i class="fa-solid fa-chevron-left text-[9px]"></i>
                        </a>
                    @endif

                    <div class="flex items-center bg-slate-100 rounded-lg md:rounded-xl p-1 border border-slate-200">
                        @foreach ($mediaRaw->appends(['tab' => $currentTab])->getUrlRange(max(1, $mediaRaw->currentPage() - 2), min($mediaRaw->lastPage(), $mediaRaw->currentPage() + 2)) as $page => $url)
                            @if ($page == $mediaRaw->currentPage())
                                <span class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center rounded-md md:rounded-lg bg-slate-800 text-white text-[9px] md:text-[10px] font-black shadow-md">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center rounded-md md:rounded-lg text-slate-500 text-[9px] md:text-[10px] font-black hover:bg-slate-200 transition-all">{{ $page }}</a>
                            @endif
                        @endforeach
                    </div>

                    @if ($mediaRaw->hasMorePages())
                        <a href="{{ $mediaRaw->appends(['tab' => $currentTab])->nextPageUrl() }}" class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center rounded-lg md:rounded-xl bg-slate-100 text-slate-600 hover:bg-blue-600 hover:text-white transition-all border border-slate-200 shadow-sm">
                            <i class="fa-solid fa-chevron-right text-[9px]"></i>
                        </a>
                    @else
                        <span class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center rounded-lg md:rounded-xl bg-slate-50 text-slate-300 border border-slate-100 cursor-not-allowed">
                            <i class="fa-solid fa-chevron-right text-[9px]"></i>
                        </span>
                    @endif
                </nav>
            </div>
        @endif
    </div>
</x-app-layout>