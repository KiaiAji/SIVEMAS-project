<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIVEMAS - Statistik Publik</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon" type="image/png" href="{{ asset('images/logo pemprov bengkulu.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 antialiased overflow-x-hidden">
    <header class="relative min-h-[60vh] flex flex-col overflow-hidden">
        {{-- Background Image Identik dengan Welcome --}}
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" class="w-full h-full object-cover" alt="Background">
            <div class="absolute inset-0 bg-blue-900/80 backdrop-blur-[2px]"></div> 
        </div>

        {{-- Brand SIVEMAS Pojok Kiri Atas (Identik Welcome) --}}
        <nav class="relative z-20 flex justify-between items-center px-4 md:px-12 py-6 text-white w-full">
            <div class="flex items-center gap-3">
                <div class="bg-white/10 p-1.5 rounded-lg backdrop-blur-md border border-white/20 shrink-0">
                    <img src="{{ asset('images/logo pemprov bengkulu.png') }}" alt="Logo" class="h-8 md:h-10 w-auto object-contain">
                </div>
                <div class="min-w-0">
                    <h1 class="font-bold text-lg md:text-xl uppercase truncate leading-tight">SIVEMAS</h1>
                    <p class="text-[7px] md:text-[9px] uppercase tracking-[0.2em] opacity-80 text-blue-100">Dinas Kominfo & Statistik</p>
                </div>
            </div>

            <a href="{{ route('welcome') }}" class="text-xs md:text-sm font-semibold border border-white/40 px-4 py-2 rounded-xl hover:bg-white hover:text-blue-900 transition backdrop-blur-sm">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
        </nav>

        {{-- Judul Halaman --}}
        <div class="relative z-10 flex-grow flex flex-col items-center justify-center text-center px-4 pb-20">
            <h2 class="text-3xl md:text-5xl font-bold text-white mb-2 leading-tight">
                Statistik <span class="text-blue-300">Data Publik</span>
            </h2>
            <p class="text-blue-100 text-xs md:text-sm opacity-80 uppercase tracking-widest">Sistem Informasi Verifikasi Media Massa</p>
        </div>
    </header>

    <main class="relative z-30 -mt-24 px-6 pb-20">
        {{ $slot }}
    </main>
</body>
</html>