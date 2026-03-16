@section('title', 'Verifikasi Dokumen - ' . $media->nama)

<x-app-layout>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8 relative">
        
        <div class="absolute top-0 right-0 -mt-20 -mr-20 w-96 h-96 bg-blue-100 rounded-full blur-[120px] opacity-50 -z-10"></div>
        <div class="absolute bottom-0 left-0 -mb-20 -ml-20 w-96 h-96 bg-indigo-50 rounded-full blur-[120px] opacity-50 -z-10"></div>

        {{-- Header Section --}}
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 bg-white/40 backdrop-blur-md p-6 rounded-[2rem] border border-white shadow-sm">
            <div class="flex items-center gap-5">
                <a href="{{ route('verifikasi.index', ['tab' => $tab]) }}" 
                   class="group flex items-center justify-center w-14 h-14 bg-white border border-slate-200 rounded-2xl text-slate-400 hover:text-blue-600 hover:border-blue-200 hover:shadow-xl hover:shadow-blue-500/10 transition-all duration-300">
                    <i class="fa-solid fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
                </a>
                <div>
                    <nav class="flex mb-1" aria-label="Breadcrumb">
                        <ol class="inline-flex items-center space-x-2 text-[10px] font-black uppercase tracking-[0.2em]">
                            <li>
                                <a href="{{ route('verifikasi.index', ['tab' => $tab]) }}" class="text-slate-400 hover:text-blue-600 transition-colors uppercase">
                                    Daftar {{ $tab }}
                                </a>
                            </li>
                            <i class="fa-solid fa-chevron-right text-[8px] text-slate-300"></i>
                            <li class="text-blue-600">Detail Faktual</li>
                        </ol>
                    </nav>
                    <h1 class="text-3xl font-black text-slate-800 tracking-tight leading-none">{{ $media->nama }}</h1>
                </div>
            </div>

            <div class="flex items-center gap-3">
                @php
                    $sampelDokumen = $media->dokumen->first();
                    $isNotLocked = $sampelDokumen && $sampelDokumen->verifier_id === null;
                    $isAdmin = Auth::user()->role === 'admin';
                    $isLockedByMe = $sampelDokumen && $sampelDokumen->verifier_id === Auth::id();
                @endphp

                {{-- TOMBOL: BUKAN TUGAS SAYA (Sekarang disembunyikan untuk Admin) --}}
                @if(!$isAdmin && !$isNotLocked && $isLockedByMe)
                    <form action="{{ route('verifikasi.unlock', $media->id) }}" method="POST" id="formUnlock">
                        @csrf
                        <button type="button" onclick="konfirmasiUnlock()" 
                                class="px-5 py-3 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-2xl border border-rose-200 shadow-sm transition-all flex items-center gap-2 font-black text-[10px] uppercase tracking-widest">
                            <i class="fa-solid fa-face-meh"></i> Bukan Tugas Saya
                        </button>
                    </form>
                @endif

                <div class="px-5 py-3 bg-white rounded-2xl border border-slate-100 shadow-sm text-center min-w-[100px]">
                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Berkas</p>
                    <p class="text-xl font-black text-slate-800">{{ $media->dokumen->count() }}</p>
                </div>
                <div class="px-5 py-3 bg-blue-600 rounded-2xl shadow-lg shadow-blue-500/20 text-center min-w-[100px]">
                    <p class="text-[9px] font-black text-blue-100 uppercase tracking-widest mb-1">Jenis Media</p>
                    <p class="text-sm font-black text-white uppercase">{{ $tab }}</p>
                </div>
            </div>
        </div>

        @php
            // Logika Akses Form
            $formDapatDiakses = $isAdmin || !$isNotLocked;

            // Hitung apakah 9 dokumen pertama sudah "ADA"
            $dokumenUtama = $media->dokumen->take(9);
            $sudahLengkapSembilan = $dokumenUtama->where('status', 'ada')->count() === 9;
        @endphp

        {{-- AREA TOMBOL SIAP VERIFIKASI --}}
        @if(!$formDapatDiakses)
            <div class="bg-white border-2 border-dashed border-slate-200 p-16 rounded-[3rem] text-center shadow-sm transition-all duration-500">
                <div class="w-20 h-20 bg-blue-50 text-blue-600 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-sm">
                    <i class="fa-solid fa-user-lock text-3xl"></i>
                </div>
                <h2 class="text-2xl font-black text-slate-800 uppercase mb-3 tracking-tight">Mulai Verifikasi Media Ini?</h2>
                <p class="text-slate-500 text-sm max-w-md mx-auto mb-10 font-medium leading-relaxed">
                    Klik tombol di bawah untuk mendaftarkan diri Anda sebagai verifikator media ini agar dapat mengisi status dokumen.
                </p>
                
                <form action="{{ route('verifikasi.lock', $media->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-14 py-5 rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-2xl shadow-blue-200 transition-all hover:-translate-y-1 active:scale-95">
                        <i class="fa-solid fa-play mr-2"></i> Siap Verifikasi
                    </button>
                </form>

                <div class="mt-8 inline-flex items-center gap-3 px-6 py-4 bg-rose-50 border border-rose-100 rounded-2xl">
                    <i class="fa-solid fa-triangle-exclamation text-rose-500 text-xl"></i>
                    <p class="text-[10px] text-rose-600 font-black uppercase tracking-widest text-left leading-tight">
                        Peringatan: Sekali tombol diklik, media ini akan terkunci<br>atas nama Anda dan tidak dapat diakses verifikator lain.
                    </p>
                </div>
            </div>
        @else
            {{-- Main Content Card --}}
            <div class="relative animate-in fade-in slide-in-from-bottom-4 duration-700">
                <form id="formVerifikasi" action="{{ route('verifikasi.updateStatuses', $media->id) }}" method="POST">
                    @csrf
                    
                    <div class="bg-white rounded-[3rem] shadow-2xl shadow-slate-200/60 border border-white overflow-hidden">
                        
                        <div class="hidden md:grid grid-cols-12 gap-4 px-12 py-7 bg-slate-50/50 border-b border-slate-100 items-center">
                            <div class="col-span-1 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] text-center">No</div>
                            <div class="col-span-7 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Persyaratan Dokumen</div>
                            <div class="col-span-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] text-center">Aksi Verifikasi</div>
                        </div>

                        <div class="divide-y divide-slate-50">
                            @foreach ($media->dokumen as $i => $dok)
                                @php
                                    $isLockedByOther = $dok->verifier_id !== null && 
                                                      $dok->verifier_id !== Auth::id() && 
                                                      !$isAdmin;
                                    
                                    $isPoinSepuluhTerkunci = ($i === 9 && !$sudahLengkapSembilan);
                                    
                                    $isDisabled = $isLockedByOther || $isPoinSepuluhTerkunci;
                                @endphp

                                <div class="group px-8 py-8 md:px-12 md:py-6 grid grid-cols-1 md:grid-cols-12 gap-6 items-center hover:bg-blue-50/40 transition-all duration-300 {{ $isDisabled ? 'opacity-60 bg-slate-50' : '' }}">
                                    
                                    <div class="hidden md:block col-span-1 text-center">
                                        <span class="text-xs font-black {{ $isPoinSepuluhTerkunci ? 'text-rose-300' : 'text-slate-300' }}">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                    </div>

                                    <div class="col-span-1 md:col-span-7">
                                        <h3 class="text-base font-bold {{ $isPoinSepuluhTerkunci ? 'text-slate-400' : 'text-slate-700' }} leading-relaxed">
                                            {{ $dok->nama_dokumen }}
                                            @if($isPoinSepuluhTerkunci)
                                                <i class="fa-solid fa-lock ml-2 text-rose-400 text-xs" title="Terkunci: Lengkapi poin 1-9 terlebih dahulu"></i>
                                            @endif
                                        </h3>
                                        <div class="flex flex-wrap items-center gap-3 mt-3">
                                            @if($isPoinSepuluhTerkunci)
                                                <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-tighter bg-amber-100 text-amber-600 border border-amber-200">
                                                    <i class="fa-solid fa-clock-rotate-left mr-1"></i> Menunggu Poin 1-9 Lengkap
                                                </span>
                                            @else
                                                <span id="status-span-{{ $dok->id }}" 
                                                      class="px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-tighter shadow-sm {{ $dok->status == 'ada' ? 'bg-emerald-500 text-white' : 'bg-rose-500 text-white' }}">
                                                    <i class="fa-solid {{ $dok->status == 'ada' ? 'fa-check-circle' : 'fa-circle-xmark' }} mr-1"></i>
                                                    {{ $dok->status == 'ada' ? 'Lengkap / Ada' : 'Tidak Ada' }}
                                                </span>
                                            @endif

                                            @if($dok->verifier_id)
                                                <span class="text-[9px] font-bold {{ $isLockedByOther ? 'text-rose-500' : 'text-blue-500' }} uppercase tracking-widest">
                                                    <i class="fa-solid {{ $isLockedByOther ? 'fa-lock' : 'fa-user-check' }}"></i> 
                                                    Verifikator: {{ $dok->verifier->name }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-span-1 md:col-span-4">
                                        <div class="flex p-1.5 bg-slate-100 rounded-[1.25rem] gap-1.5 ring-1 ring-slate-200/50 shadow-inner">
                                            <label class="flex-1 {{ $isDisabled ? 'cursor-not-allowed' : 'cursor-pointer' }}">
                                                <input type="radio" name="dokumen[{{ $dok->id }}]" value="ada" class="peer hidden" 
                                                       {{ $dok->status == 'ada' ? 'checked' : '' }} 
                                                       {{ $isDisabled ? 'disabled' : '' }}>
                                                <div class="py-3 text-center rounded-[0.9rem] text-[10px] font-black peer-checked:bg-white peer-checked:text-emerald-600 peer-checked:shadow-md text-slate-400 uppercase transition-all">
                                                    Ada
                                                </div>
                                            </label>
                                            <label class="flex-1 {{ $isDisabled ? 'cursor-not-allowed' : 'cursor-pointer' }}">
                                                <input type="radio" name="dokumen[{{ $dok->id }}]" value="tidak" class="peer hidden" 
                                                       {{ $dok->status == 'tidak' ? 'checked' : '' }}
                                                       {{ $isDisabled ? 'disabled' : '' }}>
                                                <div class="py-3 text-center rounded-[0.9rem] text-[10px] font-black peer-checked:bg-white peer-checked:text-rose-600 peer-checked:shadow-md text-slate-400 uppercase transition-all">
                                                    Tidak
                                                </div>
                                            </label>
                                        </div>
                                        @if($isPoinSepuluhTerkunci)
                                            <p class="text-[8px] text-center text-amber-600 mt-2 font-bold uppercase tracking-tighter italic">Lengkapi 1-9 untuk membuka akses</p>
                                        @elseif($isLockedByOther)
                                            <p class="text-[8px] text-center text-rose-400 mt-2 font-bold uppercase tracking-tighter">Data Terkunci Verifikator Lain</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="p-10 bg-slate-50 border-t border-slate-100 flex flex-col md:flex-row items-center justify-between gap-8">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-blue-600 shadow-sm">
                                    <i class="fa-solid fa-file-signature text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-black text-slate-800 uppercase tracking-tight">Simpan Perubahan</p>
                                    <p class="text-[11px] text-slate-400 font-medium">Petugas Aktif: <span class="text-blue-600 font-bold">{{ Auth::user()->name }}</span></p>
                                </div>
                            </div>
                            <button type="button" onclick="prosesSimpanAJAX()" 
                                    class="w-full md:w-auto px-14 py-5 bg-slate-900 text-white rounded-[1.5rem] font-black text-xs uppercase tracking-[0.2em] shadow-2xl shadow-slate-900/30 hover:bg-blue-600 hover:-translate-y-1 active:scale-95 transition-all duration-300">
                                Konfirmasi & Simpan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        @endif
    </div>

    <script>
        function konfirmasiUnlock() {
            Swal.fire({
                title: 'Bukan Tugas Anda?',
                text: "Status verifikator Anda akan dilepas. Verifikator lain dapat mengambil alih media ini.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#f43f5e',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Lepaskan',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-[2rem]' }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('formUnlock').submit();
                }
            })
        }

        function prosesSimpanAJAX() {
            const form = document.getElementById('formVerifikasi');
            const formData = new FormData(form);

            Swal.fire({
                title: 'Sedang Menyimpan',
                html: 'Mohon tunggu, sedang mensinkronisasi data ke server...',
                allowOutsideClick: false,
                customClass: { popup: 'rounded-[2rem]' },
                didOpen: () => { Swal.showLoading(); }
            });

            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({ 
                        icon: 'success', 
                        title: 'Berhasil!', 
                        text: data.message,
                        confirmButtonColor: '#2563eb',
                        customClass: { popup: 'rounded-[2rem]' }
                    }).then(() => {
                        window.location.reload(); 
                    });
                } else {
                    Swal.fire({ 
                        icon: 'error', 
                        title: 'Gagal!', 
                        text: data.message,
                        customClass: { popup: 'rounded-[2rem]' }
                    });
                }
            })
            .catch(error => {
                Swal.fire({ 
                    icon: 'error', 
                    title: 'Error', 
                    text: 'Gagal menghubungi server.',
                    customClass: { popup: 'rounded-[2rem]' }
                });
            });
        }
    </script>
</x-app-layout>