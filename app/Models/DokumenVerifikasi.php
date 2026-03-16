<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DokumenVerifikasi extends Model
{
    use HasFactory;

    protected $table = 'dokumen_verifikasis';

    protected $fillable = [
        'media_massa_id',
        'nama_dokumen',
        'status',
        'verifier_id',
        'tanggal_verifikasi'
    ];

    // --- BAGIAN YANG DITAMBAHKAN ---
    protected $casts = [
        'tanggal_verifikasi' => 'datetime',
    ];
    // -------------------------------

    public function mediaMassa(): BelongsTo
    {
        return $this->belongsTo(MediaMassa::class, 'media_massa_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verifier_id');
    }
}