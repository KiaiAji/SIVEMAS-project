<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MediaMassa;

class NotificationController extends Controller
{
    public function getNotifications()
    {
        // Mengambil 5 media yang baru saja diupdate dokumennya
        $notifications = MediaMassa::orderBy('updated_at', 'desc')
            ->take(5)
            ->get()
            ->map(function($media) {
                // Mencari nama verifikator
                // Jika Anda memiliki relasi 'updater' di model MediaMassa, gunakan: $media->updater->name
                // Jika tidak, kita tampilkan user yang sedang login sebagai asumsi verifikator terakhir
                $verifikator = auth()->user() ? auth()->user()->name : 'Sistem';

                // Logika sederhana untuk menentukan pesan berdasarkan kelengkapan dokumen
                // Anda bisa menyesuaikan ini dengan kolom status verifikasi Anda
                return [
                    'id' => $media->id,
                    'nama' => $media->nama,
                    'message' => "Update status dokumen untuk <strong>{$media->nama}</strong>",
                    'verifikator' => $verifikator, // Tambahan: Nama Verifikator
                    'time' => $media->updated_at->diffForHumans(),
                    // Kita asumsikan ada logika untuk cek status, jika tidak ada bisa default 'info'
                    'type' => 'info', 
                ];
            });

        return response()->json($notifications);
    }
}