<?php

namespace App\Http\Controllers;

use App\Models\MediaMassa;
use Illuminate\Http\Request;

class MediaMassaController extends Controller
{
    /**
     * Menampilkan daftar media: ID Terbesar (seperti 047) di paling atas halaman 1.
     */
    public function index(Request $request)
    {
        $currentTab = $request->get('tab', 'Online');

        // PERBAIKAN: Urutkan berdasarkan ID secara descending (besar ke kecil)
        $mediaRaw = MediaMassa::where('jenis_media', $currentTab)
                    ->orderBy('id', 'desc') 
                    ->paginate(10)
                    ->withQueryString();
        
        $media = [$currentTab => $mediaRaw];
        
        return view('admin.media.index', [
            'media' => $media,
            'mediaRaw' => $mediaRaw,
            'currentTab' => $currentTab
        ]);
    }

    public function create()
    {
        return view('admin.media.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nama_perusahaan' => 'nullable|string|max:255',
            'jenis_media' => 'required|in:Online,Cetak,Elektronik',
            'link_media' => 'nullable|required_if:jenis_media,Online|url',
            'alamat' => 'nullable|string',
            'periode' => 'nullable|string',
            'nama_pimpinan' => 'nullable|string|max:255',
            'telp' => 'nullable|string|max:20',
        ]);

        $media = MediaMassa::create($request->all());

        $defaultDocs = [
            'Terdaftar dan Terverifikasi Dewan Pers',
            'Penanggung Jawab Media dan atau Penanggung Jawab Redaksi harus Berkompetensi Wartawan Utama',
            'Satu Perusahaan Hanya Berlaku Untuk Satu Media Massa',
            'Berbadan Hukum Perseroan Terbatas (PT)',
            'Memiliki Visi Misi yang Jelas',
            'Memiliki Struktur Perusahaan/Direksi yang Aktif',
            'Memiliki Nomor Rekening Perusahaan yang Aktif',
            'Wartawan yang Bertugas Wajib Memiliki Sertifikat Uji Kompetensi Wartawan (UKW) Minimal Wartawan Muda',
            'Melampirkan Bukti Pemberitaan Tentang Pemerintah Daerah 2 (Dua) Bulan Terakhir',
            'Memiliki Kantor berdomisili di Provinsi Bengkulu'
        ];

        foreach ($defaultDocs as $doc) {
            $media->dokumen()->create([
                'nama_dokumen' => $doc,
                'status' => 'tidak'
            ]);
        }

        return redirect()->route('media.index', ['tab' => $media->jenis_media])->with('success', "Media {$media->nama} berhasil ditambahkan.");
    }

    public function show($id)
    {
        $media = MediaMassa::with('dokumen')->findOrFail($id);
        return view('admin.verifikasi.show', compact('media'));
    }

    public function edit($id)
    {
        $media = MediaMassa::findOrFail($id);
        return view('admin.media.edit', compact('media'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nama_perusahaan' => 'nullable|string|max:255',
            'jenis_media' => 'required|in:Online,Cetak,Elektronik',
            'link_media' => 'nullable|required_if:jenis_media,Online|url',
            'alamat' => 'nullable|string',
            'periode' => 'nullable|string',
            'nama_pimpinan' => 'nullable|string|max:255',
            'telp' => 'nullable|string|max:20',
        ]);

        $media = MediaMassa::findOrFail($id);
        $media->update($request->all());

        return redirect()->route('media.index', ['tab' => $media->jenis_media])->with('success', 'Data media berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $media = MediaMassa::findOrFail($id);
        $jenis = $media->jenis_media;
        $media->delete();
        
        return redirect()->route('media.index', ['tab' => $jenis])->with('success', 'Media berhasil dihapus.');
    }
}