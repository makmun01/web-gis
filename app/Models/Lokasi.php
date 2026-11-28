<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Lokasi extends Model
{
    use HasFactory;

    protected $table = 'lokasi';

    protected $fillable = [
        'kategori_id',
        'user_id',
        'nama_lokasi',
        'slug',
        'deskripsi',
        'alamat',
        'latitude',
        'longitude',
        'foto',
        'status_publikasi',
        'is_unggulan',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'is_unggulan' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Lokasi $lokasi) {
            if (empty($lokasi->slug)) {
                $lokasi->slug = static::generateUniqueSlug($lokasi->nama_lokasi);
            }
        });

        static::saved(function (Lokasi $lokasi) {
            if (DB::getDriverName() === 'pgsql' && $lokasi->latitude !== null && $lokasi->longitude !== null) {
                DB::statement(
                    'UPDATE lokasi SET koordinat = ST_SetSRID(ST_MakePoint(?, ?), 4326) WHERE id = ?',
                    [(float) $lokasi->longitude, (float) $lokasi->latitude, $lokasi->id]
                );
            }
        });
    }

    public static function generateUniqueSlug(string $nama, ?int $ignoreId = null): string
    {
        $base = Str::slug($nama) ?: 'lokasi';
        $slug = $base;
        $counter = 2;

        while (static::query()
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status_publikasi', 'published');
    }

    public function scopeHasValidCoordinates(Builder $query): Builder
    {
        $query->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->whereBetween('latitude', [-90, 90])
            ->whereBetween('longitude', [-180, 180])
            ->where(function (Builder $q) {
                $q->where('latitude', '!=', 0)
                    ->orWhere('longitude', '!=', 0);
            });

        if (DB::getDriverName() === 'pgsql') {
            $query->whereNotNull('koordinat');
        }

        return $query;
    }

    public function hasValidCoordinates(): bool
    {
        if ($this->latitude === null || $this->longitude === null) {
            return false;
        }

        if ($this->latitude < -90 || $this->latitude > 90 || $this->longitude < -180 || $this->longitude > 180) {
            return false;
        }

        if ((float) $this->latitude === 0.0 && (float) $this->longitude === 0.0) {
            return false;
        }

        if (DB::getDriverName() === 'pgsql' && array_key_exists('koordinat', $this->attributes) && $this->attributes['koordinat'] === null) {
            return false;
        }

        return true;
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        $like = '%'.mb_strtolower(trim($term)).'%';

        return $query->where(function (Builder $q) use ($like) {
            $q->whereRaw('LOWER(nama_lokasi) LIKE ?', [$like])
                ->orWhereRaw('LOWER(alamat) LIKE ?', [$like])
                ->orWhereRaw('LOWER(deskripsi) LIKE ?', [$like]);
        });
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function fasilitas(): HasMany
    {
        return $this->hasMany(Fasilitas::class, 'lokasi_id');
    }

    public function umkm(): HasMany
    {
        return $this->hasMany(Umkm::class, 'lokasi_id');
    }

    public function fotoUrl(): string
    {
        if ($this->foto && str_starts_with($this->foto, 'images/')) {
            return asset($this->foto);
        }

        if ($this->foto) {
            return asset('storage/'.$this->foto);
        }

        return asset('images/jumiang-placeholder.svg');
    }

    public function googleMapsUrl(): string
    {
        return sprintf('https://www.google.com/maps/dir/?api=1&destination=%s,%s', $this->latitude, $this->longitude);
    }
}
