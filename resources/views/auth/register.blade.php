<x-guest-layout>
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-800 tracking-tight">Daftar Akun Baru</h2>
        <div class="mt-2">
            <p class="text-gray-500 text-sm mb-1">Silakan lengkapi data diri Anda untuk bergabung dengan SIVEMAS.</p>
            <p class="text-gray-500 text-sm">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="text-blue-600 font-semibold hover:text-blue-800 transition">
                    Masuk Sekarang
                </a>
            </p>
        </div>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        {{-- Nama Lengkap --}}
        <div>
            <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
            <div class="relative group">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400 group-focus-within:text-blue-600">
                    <i class="fa-regular fa-user"></i>
                </span>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus 
                    class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 outline-none transition-all bg-white text-gray-800" 
                    placeholder="Masukkan nama lengkap Anda" />
            </div>
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        {{-- Email --}}
        <div>
            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Alamat Email</label>
            <div class="relative group">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400 group-focus-within:text-blue-600">
                    <i class="fa-regular fa-envelope"></i>
                </span>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required 
                    class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 outline-none transition-all bg-white text-gray-800" 
                    placeholder="nama@email.com" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- Password --}}
        <div>
            <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
            <div class="relative group">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400 group-focus-within:text-blue-600">
                    <i class="fa-solid fa-lock"></i>
                </span>
                <input id="password" name="password" type="password" required autocomplete="new-password"
                    class="w-full pl-11 pr-12 py-3 rounded-xl border border-gray-200 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 outline-none transition-all bg-white text-gray-800" 
                    placeholder="••••••••" />
                
                {{-- Toggle Password Utama --}}
                <button type="button" onclick="toggleVisibility('password', 'eye-password')" class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400 hover:text-blue-600">
                    <i id="eye-password" class="fa-solid fa-eye"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        {{-- Konfirmasi Password --}}
        <div>
            <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">Konfirmasi Password</label>
            <div class="relative group">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400 group-focus-within:text-blue-600">
                    <i class="fa-solid fa-lock"></i>
                </span>
                <input id="password_confirmation" name="password_confirmation" type="password" required 
                    class="w-full pl-11 pr-12 py-3 rounded-xl border border-gray-200 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 outline-none transition-all bg-white text-gray-800" 
                    placeholder="Ulangi password" />
                
                {{-- Toggle Konfirmasi Password --}}
                <button type="button" onclick="toggleVisibility('password_confirmation', 'eye-confirm')" class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400 hover:text-blue-600">
                    <i id="eye-confirm" class="fa-solid fa-eye"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="pt-4">
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl shadow-lg transition-all transform active:scale-[0.98] uppercase tracking-widest text-sm">
                REGISTER
            </button>
        </div>

        <div class="text-center mt-6">
            <a href="/" class="group inline-flex items-center gap-2 text-[#94a3b8] hover:text-blue-500 no-underline transition-colors duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-transform group-hover:-translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span class="text-[15px] font-medium tracking-wide">Kembali ke Beranda</span>
            </a>
        </div>
    </form>

    {{-- Script untuk Toggle Password --}}
    <script>
        function toggleVisibility(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</x-guest-layout>