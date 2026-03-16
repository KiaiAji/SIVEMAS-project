@section('title', 'Dashboard')

<x-app-layout>
    {{-- Container Utama dengan State Management Alpine.js --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 md:py-8 space-y-6 md:space-y-8" 
         x-data="{ 
            activeTab: '{{ 
                request()->has('page_online') ? 'online' : 
                (request()->has('page_cetak') ? 'cetak' : 
                (request()->has('page_elektronik') ? 'elektronik' : 'online')) 
            }}' 
         }">
        
        {{-- Header Section --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl md:text-3xl font-black text-slate-800 tracking-tight text-center md:text-left">Dashboard Verifikasi</h1>
                <p class="text-sm text-slate-500 mt-1 text-center md:text-left">Ringkasan status kerjasama media massa saat ini.</p>
            </div>
            <div class="flex justify-center md:justify-end">
                <span class="px-4 py-2 bg-white border border-slate-100 rounded-2xl text-[10px] font-black uppercase tracking-widest text-slate-400 shadow-sm">
                    Update: {{ now()->format('d M Y') }}
                </span>
            </div>
        </div>

        {{-- Statistik Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
            {{-- Card Total --}}
            <div class="bg-blue-600 p-6 rounded-[2rem] shadow-xl text-white relative overflow-hidden group">
                <div class="relative z-10">
                    <p class="text-[10px] uppercase tracking-widest opacity-80 font-black">Total Media Massa</p>
                    <p class="text-3xl md:text-4xl font-black mt-2 tracking-tighter">{{ $totalMedia }}</p>
                </div>
                <i class="fa-solid fa-layer-group absolute -right-4 -bottom-4 text-7xl opacity-10 transition-transform group-hover:scale-110"></i>
            </div>
            {{-- Card Administrasi --}}
            <div class="bg-emerald-500 p-6 rounded-[2rem] shadow-xl text-white relative overflow-hidden group">
                <div class="relative z-10">
                    <p class="text-[10px] uppercase tracking-widest opacity-80 font-black">Verifikasi Administrasi</p>
                    <p class="text-3xl md:text-4xl font-black mt-2 tracking-tighter">{{ $verifikasiAdministrasi }}</p>
                </div>
                <i class="fa-solid fa-file-circle-check absolute -right-4 -bottom-4 text-7xl opacity-10 transition-transform group-hover:scale-110"></i>
            </div>
            {{-- Card Lapangan --}}
            <div class="bg-indigo-600 p-6 rounded-[2rem] shadow-xl text-white relative overflow-hidden group">
                <div class="relative z-10">
                    <p class="text-[10px] uppercase tracking-widest opacity-80 font-black">Verifikasi Lapangan</p>
                    <p class="text-3xl md:text-4xl font-black mt-2 tracking-tighter">{{ $verifikasiLapangan }}</p>
                </div>
                <i class="fa-solid fa-map-location-dot absolute -right-4 -bottom-4 text-7xl opacity-10 transition-transform group-hover:scale-110"></i>
            </div>
            {{-- Card Tidak Lengkap --}}
            <div class="bg-rose-500 p-6 rounded-[2rem] shadow-xl text-white relative overflow-hidden group">
                <div class="relative z-10">
                    <p class="text-[10px] uppercase tracking-widest opacity-80 font-black">Tidak Lengkap</p>
                    <p class="text-3xl md:text-4xl font-black mt-2 tracking-tighter">{{ $tidakLengkap }}</p>
                </div>
                <i class="fa-solid fa-circle-exclamation absolute -right-4 -bottom-4 text-7xl opacity-10 transition-transform group-hover:scale-110"></i>
            </div>
        </div>

        {{-- Tabel Ringkasan Verifikasi --}}
        <div class="bg-white rounded-[2rem] md:rounded-[2.5rem] shadow-xl border border-slate-100 overflow-hidden">
            <div class="p-6 md:px-8 border-b border-slate-50 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <h3 class="font-black text-slate-800 text-lg uppercase tracking-wider text-center lg:text-left">Ringkasan Verifikasi</h3>
                
                {{-- Navigasi Tab (Scrollable di Mobile) --}}
                <div class="overflow-x-auto no-scrollbar pb-2 lg:pb-0">
                    <div class="inline-flex bg-slate-100 p-1.5 rounded-2xl border border-slate-200/50 w-full min-w-max">
                        <button @click="activeTab = 'online'" :class="activeTab === 'online' ? 'bg-white shadow-md text-blue-600' : 'text-slate-500'" class="flex-1 px-6 py-2 rounded-xl text-[11px] font-black uppercase tracking-widest transition-all duration-200 focus:outline-none">Online</button>
                        <button @click="activeTab = 'cetak'" :class="activeTab === 'cetak' ? 'bg-white shadow-md text-blue-600' : 'text-slate-500'" class="flex-1 px-6 py-2 rounded-xl text-[11px] font-black uppercase tracking-widest transition-all duration-200 focus:outline-none">Cetak</button>
                        <button @click="activeTab = 'elektronik'" :class="activeTab === 'elektronik' ? 'bg-white shadow-md text-blue-600' : 'text-slate-500'" class="flex-1 px-6 py-2 rounded-xl text-[11px] font-black uppercase tracking-widest transition-all duration-200 focus:outline-none">Elektronik</button>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                {{-- Tabel Utama --}}
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50/50 text-slate-400 text-[11px] uppercase font-black tracking-widest hidden md:table-header-group">
                        <tr>
                            <th class="px-8 py-5 w-24">No.</th>
                            <th class="px-8 py-5">Nama Media</th>
                            <th class="px-8 py-5 text-center">Status Verifikasi</th>
                        </tr>
                    </thead>

                    {{-- Body Tab Online --}}
                    <tbody x-show="activeTab === 'online'" class="divide-y divide-slate-50">
                        @forelse($mediaOnline as $index => $media)
                            @include('partials.dashboard-row', ['media' => $media, 'index' => ($mediaOnline->firstItem() + $index - 1)])
                        @empty
                            <tr><td colspan="3" class="px-8 py-10 text-center text-slate-400 italic font-medium">Belum ada data online.</td></tr>
                        @endforelse
                    </tbody>

                    {{-- Body Tab Cetak --}}
                    <tbody x-show="activeTab === 'cetak'" class="divide-y divide-slate-50" x-cloak>
                        @forelse($mediaCetak as $index => $media)
                            @include('partials.dashboard-row', ['media' => $media, 'index' => ($mediaCetak->firstItem() + $index - 1)])
                        @empty
                            <tr><td colspan="3" class="px-8 py-10 text-center text-slate-400 italic font-medium">Belum ada data cetak.</td></tr>
                        @endforelse
                    </tbody>

                    {{-- Body Tab Elektronik --}}
                    <tbody x-show="activeTab === 'elektronik'" class="divide-y divide-slate-50" x-cloak>
                        @forelse($mediaElektronik as $index => $media)
                            @include('partials.dashboard-row', ['media' => $media, 'index' => ($mediaElektronik->firstItem() + $index - 1)])
                        @empty
                            <tr><td colspan="3" class="px-8 py-10 text-center text-slate-400 italic font-medium">Belum ada data elektronik.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Custom Pagination Footer --}}
            <div class="p-6 md:p-8 bg-gradient-to-b from-transparent to-slate-50/50 border-t border-slate-50">
                @php
                    $tabs = [
                        'online' => ['data' => $mediaOnline, 'param' => 'page_online'],
                        'cetak' => ['data' => $mediaCetak, 'param' => 'page_cetak'],
                        'elektronik' => ['data' => $mediaElektronik, 'param' => 'page_elektronik']
                    ];
                @endphp

                @foreach($tabs as $tabKey => $config)
                    @php 
                        $paginator = $config['data']; 
                        $paramName = $config['param'];
                    @endphp

                    <div x-show="activeTab === '{{ $tabKey }}'" 
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="flex flex-col lg:flex-row items-center justify-between gap-6"
                         @if($tabKey !== 'online') x-cloak @endif>
                        
                        {{-- Info Label --}}
                        <div class="flex items-center gap-3 order-2 lg:order-1">
                            <div class="h-1 w-10 bg-blue-600 rounded-full hidden lg:block"></div>
                            <p class="text-[10px] md:text-[11px] font-black uppercase tracking-[0.2em] text-slate-400 text-center">
                                <span class="text-slate-800 font-black">{{ $paginator->total() }}</span> MEDIA {{ $tabKey }} TOTAL
                            </p>
                        </div>

                        {{-- Navigasi Pagination --}}
                        @if ($paginator->hasPages())
                        <nav class="flex flex-wrap justify-center items-center gap-2 md:gap-3 order-1 lg:order-2">
                            {{-- Previous --}}
                            @if ($paginator->onFirstPage())
                                <span class="w-10 h-10 flex items-center justify-center rounded-xl bg-slate-50 text-slate-200 border border-slate-100 cursor-not-allowed">
                                    <i class="fa-solid fa-chevron-left text-[10px]"></i>
                                </span>
                            @else
                                <a href="{{ $paginator->appends(request()->except($paramName))->previousPageUrl() }}" 
                                   class="w-10 h-10 flex items-center justify-center rounded-xl bg-white text-slate-400 border border-slate-100 hover:text-blue-600 hover:shadow-md transition-all active:scale-90 group">
                                    <i class="fa-solid fa-chevron-left text-[10px] group-hover:-translate-x-0.5 transition-transform"></i>
                                </a>
                            @endif

                            {{-- Page Numbers (Hanya muncul di md keatas untuk menghindari sempit) --}}
                            <div class="hidden sm:flex items-center bg-white/80 backdrop-blur-sm p-1.5 rounded-2xl border border-slate-200/60 shadow-sm gap-1">
                                @foreach ($paginator->appends(request()->except($paramName))->getUrlRange(max(1, $paginator->currentPage() - 1), min($paginator->lastPage(), $paginator->currentPage() + 1)) as $page => $url)
                                    @if ($page == $paginator->currentPage())
                                        <span class="min-w-[36px] h-8 flex items-center justify-center px-3 bg-slate-800 text-white rounded-lg text-[11px] font-black">
                                            {{ $page }}
                                        </span>
                                    @else
                                        <a href="{{ $url }}" class="min-w-[36px] h-8 flex items-center justify-center px-3 text-slate-500 hover:text-blue-600 rounded-lg text-[11px] font-bold">
                                            {{ $page }}
                                        </a>
                                    @endif
                                @endforeach
                            </div>

                            {{-- Next --}}
                            @if ($paginator->hasMorePages())
                                <a href="{{ $paginator->appends(request()->except($paramName))->nextPageUrl() }}" 
                                   class="w-10 h-10 flex items-center justify-center rounded-xl bg-white text-slate-400 border border-slate-100 hover:text-blue-600 hover:shadow-md transition-all active:scale-90 group">
                                    <i class="fa-solid fa-chevron-right text-[10px] group-hover:translate-x-0.5 transition-transform"></i>
                                </a>
                            @else
                                <span class="w-10 h-10 flex items-center justify-center rounded-xl bg-slate-50 text-slate-200 border border-slate-100 cursor-not-allowed">
                                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                                </span>
                            @endif
                        </nav>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>

<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>