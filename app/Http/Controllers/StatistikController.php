<?php

namespace App\Http\Controllers;

use App\Models\MediaMassa;
use Illuminate\Http\Request;

class StatistikController extends Controller
{
    public function index()
    {
        // Ambil semua data media beserta relasi dokumennya untuk pengecekan status
        $allMedia = MediaMassa::with('dokumen')->get();

        // 1. Total Keseluruhan Media
        $totalMedia = $allMedia->count();

        // 2. Hitung Media yang "Sudah Kerjasama" (Verified)
        // Logika: Memiliki dokumen dan tidak ada satu pun dokumen yang berstatus 'tidak'
        $mediaKerjasama = $allMedia->filter(function($media) {
            return $media->dokumen->count() > 0 && 
                   $media->dokumen->where('status', 'tidak')->count() === 0;
        })->count();

        // 3. Hitung Media yang "Dalam Proses" (Pending)
        $mediaProses = $totalMedia - $mediaKerjasama;

        // Kirim data ke view statistik.blade.php
        return view('statistik', compact('totalMedia', 'mediaKerjasama', 'mediaProses'));
    }
}