<x-guest-layout>
    {{-- Container Header --}}
    <div class="mb-6 sm:mb-8 text-left">
        <h2 class="text-2xl sm:text-3xl font-bold text-gray-800 tracking-tight">Masuk ke Akun Anda</h2>
        <div class="mt-2">
            <p class="text-gray-500 text-sm mb-1">Selamat datang kembali!</p>
            <p class="text-gray-500 text-sm">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="text-blue-600 font-semibold hover:text-blue-800 transition">
                    Daftar Sekarang
                </a>
            </p>
        </div>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-5 sm:space-y-6">
        @csrf

        {{-- Input Email --}}
        <div>
            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Alamat Email</label>
            <div class="relative group">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400 group-focus-within:text-blue-600 transition-colors">
                    <i class="fa-regular fa-envelope"></i>
                </span>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus 
                    class="w-full pl-11 pr-4 py-3 text-sm sm:text-base rounded-xl border border-gray-200 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 outline-none transition-all bg-white text-gray-800 shadow-sm" 
                    placeholder="nama@email.com" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- Input Password --}}
        <div class="mt-4">
            <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
            <div class="relative group">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400 group-focus-within:text-blue-600 transition-colors">
                    <i class="fa-solid fa-lock"></i>
                </span>
                <input id="password" name="password" type="password" required 
                    class="w-full pl-11 pr-12 py-3 text-sm sm:text-base rounded-xl border border-gray-200 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 outline-none transition-all bg-white text-gray-800 shadow-sm" 
                    placeholder="••••••••" />
                
                {{-- Tombol Toggle Mata (Lihat Password) --}}
                <button type="button" onclick="togglePasswordVisibility()" class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400 hover:text-blue-600 transition-colors">
                    <i id="password-icon" class="fa-solid fa-eye"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        {{-- Checkbox Remember Me --}}
        <div class="flex items-center">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500 w-4 h-4" name="remember">
                <span class="ms-2 text-sm text-gray-600">Ingat saya</span>
            </label>
        </div>

        {{-- Tombol Login --}}
        <div class="pt-2">
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 sm:py-4 rounded-xl shadow-lg shadow-blue-200 transition-all transform active:scale-[0.98] uppercase tracking-widest text-xs sm:text-sm">
                LOG IN
            </button>
        </div>

        {{-- Link Kembali --}}
        <div class="text-center mt-6 sm:mt-8">
            <a href="/" class="group inline-flex items-center gap-2 text-gray-400 hover:text-blue-500 no-underline transition-colors duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 sm:h-5 sm:w-5 transition-transform group-hover:-translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span class="text-sm sm:text-[15px] font-medium tracking-wide">Kembali ke Beranda</span>
            </a>
        </div>
    </form>

    {{-- Script JavaScript untuk Toggle Password --}}
    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const passwordIcon = document.getElementById('password-icon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                passwordIcon.classList.remove('fa-eye');
                passwordIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                passwordIcon.classList.remove('fa-eye-slash');
                passwordIcon.classList.add('fa-eye');
            }
        }
    </script>

    {{-- SweetAlert2 Notif --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if (session('success'))
        <script>
            Swal.fire({
                title: '<span class="text-lg sm:text-xl font-bold text-gray-800">Berhasil!</span>',
                text: "{{ session('success') }}",
                icon: 'success',
                confirmButtonColor: '#2563eb',
                confirmButtonText: 'Sip, Mengerti!',
                customClass: {
                    popup: 'rounded-[1.5rem] sm:rounded-3xl shadow-2xl',
                    confirmButton: 'rounded-xl px-6 py-2 sm:px-8 sm:py-3 font-bold'
                },
                width: window.innerWidth < 640 ? '90%' : '400px'
            });
        </script>
    @endif
</x-guest-layout>