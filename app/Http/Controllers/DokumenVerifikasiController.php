<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DokumenVerifikasi;
use App\Models\MediaMassa;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DokumenVerifikasiController extends Controller
{
    public function index(Request $request)
    {
        $tab = strtoupper($request->query('tab', 'ONLINE'));
        $mapping = [
            'ONLINE' => 'Online',
            'CETAK' => 'Cetak',
            'ELEKTRONIK' => 'Elektronik',
        ];
        $jenisMedia = $mapping[$tab] ?? 'Online';

        $media = MediaMassa::with(['dokumen.verifier']) 
                 ->where('jenis_media', $jenisMedia)
                 ->orderBy('id', 'desc') 
                 ->paginate(10)
                 ->withQueryString(); 

        return view('admin.verifikasi.index', compact('media', 'tab'));
    }

    public function show(Request $request, $id)
    {
        $media = MediaMassa::with(['dokumen' => function($q) {
            $q->orderBy('id', 'asc');
        }, 'dokumen.verifier'])->findOrFail($id);

        $tab = strtoupper($request->query('tab', $media->jenis_media));
        return view('admin.verifikasi.show', compact('media', 'tab'));
    }

    public function lockMedia($id)
    {
        DB::beginTransaction();
        try {
            $dokumens = DokumenVerifikasi::where('media_massa_id', $id)->get();
            
            foreach ($dokumens as $dok) {
                // Cegah jika sudah dikunci orang lain (kecuali admin)
                if ($dok->verifier_id !== null && 
                    $dok->verifier_id !== Auth::id() && 
                    Auth::user()->role !== 'admin') {
                    return redirect()->back()->with('error', 'Maaf, media ini sudah sedang diverifikasi oleh orang lain.');
                }

                $dok->update([
                    'verifier_id'        => Auth::id(),
                    'tanggal_verifikasi' => now(),
                ]);
            }
            
            DB::commit();
            return redirect()->back()->with('success', 'Anda telah mengambil alih verifikasi media ini.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengunci data: ' . $e->getMessage());
        }
    }

    /**
     * FITUR DIUPDATE: Melepas kunci (Unlock) dan mereset semua status menjadi 'tidak'
     */
    public function unlockMedia($id)
    {
        DB::beginTransaction();
        try {
            $dokumens = DokumenVerifikasi::where('media_massa_id', $id)->get();
            
            foreach ($dokumens as $dok) {
                // Hanya admin atau verifikator yang bersangkutan yang bisa buka kunci
                if (Auth::user()->role !== 'admin' && $dok->verifier_id !== Auth::id()) {
                    return redirect()->back()->with('error', 'Anda tidak memiliki otoritas untuk melepas media ini.');
                }

                // UPDATE DI SINI: Status dikembalikan ke 'tidak'
                $dok->update([
                    'status'             => 'tidak', 
                    'verifier_id'        => null,
                    'tanggal_verifikasi' => null,
                ]);
            }
            
            DB::commit();
            return redirect()->back()->with('success', 'Kunci dilepas dan semua status dokumen telah direset ke TIDAK.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memproses: ' . $e->getMessage());
        }
    }

    public function updateStatuses(Request $request, $id)
    {
        $data = $request->input('dokumen', []);

        if (empty($data)) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Tidak ada data yang dikirim.'], 400);
            }
            return redirect()->back()->with('error', 'Tidak ada data yang dikirim.');
        }

        $allDocs = DokumenVerifikasi::where('media_massa_id', $id)->orderBy('id', 'asc')->get();
        
        // Hitung ulang kelengkapan 1-9
        $dokumenUtama = $allDocs->take(9);
        $sudahLengkapSembilan = $dokumenUtama->where('status', 'ada')->count() === 9;

        DB::beginTransaction();
        try {
            foreach ($data as $id_dokumen => $status) {
                $dokumen = $allDocs->where('id', $id_dokumen)->firstOrFail();

                // Validasi Poin 10
                $isNomorSepuluh = ($allDocs->values()->get(9) && $allDocs->values()->get(9)->id == $id_dokumen);
                if ($isNomorSepuluh && !$sudahLengkapSembilan && $status == 'ada') {
                    throw new \Exception("Poin 10 hanya bisa diset 'Ada' jika poin 1-9 sudah lengkap.");
                }

                // Validasi Verifikator (Admin Bebas Edit)
                if ($dokumen->verifier_id !== null && 
                    $dokumen->verifier_id !== Auth::id() && 
                    Auth::user()->role !== 'admin') {
                    throw new \Exception("Dokumen ini dikunci oleh verifikator lain.");
                }

                $dokumen->update([
                    'status'             => $status,
                    'verifier_id'        => $dokumen->verifier_id ?? Auth::id(), 
                    'tanggal_verifikasi' => now(),
                ]);
            }
            
            DB::commit();

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Verifikasi berhasil diperbarui!']);
            }

            return redirect()->back()->with('success', 'Status verifikasi berhasil disimpan!');
            
        } catch (\Exception $e) {
            DB::rollBack();
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 403);
            }
            return redirect()->back()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }
}