<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Umkm extends Model
{
    use HasFactory;

    protected $table = 'umkm';

    protected $fillable = [
        'lokasi_id',
        'nama_usaha',
        'jenis_usaha',
        'nama_pemilik',
        'deskripsi',
        'nomor_telepon',
        'foto_produk',
        'status_publikasi',
        'is_rekomendasi',
    ];

    public const JENIS_OPTIONS = [
        'Kuliner',
        'Kuliner Bahari',
        'Makanan ringan',
        'Minuman',
        'Oleh-oleh',
        'Kerajinan lokal',
        'Jasa wisata',
    ];

    protected function casts(): array
    {
        return [
            'is_rekomendasi' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status_publikasi', 'published');
    }

    public function lokasi(): BelongsTo
    {
        return $this->belongsTo(Lokasi::class, 'lokasi_id');
    }

    public function fotoUrl(): string
    {
        if ($this->foto_produk && str_starts_with($this->foto_produk, 'images/')) {
            return asset($this->foto_produk);
        }

        if ($this->foto_produk) {
            return asset('storage/'.$this->foto_produk);
        }

        return asset('images/umkm-placeholder.svg');
    }
}
