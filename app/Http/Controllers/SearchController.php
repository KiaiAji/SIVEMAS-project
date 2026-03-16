<?php

namespace App\Http\Controllers;

use App\Models\MediaMassa;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    /**
     * Menangani pencarian global untuk media massa.
     */
    public function index(Request $request)
    {
        $query = $request->get('query');

        // Jika input kosong, kembalikan array kosong
        if (empty($query)) {
            return response()->json([]);
        }

        // Mencari berdasarkan nama media atau link media
        $results = MediaMassa::where('nama', 'LIKE', "%{$query}%")
            ->orWhere('link_media', 'LIKE', "%{$query}%")
            ->select('id', 'nama', 'link_media', 'periode')
            ->take(5) // Batasi hasil agar tampilan dropdown tidak terlalu panjang
            ->get();

        return response()->json($results);
    }
}