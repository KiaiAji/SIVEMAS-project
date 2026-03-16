<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panduan - SIVEMAS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon" type="image/png" href="{{ asset('images/logo pemprov bengkulu.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        #sidebar { transition: transform 0.3s ease-in-out; }
    </style>
</head>
<body class="bg-gray-50 overflow-x-hidden">

    <div id="sidebar-overlay" class="fixed inset-0 bg-black/60 z-[60] hidden backdrop-blur-sm"></div>

    {{-- SIDEBAR MOBILE --}}
    <div id="sidebar" class="fixed top-0 left-0 h-full w-72 bg-blue-900 z-[70] shadow-2xl transform -translate-x-full flex flex-col p-6 text-white md:hidden">
        <div class="flex justify-between items-center mb-10 border-b border-white/10 pb-5">
            <div class="flex items-center gap-2">
                <img src="{{ asset('images/logo pemprov bengkulu.png') }}" class="h-8 w-auto">
                <span class="font-bold text-lg tracking-tight">SIVEMAS</span>
            </div>
            <button id="close-sidebar" class="text-2xl hover:text-blue-300 transition">&times;</button>
        </div>
        
        <nav class="flex flex-col gap-6 font-medium">
            <a href="{{ route('welcome') }}" class="flex items-center gap-3 hover:text-blue-300 transition px-2 py-1 {{ request()->routeIs('welcome') ? 'text-blue-300' : '' }}">
                <i class="fas fa-home w-5"></i> Beranda
            </a>
            <a href="{{ route('panduan') }}" class="flex items-center gap-3 hover:text-blue-300 transition px-2 py-1 {{ request()->routeIs('panduan') ? 'text-blue-300' : '' }}">
                <i class="fas fa-book w-5"></i> Panduan
            </a>
            
            <hr class="border-white/10 my-4">
            
            <div class="flex flex-col gap-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-sm font-semibold border border-white/40 px-6 py-3 rounded-xl hover:bg-white hover:text-blue-900 transition text-center backdrop-blur-sm">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-semibold border border-white/40 px-5 py-3 rounded-xl hover:bg-white hover:text-blue-900 transition text-center backdrop-blur-sm">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="text-sm font-semibold border border-white/40 px-5 py-3 rounded-xl hover:bg-white hover:text-blue-900 transition text-center backdrop-blur-sm">Register</a>
                        @endif
                    @endauth
                @endif
            </div>
        </nav>
    </div>

    <header class="relative min-h-[80vh] flex flex-col overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" 
                 class="w-full h-full object-cover" alt="Background">
            <div class="absolute inset-0 bg-blue-900/80 backdrop-blur-[2px]"></div> 
        </div>

        {{-- NAVBAR DESKTOP --}}
        <nav class="relative z-20 flex justify-between items-center px-4 md:px-12 py-6 text-white w-full">
            <button id="open-sidebar" class="md:hidden text-xl p-2.5 bg-white/10 rounded-xl backdrop-blur-md border border-white/20">
                <i class="fas fa-bars"></i>
            </button>

            <div class="flex items-center gap-3">
                <div class="bg-white/10 p-1.5 rounded-lg backdrop-blur-md border border-white/20 shrink-0">
                    <img src="{{ asset('images/logo pemprov bengkulu.png') }}" alt="Logo" class="h-8 md:h-10 w-auto object-contain">
                </div>
                <div class="min-w-0 hidden sm:block">
                    <h1 class="font-bold text-lg md:text-xl uppercase truncate">SIVEMAS</h1>
                    <p class="text-[7px] md:text-[9px] uppercase tracking-[0.2em] opacity-80 text-blue-100">Dinas Kominfo & Statistik</p>
                </div>
            </div>
            
            <div class="hidden md:flex justify-center items-center gap-8 lg:gap-10 text-sm font-medium">
                <a href="{{ route('welcome') }}" class="hover:text-blue-300 transition {{ request()->routeIs('welcome') ? 'border-b-2 border-blue-400 pb-1' : '' }}">Beranda</a>
                <a href="{{ route('panduan') }}" class="hover:text-blue-300 transition {{ request()->routeIs('panduan') ? 'border-b-2 border-blue-400 pb-1' : '' }}">Panduan</a>
            </div>

            <div class="hidden md:flex justify-end items-center gap-3">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-xs md:text-sm font-semibold border border-white/40 px-6 py-2 rounded-xl hover:bg-white hover:text-blue-900 transition backdrop-blur-sm">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-xs md:text-sm font-semibold border border-white/40 px-4 md:px-5 py-2.5 rounded-xl hover:bg-white hover:text-blue-900 transition backdrop-blur-sm">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="text-xs md:text-sm font-semibold border border-white/40 px-4 md:px-5 py-2.5 rounded-xl hover:bg-white hover:text-blue-900 transition backdrop-blur-sm">Register</a>
                        @endif
                    @endauth
                @endif
            </div>
            <div class="md:hidden w-10"></div>
        </nav>

        {{-- HERO SECTION PANDUAN --}}
        <div class="relative z-10 flex-grow flex flex-col items-center justify-center text-center px-4 md:px-6 pb-48 pt-12 md:pt-20">
            {{-- BADGE DISAMAKAN DENGAN WELCOME --}}
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-500/20 border border-blue-400/30 text-blue-200 text-[9px] md:text-xs font-semibold mb-6 backdrop-blur-md">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
                </span>
                Alur Kerja & Panduan Verifikasi
            </div>
            
            <h2 class="text-2xl sm:text-3xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight max-w-5xl">
                Alur Verifikasi Dokumen <br class="hidden md:block">
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-300 to-blue-500">Media Massa</span> SIVEMAS
            </h2>
        </div>
    </header>

    {{-- KONTEN PANDUAN --}}
    <section class="relative z-30 -mt-32 md:-mt-40 px-6 pb-20">
        <div class="max-w-6xl mx-auto space-y-8">
            <div class="bg-white p-8 md:p-10 rounded-[2.5rem] shadow-xl border border-gray-100 flex flex-col md:flex-row gap-8 items-center group hover:border-blue-200 transition-all">
                <div class="w-20 h-20 bg-blue-50 text-blue-600 rounded-[2rem] flex items-center justify-center shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-all text-3xl font-black">1</div>
                <div>
                    <h3 class="text-xl md:text-2xl font-bold text-gray-800 mb-4">Pengiriman Dokumen Fisik</h3>
                    <p class="text-gray-500 leading-relaxed text-sm md:text-base">Media Massa mengirimkan seluruh dokumen yang diperlukan dalam bentuk cetak (kertas/offline) langsung ke <strong>Bidang Hubungan Media dan TIK</strong>.</p>
                </div>
            </div>

            <div class="bg-white p-8 md:p-10 rounded-[2.5rem] shadow-xl border border-gray-100 flex flex-col md:flex-row gap-8 items-center group hover:border-blue-200 transition-all">
                <div class="w-20 h-20 bg-blue-50 text-blue-600 rounded-[2rem] flex items-center justify-center shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-all text-3xl font-black">2</div>
                <div>
                    <h3 class="text-xl md:text-2xl font-bold text-gray-800 mb-4">Pemeriksaan Berkas</h3>
                    <p class="text-gray-500 leading-relaxed text-sm md:text-base">Berkas dokumen yang telah diterima kemudian diperiksa secara teliti oleh anggota tim atau petugas berwenang di bidang terkait untuk memastikan keabsahan data.</p>
                </div>
            </div>

            <div class="bg-white p-8 md:p-10 rounded-[2.5rem] shadow-xl border border-gray-100 flex flex-col md:flex-row gap-8 items-center group hover:border-blue-200 transition-all">
                <div class="w-20 h-20 bg-blue-50 text-blue-600 rounded-[2rem] flex items-center justify-center shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-all text-3xl font-black">3</div>
                <div class="flex-grow">
                    <h3 class="text-xl md:text-2xl font-bold text-gray-800 mb-4">Verifikasi Digital (SIVEMAS)</h3>
                    <p class="text-gray-500 leading-relaxed text-sm md:text-base mb-6">Petugas akan melakukan input verifikasi pada website SIVEMAS. Dokumen yang tersedia akan diberi ceklist <span class="text-green-600 font-bold uppercase">"Ada"</span>, sedangkan yang belum lengkap akan diberi ceklist <span class="text-red-600 font-bold uppercase">"Tidak"</span>.</p>
                    
                    <div class="bg-blue-50 border border-blue-100 p-6 rounded-2xl flex items-start gap-4">
                        <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-blue-600 shadow-sm shrink-0">
                            <i class="fas fa-file-pdf"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-blue-900 text-sm mb-1">Fitur Cetak Laporan</h4>
                            <p class="text-blue-700/80 text-xs leading-relaxed">Setelah proses verifikasi selesai, sistem akan secara otomatis menyediakan fitur <strong>Cetak Laporan PDF</strong> sebagai bukti resmi hasil verifikasi media massa.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- FOOTER SECTION --}}
    <footer class="bg-white border-t border-gray-100 pt-16 pb-8 px-6">
        <div class="max-w-6xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 mb-12 text-left">
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/logo pemprov bengkulu.png') }}" alt="Logo" class="h-12 w-auto">
                        <div>
                            <h4 class="font-bold text-gray-800 text-lg leading-tight tracking-tight">DISKOMINFOTIK</h4>
                            <p class="text-[10px] uppercase tracking-widest text-blue-600 font-bold">Provinsi Bengkulu</p>
                        </div>
                    </div>
                    <p class="text-gray-500 text-sm leading-relaxed">
                        Sistem Informasi Verifikasi Kerja Sama Media Massa Dinas Komunikasi, Informatika, dan Statistik Provinsi Bengkulu.
                    </p>
                    <div class="flex gap-4 pt-2">
                        <a href="https://web.facebook.com/pages/Diskominfotik%20Provinsi%20Bengkulu/178227086074821/?locale=id_ID" class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center hover:bg-blue-600 hover:text-white transition-all"><i class="fab fa-facebook-f text-xs"></i></a>
                        <a href="https://www.instagram.com/diskominfotikbengkulu/" class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center hover:bg-blue-600 hover:text-white transition-all"><i class="fab fa-instagram text-xs"></i></a>
                    </div>
                </div>

                <div class="space-y-5">
                    <h4 class="text-gray-800 font-bold text-sm uppercase tracking-widest border-l-4 border-blue-600 pl-3">Hubungi Kami</h4>
                    <ul class="space-y-4">
                        <li class="flex gap-4 items-start text-sm text-gray-600">
                            <i class="fas fa-map-marker-alt text-blue-600 mt-1"></i>
                            <span>Jl. Basuki Rahmat No.6, Sawah Lebar Baru, Kec. Ratu Agung, Kota Bengkulu, Bengkulu 38222</span>
                        </li>
                        <li class="flex gap-4 items-start text-sm text-gray-600">
                            <i class="fas fa-phone-alt text-blue-600 mt-1"></i>
                            <span>(0736) 7325176</span>
                        </li>
                        <li class="flex gap-4 items-start text-sm text-gray-600">
                            <i class="fas fa-envelope text-blue-600 mt-1"></i>
                            <span>diskominfo@bengkuluprov.go.id</span>
                        </li>
                    </ul>
                </div>

                <div class="space-y-5">
                    <h4 class="text-gray-800 font-bold text-sm uppercase tracking-widest border-l-4 border-blue-600 pl-3">Link Terkait</h4>
                    <ul class="space-y-3">
                        <li><a href="https://bengkuluprov.go.id" target="_blank" class="text-sm text-gray-500 hover:text-blue-600 hover:underline transition-all">Pemerintah Provinsi Bengkulu</a></li>
                        <li><a href="https://diskominfotik.bengkuluprov.go.id" target="_blank" class="text-sm text-gray-500 hover:text-blue-600 hover:underline transition-all">Diskominfotik Provinsi Bengkulu</a></li>
                        <li><a href="{{ route('panduan') }}" class="text-sm text-gray-500 hover:text-blue-600 hover:underline transition-all">Panduan Penggunaan</a></li>
                        <li><a href="{{ route('statistik') }}" class="text-sm text-gray-500 hover:text-blue-600 hover:underline transition-all">Statistik Media</a></li>
                    </ul>
                </div>
            </div>

            <div class="pt-8 border-t border-gray-100 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-gray-400 text-[10px] md:text-xs uppercase tracking-widest">
                    &copy; 2026 Dinas Komunikasi, Informatika, dan Statistik Provinsi Bengkulu
                </p>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <p class="text-gray-400 text-[10px] uppercase font-bold tracking-tighter">Server Online</p>
                </div>
            </div>
        </div>
    </footer>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        const openBtn = document.getElementById('open-sidebar');
        const closeBtn = document.getElementById('close-sidebar');

        function toggleSidebar() {
            const isClosed = sidebar.classList.contains('-translate-x-full');
            if (isClosed) {
                sidebar.classList.replace('-translate-x-full', 'translate-x-0');
                overlay.classList.remove('hidden');
            } else {
                sidebar.classList.replace('translate-x-0', '-translate-x-full');
                overlay.classList.add('hidden');
            }
        }

        openBtn.onclick = toggleSidebar;
        closeBtn.onclick = toggleSidebar;
        overlay.onclick = toggleSidebar;
    </script>
</body>
</html>