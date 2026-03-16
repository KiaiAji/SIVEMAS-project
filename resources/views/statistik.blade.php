<x-stat-layout>
    <div class="w-full max-w-4xl mx-auto bg-white rounded-[3rem] shadow-2xl p-8 md:p-12 relative overflow-hidden border border-gray-100">
        <div class="absolute top-0 right-0 w-64 h-64 bg-blue-50 rounded-full -mr-32 -mt-32 opacity-50"></div>
        
        <div class="relative z-10 grid grid-cols-1 md:grid-cols-2 gap-12 md:gap-8 items-center">
            
            {{-- Media Sudah Kerjasama --}}
            <div class="space-y-4 text-center md:text-left border-b md:border-b-0 md:border-r border-slate-100 pb-8 md:pb-0 md:pr-8">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Media Terverifikasi</p>
                <div class="flex items-center justify-center md:justify-start gap-4">
                    <span class="text-7xl font-black text-emerald-500 tracking-tighter">
                        {{ $mediaKerjasama }}
                    </span>
                    <div class="text-left">
                        <p class="text-slate-800 font-bold leading-none">Media Massa</p>
                        <p class="text-[10px] text-emerald-600 font-black uppercase">Verified</p>
                    </div>
                </div>
                <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                    @php $persenLengkap = $totalMedia > 0 ? ($mediaKerjasama / $totalMedia) * 100 : 0; @endphp
                    <div class="bg-emerald-500 h-full transition-all duration-1000" style="width: {{ $persenLengkap }}%"></div>
                </div>
            </div>

            {{-- Media Dalam Proses --}}
            <div class="space-y-4 text-center md:text-left md:pl-8">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Belum Terverifikasi</p>
                <div class="flex items-center justify-center md:justify-start gap-4">
                    <span class="text-7xl font-black text-blue-600 tracking-tighter">
                        {{ $mediaProses }}
                    </span>
                    <div class="text-left">
                        <p class="text-slate-800 font-bold leading-none">Media Massa</p>
                        <p class="text-[10px] text-blue-600 font-black uppercase">Pending</p>
                    </div>
                </div>
                <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                    @php $persenProses = $totalMedia > 0 ? ($mediaProses / $totalMedia) * 100 : 0; @endphp
                    <div class="bg-blue-600 h-full transition-all duration-1000" style="width: {{ $persenProses }}%"></div>
                </div>
            </div>
        </div>

        <div class="mt-12 pt-8 border-t border-slate-50 flex justify-between items-center">
            <p class="text-sm font-bold text-slate-500">Total Database Media: {{ $totalMedia }}</p>
            <p class="text-[10px] text-blue-400 font-bold uppercase tracking-[0.3em]">Terupdate Otomatis</p>
        </div>
    </div>
</x-stat-layout>