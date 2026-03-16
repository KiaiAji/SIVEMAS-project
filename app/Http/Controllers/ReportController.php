<?php

namespace App\Http\Controllers;

use App\Models\MediaMassa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    /**
     * Menampilkan halaman statistik dan daftar laporan.
     */
    public function index()
    {
        $totalMedia = MediaMassa::count();
        
        $mediaLengkap = MediaMassa::whereHas('dokumen')
            ->whereDoesntHave('dokumen', function ($query) {
                $query->where('status', 'tidak');
            })->count();
        
        $mediaBelumLengkap = $totalMedia - $mediaLengkap;
        $daftarMedia = MediaMassa::with(['dokumen.verifier'])->get();

        return view('admin.laporan.index', compact(
            'totalMedia', 
            'mediaLengkap', 
            'mediaBelumLengkap', 
            'daftarMedia'
        ));
    }

    /**
     * Fungsi cetak laporan PDF dengan Proteksi Akses Ketat.
     */
    public function cetakLaporan($id)
    {
        // Load data media dengan verifikatornya
        $media = MediaMassa::with(['dokumen.verifier'])->findOrFail($id);
        
        $user = Auth::user();
        $firstDoc = $media->dokumen->first();
        $verifierId = $firstDoc ? $firstDoc->verifier_id : null;

        // --- PROTEKSI KEAMANAN ---
        if ($user->role !== 'admin' && $user->id !== $verifierId) {
            return redirect()->back()->with('error_akses', 'Akses Ditolak! Anda bukan verifikator resmi untuk media ' . $media->nama);
        }

        // --- LOGIKA DATA TANDA TANGAN ---
        if ($firstDoc && $firstDoc->verifier) {
            $verifikator = $firstDoc->verifier->name;
        } else {
            $verifikator = '................................';
        }

        // Set label bidang secara statis
        $bidang = "Bidang Hubungan Media dan TIK";

        Carbon::setLocale('id');
        $tanggal = Carbon::now()->translatedFormat('d F Y');

        $pdf = Pdf::loadView('laporan.media', compact('media', 'verifikator', 'bidang', 'tanggal'))
                  ->setPaper('a4', 'portrait');

        return $pdf->stream('Laporan_Verifikasi_' . str_replace(' ', '_', $media->nama) . '.pdf');
    }
}