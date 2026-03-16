<x-guest-layout>
    {{-- Header Section --}}
    <div class="mb-6 sm:mb-8 text-left">
        <h2 class="text-2xl sm:text-3xl font-bold text-gray-800 tracking-tight">Lupa Password?</h2>
        <div class="mt-2">
            <p class="text-gray-500 text-sm leading-relaxed">
                Jangan khawatir! Masukkan alamat email Gmail atau akun terdaftar Anda, dan kami akan mengirimkan tautan pemulihan.
            </p>
            <p class="text-gray-500 text-sm mt-2">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="text-blue-600 font-semibold hover:text-blue-800 transition">
                    Daftar Sekarang
                </a>
            </p>
        </div>
    </div>

    {{-- Status Sesi (Pesan Sukses Kirim Email) --}}
    @if (session('status'))
        <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 text-xs sm:text-sm rounded-r-xl animate-pulse">
            <i class="fa-solid fa-circle-check mr-2"></i> {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
        @csrf

        {{-- Input Email --}}
        <div>
            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Alamat Email Terdaftar</label>
            <div class="relative group">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400 group-focus-within:text-blue-600 transition-colors">
                    <i class="fa-regular fa-envelope"></i>
                </span>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus 
                    placeholder="contoh@gmail.com"
                    class="w-full pl-11 pr-4 py-3 text-sm sm:text-base rounded-xl border border-gray-200 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 outline-none transition-all bg-white text-gray-800 shadow-sm" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- Tombol Kirim --}}
        <div class="pt-2">
            <button type="submit" 
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl shadow-lg shadow-blue-200 transition-all transform active:scale-[0.98] uppercase tracking-widest text-xs sm:text-sm">
                Kirim Link Reset ke Email
            </button>
        </div>

        {{-- Kembali ke Login --}}
        <div class="text-center mt-6">
            <a href="{{ route('login') }}" class="group inline-flex items-center gap-2 text-gray-400 hover:text-gray-600 transition-colors duration-300">
                <i class="fa-solid fa-arrow-left text-[10px] transition-transform group-hover:-translate-x-1"></i> 
                <span class="text-sm font-medium">Kembali ke Halaman Login</span>
            </a>
        </div>
    </form>
</x-guest-layout>