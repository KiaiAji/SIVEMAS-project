<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MediaMassa extends Model
{
    protected $fillable = [
        'nama',
        'nama_perusahaan',
        'jenis_media',
        'link_media',
        'alamat',
        'periode',
        'nama_pimpinan',
        'telp',
    ];

    public function dokumen(): HasMany
    {
        return $this->hasMany(DokumenVerifikasi::class, 'media_massa_id');
    }
}