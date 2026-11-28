<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Fasilitas extends Model
{
    use HasFactory;

    protected $table = 'fasilitas';

    protected $fillable = [
        'lokasi_id',
        'nama_fasilitas',
        'jenis_fasilitas',
        'kondisi',
        'deskripsi',
        'foto',
        'status_publikasi',
    ];

    public const JENIS_OPTIONS = [
        'Toilet umum',
        'Musala',
        'Tempat parkir',
        'Tempat istirahat',
        'Warung',
        'Tempat sampah',
        'Gazebo',
        'Fasilitas Umum',
    ];

    public const KONDISI_OPTIONS = [
        'baik' => 'Baik',
        'cukup' => 'Cukup',
        'rusak_ringan' => 'Rusak Ringan',
        'perbaikan' => 'Dalam Perbaikan',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status_publikasi', 'published');
    }

    public function lokasi(): BelongsTo
    {
        return $this->belongsTo(Lokasi::class, 'lokasi_id');
    }

    public function kondisiLabel(): string
    {
        return self::KONDISI_OPTIONS[$this->kondisi] ?? ucfirst(str_replace('_', ' ', $this->kondisi));
    }

    public function kondisiBadgeClass(): string
    {
        return match ($this->kondisi) {
            'baik' => 'bg-success',
            'cukup' => 'bg-info text-dark',
            'rusak_ringan' => 'bg-warning text-dark',
            'perbaikan' => 'bg-danger',
            default => 'bg-secondary',
        };
    }

    public function fotoUrl(): string
    {
        if ($this->foto && str_starts_with($this->foto, 'images/')) {
            return asset($this->foto);
        }

        if ($this->foto) {
            return asset('storage/'.$this->foto);
        }

        return asset('images/fasilitas-placeholder.svg');
    }
}
