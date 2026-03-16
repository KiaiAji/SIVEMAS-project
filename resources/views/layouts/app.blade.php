<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title') - {{ config('app.name', 'SIVEMAS') }}</title>

        <link rel="icon" type="image/png" href="{{ asset('images/logo pemprov bengkulu.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            [x-cloak] { display: none !important; }
            .custom-scrollbar::-webkit-scrollbar { width: 4px; }
            .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 10px; }
        </style>
    </head>
    <body class="font-sans antialiased bg-gray-50" x-data="{ open: false, searchOpen: false, notifOpen: false }">
        <div class="min-h-screen flex relative">
            
            {{-- SIDEBAR - FIXED POSITION --}}
            <aside 
                :class="open ? 'translate-x-0' : '-translate-x-full'"
                class="fixed inset-y-0 left-0 z-50 w-64 bg-gradient-to-b from-[#1e3a8a] to-[#2563eb] text-white transition-transform duration-300 transform md:translate-x-0 flex flex-col shadow-xl h-screen">
                
                <div class="relative h-28 flex-shrink-0 overflow-hidden">
                    <div class="absolute top-[-30px] left-[-30px]">
                        <img src="{{ asset('images/sivemas no bg (putih).png') }}" 
                             class="w-64 h-auto object-contain" 
                             alt="Logo Sivermas">
                    </div>
                </div>

                <nav class="flex-1 px-4 space-y-2 overflow-y-auto custom-scrollbar">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 p-3 {{ request()->routeIs('dashboard') ? 'bg-blue-700 shadow-inner' : 'hover:bg-blue-600' }} rounded-xl transition-all">
                        <i class="fa-solid fa-house w-5"></i> <span>Dashboard</span>
                    </a>
                    
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('media.index') }}" class="flex items-center gap-3 p-3 {{ (request()->routeIs('media.*') && !request()->routeIs('media.show')) ? 'bg-blue-700 shadow-inner' : 'hover:bg-blue-600' }} rounded-xl transition-all">
                            <i class="fa-solid fa-database w-5"></i> <span>Data Media Massa</span>
                        </a>
                    @endif

                    <a href="{{ route('verifikasi.index') }}" class="flex items-center gap-3 p-3 {{ request()->routeIs('verifikasi.*') || request()->routeIs('media.show') ? 'bg-blue-700 shadow-inner' : 'hover:bg-blue-600' }} rounded-xl transition-all">
                        <i class="fa-solid fa-file-circle-check w-5"></i> <span>Verifikasi Dokumen</span>
                    </a>

                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('laporan.index') }}" 
                            class="flex items-center gap-3 p-3 {{ request()->routeIs('laporan.*') ? 'bg-blue-700 shadow-inner' : 'hover:bg-blue-600' }} rounded-xl transition-all">
                            <i class="fa-solid fa-chart-line w-5"></i> <span>Statistik & Laporan</span>
                        </a>
                    @endif
                </nav>

                <div class="p-4 border-t border-blue-400/30 flex-shrink-0 bg-[#2563eb]">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center gap-3 p-3 w-full hover:bg-red-500 rounded-xl transition-all">
                            <i class="fa-solid fa-right-from-bracket w-5"></i> <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </aside>

            {{-- OVERLAY SIDEBAR MOBILE --}}
            <div x-show="open" @click="open = false" class="fixed inset-0 bg-black/50 z-40 md:hidden" x-transition:opacity x-cloak></div>

            {{-- AREA KONTEN - MARGIN LEFT 64 UNTUK SIDEBAR --}}
            <div class="flex-1 flex flex-col min-h-screen min-w-0 md:ml-64">
                {{-- HEADER --}}
                <header class="h-20 bg-white border-b border-gray-100 flex items-center justify-between px-4 md:px-8 sticky top-0 z-30 shadow-sm">
                    <div class="flex items-center gap-2 md:gap-4">
                        <button @click="open = !open" class="md:hidden text-gray-600 p-2 rounded-lg hover:bg-gray-100 transition">
                            <i class="fa-solid fa-bars text-xl"></i>
                        </button>

                        <div class="hidden xs:block">
                            <h2 class="text-[10px] md:text-sm font-medium text-gray-500 uppercase tracking-wider hidden sm:block">Layanan Informasi</h2>
                            <span class="text-[10px] md:text-xs text-blue-600 font-bold px-2 py-1 bg-blue-50 rounded-lg whitespace-nowrap">
                                {{ auth()->user()->role === 'admin' ? 'Admin' : 'Staf Kominfo' }}
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center gap-1 md:gap-6">
                        {{-- SEARCH FEATURE --}}
                        <div x-data="{ searchResults: [], query: '' }" class="flex items-center">
                            <button @click="searchOpen = true; notifOpen = false; $nextTick(() => $refs.searchInput.focus())" 
                                    class="text-gray-400 hover:text-blue-600 p-2 transition">
                                <i class="fa-solid fa-magnifying-glass text-lg md:text-xl"></i>
                            </button>

                            <div x-show="searchOpen" 
                                 x-cloak
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 class="fixed inset-x-0 top-0 z-[100] bg-white p-4 h-full md:h-auto md:absolute md:inset-auto md:right-0 md:top-full md:mt-2 md:w-96 md:bg-white md:rounded-2xl md:shadow-2xl md:border md:border-gray-100 overflow-hidden">
                                
                                <div class="flex items-center gap-3 border-b pb-3 md:border-none md:pb-0">
                                    <div class="relative flex-1">
                                        <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                        <input 
                                            x-ref="searchInput"
                                            x-model="query"
                                            @input.debounce.300ms="
                                                if(query.length > 1) {
                                                    fetch('{{ route('api.search.media') }}?query=' + query)
                                                        .then(res => res.json())
                                                        .then(data => searchResults = data)
                                                } else { searchResults = [] }
                                            "
                                            type="text" 
                                            placeholder="Cari media..." 
                                            class="w-full pl-10 pr-4 py-2 bg-gray-100 border-none rounded-xl focus:ring-2 focus:ring-blue-500 text-sm"
                                        >
                                    </div>
                                    <button @click="searchOpen = false; query = ''; searchResults = []" class="text-gray-500 p-2 hover:text-red-500 transition">
                                        <i class="fa-solid fa-xmark text-xl"></i>
                                    </button>
                                </div>

                                <div x-show="searchResults.length > 0" class="mt-4 space-y-1 max-h-[75vh] md:max-h-80 overflow-y-auto custom-scrollbar">
                                    <template x-for="item in searchResults" :key="item.id">
                                        <a :href="'/media/' + item.id" class="flex items-center gap-3 p-3 hover:bg-blue-50 rounded-xl transition group">
                                            <div class="h-10 w-10 rounded-lg bg-blue-600 text-white flex items-center justify-center flex-shrink-0 shadow-sm">
                                                <i class="fa-solid fa-file-invoice"></i>
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-sm font-bold text-gray-800 group-hover:text-blue-600 truncate" x-text="item.nama"></p>
                                                <p class="text-[10px] text-gray-500 truncate" x-text="item.link_media"></p>
                                            </div>
                                            <div class="ml-auto">
                                                <i class="fa-solid fa-chevron-right text-gray-300 text-xs group-hover:text-blue-500 transition"></i>
                                            </div>
                                        </a>
                                    </template>
                                </div>
                            </div>
                        </div>

                        {{-- NOTIFICATION FEATURE --}}
                        <div class="relative" x-data="{ 
                            notifications: [], 
                            fetchNotif() {
                                fetch('{{ route('api.notifications') }}')
                                    .then(res => res.json())
                                    .then(data => { this.notifications = data; })
                                    .catch(err => console.error('Error notif:', err));
                            },
                            init() {
                                this.fetchNotif();
                                setInterval(() => this.fetchNotif(), 60000);
                            }
                        }">
                            <button @click="notifOpen = !notifOpen; searchOpen = false" class="text-gray-400 hover:text-blue-600 p-2 transition relative">
                                <i class="fa-solid fa-bell text-lg md:text-xl"></i>
                                <template x-if="notifications.length > 0">
                                    <span class="absolute top-1.5 right-1.5 flex h-2 w-2">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-2 w-2 bg-red-500"></span>
                                    </span>
                                </template>
                            </button>

                            <div x-show="notifOpen" 
                                 x-cloak
                                 @click.away="notifOpen = false"
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 class="fixed inset-x-4 top-20 md:inset-auto md:absolute md:right-0 md:mt-2 w-auto md:w-80 bg-white rounded-2xl shadow-2xl border border-gray-100 z-50 overflow-hidden">
                                
                                <div class="p-4 border-b border-gray-50 flex justify-between items-center bg-gray-50/50">
                                    <h3 class="text-sm font-bold text-gray-800">Notifikasi</h3>
                                    <span x-show="notifications.length > 0" class="text-[10px] bg-blue-100 text-blue-600 px-2 py-0.5 rounded-full font-bold" x-text="notifications.length + ' Media'"></span>
                                </div>

                                <div class="max-h-[60vh] md:max-h-96 overflow-y-auto custom-scrollbar">
                                    <template x-for="notif in notifications" :key="notif.id">
                                        <a :href="'/media/' + notif.id" class="flex gap-3 p-4 hover:bg-blue-50 transition border-b border-gray-50 group">
                                            <div class="h-10 w-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0 group-hover:bg-white transition shadow-sm">
                                                <i class="fa-solid fa-user-check text-xs"></i>
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <p class="text-xs text-gray-800 leading-relaxed" x-html="notif.message"></p>
                                                <div class="flex flex-wrap items-center gap-x-2 mt-1.5">
                                                    <span class="flex items-center gap-1 text-[9px] text-blue-600 font-bold bg-blue-50 px-1.5 py-0.5 rounded border border-blue-100">
                                                        <i class="fa-solid fa-signature text-[8px]"></i>
                                                        <span x-text="notif.verifikator"></span>
                                                    </span>
                                                    <span class="text-[10px] text-gray-400" x-text="notif.time"></span>
                                                </div>
                                            </div>
                                        </a>
                                    </template>
                                </div>
                            </div>
                        </div>
                        
                        <div class="h-8 w-[1px] bg-gray-200 mx-1 md:mx-0 hidden xs:block"></div>
                        
                        <div class="flex items-center gap-2 md:gap-3 ml-1">
                            <span class="text-gray-700 font-semibold text-xs md:text-sm hidden lg:inline">{{ auth()->user()->name }}</span>
                            <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=2563eb&color=fff" class="h-8 w-8 md:h-9 md:w-9 rounded-full border-2 border-white shadow-sm" alt="Avatar">
                        </div>
                    </div>
                </header>

                {{-- KONTEN UTAMA --}}
                <main class="flex-1 bg-gray-50/50">
                    <div class="p-4 md:p-8">
                        {{ $slot }}
                    </div>
                </main>
            </div>
        </div>
    </body>
</html>