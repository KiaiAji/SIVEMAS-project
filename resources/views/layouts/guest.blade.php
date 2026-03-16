<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SIVEMAS - Login</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo pemprov bengkulu.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<style>
    @media (max-width: 640px) {
    .sm\:left-\[-20px\] {
        left: -25px;
    }
}
</style>
<body class="font-sans antialiased bg-white">
    <div class="min-h-screen flex relative">
        
        <div class="absolute lg:left-9 md:left-1 sm:left-[-20px] justify-start mb-8  w-full lg:w-[40%]">
            <img src="{{ asset('images/sivermas no bg.png') }}" 
                 alt="Logo SIVEMAS" 
                 class="h-52 w-auto object-contain">
        </div>

        <div class="w-full lg:w-[40%] mt-28 flex flex-col justify-center px-8 md:px-16 lg:px-24 py-10 bg-white">
            

            <div class="w-full">
                {{ $slot }}
            </div>

            <div class="mt-auto pt-10 text-gray-400 text-[10px] text-center lg:text-left uppercase tracking-widest">
                © 2026 Dinas Komunikasi, Informatika, dan Statistik
            </div>
        </div>

        <div class="hidden lg:flex lg:w-[60%] relative overflow-hidden">
            <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=2070" 
                 class="absolute inset-0 w-full h-full object-cover" alt="Background">
            
            <div class="absolute inset-0 bg-gradient-to-t from-blue-900/90 via-blue-900/20 to-transparent"></div>

            <div class="absolute bottom-20 left-16 right-16 text-white">
                <p class="text-sm font-semibold tracking-widest uppercase mb-2 opacity-80">Sistem Informasi Verifikasi</p>
                <h2 class="text-5xl font-bold leading-tight mb-4 italic">
                    "Verifikasi Cepat, Kerjasama <br>Media Lebih Akurat."
                </h2>
                <p class="text-lg opacity-90 border-l-4 border-blue-500 pl-4">
                    Pemerintah Provinsi Bengkulu
                </p>
            </div>
        </div>
    </div>
</body>
</html>