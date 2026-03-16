<x-app-layout>
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-[#1e3a8a] tracking-tight">
                Sistem Informasi Verifikasi Kerjasama Media Massa
            </h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-[#2563eb] p-6 rounded-2xl shadow-lg text-white relative overflow-hidden transition-all hover:shadow-blue-200">
                <div class="relative z-10">
                    <p class="text-sm opacity-80 font-medium">Total Media Massa</p>
                    <p class="text-4xl font-bold mt-2">{{ $totalMedia }}</p>
                </div>
                <i class="fa-solid fa-chart-simple absolute -right-2 -bottom-2 text-7xl opacity-10"></i>
            </div>

            <div class="bg-[#10b981] p-6 rounded-2xl shadow-lg text-white relative overflow-hidden transition-all hover:shadow-emerald-200">
                <div class="relative z-10">
                    <p class="text-sm opacity-80 font-medium">Dokumen Lengkap</p>
                    <p class="text-4xl font-bold mt-2">{{ $dokumenLengkap }}</p>
                </div>
                <i class="fa-solid fa-check-double absolute -right-2 -bottom-2 text-7xl opacity-10"></i>
            </div>

            <div class="bg-[#ef4444] p-6 rounded-2xl shadow-lg text-white relative overflow-hidden transition-all hover:shadow-red-200">
                <div class="relative z-10">
                    <p class="text-sm opacity-80 font-medium">Belum Lengkap</p>
                    <p class="text-4xl font-bold mt-2">{{ $belumLengkap }}</p>
                </div>
                <i class="fa-solid fa-clock absolute -right-2 -bottom-2 text-7xl opacity-10"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-50">
                <h3 class="font-bold text-gray-800 text-lg">Ringkasan Verifikasi</h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 text-gray-400 text-[11px] uppercase font-bold tracking-widest">
                        <tr>
                            <th class="px-6 py-4">No.</th>
                            <th class="px-6 py-4">Nama Media</th>
                            <th class="px-6 py-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-gray-600">
                        @forelse($daftarMedia as $index => $media)
                        <tr class="hover:bg-blue-50/40 transition-colors">
                            <td class="px-6 py-4 text-sm font-medium">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 text-sm font-bold text-gray-800">{{ $media->nama }}</td>
                            <td class="px-6 py-4">
                                @if($media->isLengkap())
                                    <span class="bg-emerald-100 text-emerald-600 px-3 py-1 rounded-full text-[10px] font-bold uppercase">Lengkap</span>
                                @else
                                    <span class="bg-rose-100 text-rose-600 px-3 py-1 rounded-full text-[10px] font-bold uppercase">Belum Lengkap</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-6 py-12 text-center text-gray-400 italic">Belum ada data media massa.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>