<?php

namespace App\Models\Dinas;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Edukasi extends Model
{
    protected $table = 'edukasi';

    protected $fillable = [
        'judul',
        'isi',
        'kategori',
        'gambar',
        'tanggal_publikasi',
        'status_aktif',
    ];

    protected $casts = [
        'tanggal_publikasi' => 'date',
        'status_aktif' => 'boolean',
    ];

    public function getGambarUrlAttribute(): ?string
    {
        if (! $this->gambar) {
            return null;
        }

        if (Str::startsWith($this->gambar, ['http://', 'https://', '/'])) {
            return $this->gambar;
        }

        return Storage::disk('public')->url($this->gambar);
    }
}
