@php 
    $countAda = $media->dokumen->where('status', 'ada')->count(); 
@endphp

{{-- tr diubah menjadi flex-col di mobile, table-row di desktop --}}
<tr class="flex flex-col md:table-row hover:bg-slate-50/80 transition-colors group border-b md:border-b-0 border-slate-100 last:border-0">
    
    {{-- No: Hidden di mobile atau tampilkan sebagai label kecil --}}
    <td class="px-6 md:px-8 py-3 md:py-4 text-sm font-bold text-slate-400 md:w-24 flex items-center md:table-cell">
        <span class="md:hidden text-[10px] uppercase mr-3 tracking-widest text-slate-300">No.</span>
        {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
    </td>

    {{-- Nama Media: Tebal di mobile --}}
    <td class="px-6 md:px-8 py-2 md:py-4 font-black text-slate-700 uppercase text-sm group-hover:text-blue-600 transition-colors flex items-center md:table-cell">
        <span class="md:hidden text-[10px] uppercase mr-3 tracking-widest text-slate-300">Media:</span>
        <span class="flex-1">{{ $media->nama }}</span>
    </td>

    {{-- Status: Tampil full width di mobile --}}
    <td class="px-6 md:px-8 py-4 md:text-center flex flex-col md:table-cell items-start md:items-center">
        <span class="md:hidden text-[10px] uppercase mb-2 tracking-widest text-slate-300">Status Verifikasi:</span>
        
        @if($countAda == 10)
            <span class="inline-flex items-center gap-2 bg-indigo-600 text-white px-4 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest shadow-md shadow-indigo-100">
                <i class="fa-solid fa-check-double"></i> Administrasi & Lapangan
            </span>
        @elseif($countAda == 9)
            <span class="inline-flex items-center gap-2 bg-emerald-100 text-emerald-700 px-4 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest border border-emerald-200">
                <i class="fa-solid fa-file-circle-check"></i> Menunggu Lapangan
            </span>
        @else
            <span class="inline-flex items-center gap-2 bg-rose-50 text-rose-600 px-4 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest border border-rose-100 bg-opacity-20">
                <i class="fa-solid fa-clock-rotate-left"></i> Tidak Lengkap ({{ $countAda }}/10)
            </span>
        @endif
    </td>
</tr>