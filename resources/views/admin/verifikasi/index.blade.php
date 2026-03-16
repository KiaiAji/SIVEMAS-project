@section('title', 'Verifikasi Dokumen')

<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 md:py-8 space-y-6 md:space-y-10">
        
        {{-- Header Section --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 text-center md:text-left">
            <div>
                <h1 class="text-xl md:text-3xl font-black text-slate-800 tracking-tight uppercase">Daftar Verifikasi Dokumen</h1>
                <p class="text-xs md:text-sm text-slate-500 mt-1">Kelola status kelengkapan berkas dan validasi data media massa.</p>
            </div>
        </div>

        {{-- Navigasi Tab --}}
        <div class="flex bg-slate-100 p-1 md:p-1.5 rounded-full md:rounded-[2.5rem] w-full md:w-fit mx-auto shadow-inner border border-slate-200 overflow-hidden">
            @foreach(['ONLINE' => 'blue', 'CETAK' => 'emerald', 'ELEKTRONIK' => 'purple'] as $label => $color)
                <a href="{{ route('verifikasi.index', ['tab' => $label]) }}" 
                   class="flex-1 md:flex-none text-center px-4 md:px-10 py-2.5 rounded-full text-[10px] md:text-xs font-black uppercase tracking-wider transition-all duration-300 {{ strtoupper($tab) === $label ? 'bg-white shadow-md text-'.$color.'-600' : 'text-slate-500 hover:text-slate-700' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        @php
            $currentStyle = [
                'ONLINE' => ['icon' => 'globe', 'color' => 'blue', 'code' => 'ONL'],
                'CETAK' => ['icon' => 'newspaper', 'color' => 'emerald', 'code' => 'CET'],
                'ELEKTRONIK' => ['icon' => 'tv', 'color' => 'purple', 'code' => 'ELE']
            ][strtoupper($tab)] ?? ['icon' => 'globe', 'color' => 'blue', 'code' => 'ONL'];
        @endphp

        {{-- Area Konten --}}
        <div class="space-y-6">
            <div class="flex items-center gap-4 ml-2 border-b border-slate-100 pb-4">
                <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl md:rounded-2xl bg-{{ $currentStyle['color'] }}-50 text-{{ $currentStyle['color'] }}-600 flex items-center justify-center shadow-sm">
                    <i class="fa-solid fa-{{ $currentStyle['icon'] }} text-base md:text-lg"></i>
                </div>
                <div>
                    <h2 class="text-lg md:text-xl font-black text-slate-800 uppercase tracking-tight">Verifikasi Media {{ ucfirst(strtolower($tab)) }}</h2>
                    <p class="text-[9px] md:text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                        TOTAL DATA: {{ $media->total() }} MEDIA
                    </p>
                </div>
            </div>

            {{-- List Media --}}
            <div class="space-y-4">
                @forelse($media as $item)
                    @php
                        $displayId = $media->total() - (($media->currentPage() - 1) * $media->perPage() + $loop->index);
                        $totalDok = $item->dokumen->count();
                        $dokLengkap = $item->dokumen->where('status', 'ada')->count();
                        $isLengkap = ($totalDok > 0 && $dokLengkap == $totalDok);
                        
                        // Logika Verifikator & Otoritas
                        $firstDoc = $item->dokumen->first();
                        $verifierName = ($firstDoc && $firstDoc->verifier) ? $firstDoc->verifier->name : null;
                        $verifierId = ($firstDoc) ? $firstDoc->verifier_id : null;
                        
                        $isAdmin = Auth::user()->role === 'admin';
                        $isMyTask = ($verifierId === Auth::id());
                    @endphp

                    <div class="bg-white px-6 py-6 md:px-10 md:py-6 rounded-3xl md:rounded-[4rem] shadow-sm border border-slate-100 flex flex-col lg:flex-row lg:items-center justify-between gap-6 hover:shadow-md hover:border-{{ $currentStyle['color'] }}-200 transition-all duration-300">
                        
                        {{-- Sisi Kiri: Identitas --}}
                        <div class="flex-1 md:min-w-[250px]">
                            <div class="flex flex-col">
                                <h3 class="text-lg md:text-xl font-black text-slate-700 uppercase tracking-tight leading-tight">{{ $item->nama }}</h3>
                                <span class="text-[11px] md:text-xs font-bold text-{{ $currentStyle['color'] }}-600 uppercase mt-1">{{ $item->nama_perusahaan ?? 'Perusahaan Belum Diatur' }}</span>
                                <span class="text-[8px] md:text-[9px] text-slate-400 font-bold tracking-[0.2em] uppercase mt-2">
                                    ID: #{{ $currentStyle['code'] }}-{{ str_pad($displayId, 3, '0', STR_PAD_LEFT) }}
                                </span>
                            </div>
                        </div>

                        {{-- Tengah: Status --}}
                        <div class="flex-1 lg:border-l border-slate-100 lg:pl-10">
                            <div class="flex flex-col gap-1">
                                <span class="text-[8px] md:text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Status Kelengkapan</span>
                                @if($isLengkap)
                                    <div class="flex items-center gap-2 text-emerald-600">
                                        <i class="fa-solid fa-circle-check text-[10px]"></i>
                                        <span class="text-xs font-black uppercase tracking-tight">Sudah Lengkap</span>
                                    </div>
                                @else
                                    <div class="flex items-center gap-2 text-rose-500">
                                        <i class="fa-solid fa-circle-exclamation text-[10px]"></i>
                                        <span class="text-xs font-black uppercase tracking-tight">Belum Lengkap ({{ $dokLengkap }}/{{ $totalDok }})</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Tengah: Verifikator --}}
                        <div class="flex-1 lg:border-l border-slate-100 lg:pl-10">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full {{ $verifierName ? 'bg-blue-50 text-blue-600' : 'bg-slate-50 text-slate-300' }} flex items-center justify-center border border-slate-100">
                                    <i class="fa-solid fa-user-check text-[10px]"></i>
                                </div>
                                <div class="flex flex-col">
                                    @if($verifierName)
                                        <span class="text-xs font-black text-slate-700 uppercase leading-none">{{ $verifierName }}</span>
                                    @else
                                        <span class="text-xs font-bold text-slate-300 italic uppercase leading-none tracking-tighter">Belum Ada</span>
                                    @endif
                                    <span class="text-[9px] text-slate-400 font-bold uppercase mt-1">Petugas Verifikasi</span>
                                </div>
                            </div>
                        </div>

                        {{-- Sisi Kanan: Action --}}
                        <div class="flex items-center gap-3 pt-4 border-t border-slate-50 lg:pt-0 lg:border-none">
                            {{-- Tombol Verifikasi --}}
                            <a href="{{ route('verifikasi.show', [$item->id, 'tab' => strtoupper($tab)]) }}" 
                               class="flex-1 md:flex-none w-full md:w-11 h-11 flex items-center justify-center rounded-2xl bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition-all shadow-sm">
                                <i class="fa-solid fa-user-gear text-sm"></i>
                            </a>

                            {{-- Tombol PDF dengan Proteksi --}}
                            @if($isAdmin || $isMyTask)
                                <a href="{{ route('media.laporan.pdf', $item->id) }}" 
                                   class="flex-1 md:flex-none w-full md:w-11 h-11 flex items-center justify-center rounded-2xl bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition-all shadow-sm">
                                    <i class="fa-solid fa-file-pdf text-sm"></i>
                                </a>
                            @else
                                <button type="button" 
                                        onclick="Swal.fire({
                                            icon: 'warning',
                                            title: 'Akses Terbatas',
                                            text: 'Hanya Admin atau Verifikator ({{ $verifierName ?? 'Petugas Terpilih' }}) yang dapat mencetak laporan ini.',
                                            confirmButtonColor: '#64748b',
                                            customClass: { popup: 'rounded-[2rem]' }
                                        })"
                                        class="flex-1 md:flex-none w-full md:w-11 h-11 flex items-center justify-center rounded-2xl bg-slate-50 text-slate-300 border border-slate-100 cursor-default shadow-inner">
                                    <i class="fa-solid fa-lock text-sm"></i>
                                </button>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="bg-white p-8 md:p-12 rounded-3xl md:rounded-[4rem] border-2 border-dashed border-slate-100 text-center">
                        <i class="fa-solid fa-folder-open text-slate-200 text-3xl mb-3 block"></i>
                        <p class="text-slate-400 text-[10px] md:text-xs font-bold italic uppercase tracking-widest">Tidak ada data media {{ $tab }} untuk diverifikasi</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Pagination --}}
        @if ($media->hasPages())
            <div class="mt-8 md:mt-12 bg-white px-6 py-5 md:px-10 md:py-5 rounded-3xl md:rounded-[4rem] shadow-sm border border-slate-100 flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="text-[9px] md:text-[10px] font-bold text-slate-400 uppercase tracking-[0.15em] text-center md:text-left">
                    Showing <span class="text-slate-700">{{ $media->firstItem() }}</span> to 
                    <span class="text-slate-700">{{ $media->lastItem() }}</span> of 
                    <span class="text-slate-700">{{ $media->total() }}</span> results
                </div>

                <nav class="flex items-center gap-1 md:gap-2">
                    {{-- Navigasi Manual Pagination Laravel --}}
                    {{ $media->appends(['tab' => $tab])->links() }}
                </nav>
            </div>
        @endif
    </div>

    {{-- Script SweetAlert2 untuk Menangkap Error dari Controller --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if(session('error_akses'))
                Swal.fire({
                    icon: 'error',
                    title: 'Otoritas Tidak Sah',
                    text: "{{ session('error_akses') }}",
                    confirmButtonColor: '#ef4444',
                    customClass: {
                        popup: 'rounded-[2rem]',
                        confirmButton: 'rounded-xl px-6 py-2 text-xs font-black uppercase tracking-widest'
                    }
                });
            @endif
        });
    </script>
</x-app-layout>