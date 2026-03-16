<?php

namespace App\Http\Controllers;

use App\Models\MediaMassa;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik Utama Dashboard
        $totalMedia = MediaMassa::count();
        $verifikasiAdministrasi = MediaMassa::whereHas('dokumen', function ($query) {
            $query->where('status', 'ada');
        }, '>=', 9)->count();
        $verifikasiLapangan = MediaMassa::whereHas('dokumen', function ($query) {
            $query->where('status', 'ada');
        }, '=', 10)->count();
        $tidakLengkap = MediaMassa::whereHas('dokumen', function ($query) {
            $query->where('status', 'ada');
        }, '<', 9)->count();

        // Data dengan Pagination unik per kategori
        $mediaOnline = MediaMassa::with(['dokumen'])
            ->where('jenis_media', 'Online')
            ->orderBy('id', 'desc')
            ->paginate(10, ['*'], 'page_online');

        $mediaCetak = MediaMassa::with(['dokumen'])
            ->where('jenis_media', 'Cetak')
            ->orderBy('id', 'desc')
            ->paginate(10, ['*'], 'page_cetak');

        $mediaElektronik = MediaMassa::with(['dokumen'])
            ->where('jenis_media', 'Elektronik')
            ->orderBy('id', 'desc')
            ->paginate(10, ['*'], 'page_elektronik');

        return view('dashboard', compact(
            'totalMedia', 'verifikasiAdministrasi', 'verifikasiLapangan', 
            'tidakLengkap', 'mediaOnline', 'mediaCetak', 'mediaElektronik'
        ));
    }
}