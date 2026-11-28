<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilWisata extends Model
{
    protected $table = 'profil_wisata';

    protected $fillable = [
        'judul',
        'subjudul',
        'sejarah',
        'gambaran_umum',
        'daya_tarik',
        'potensi_ekonomi',
        'potensi_umkm',
        'informasi_geografis',
        'foto_kawasan',
        'kontak_pengelola',
        'email_pengelola',
        'alamat_sekretariat',
    ];

    public function fotoUrl(): string
    {
        if ($this->foto_kawasan && str_starts_with($this->foto_kawasan, 'images/')) {
            return asset($this->foto_kawasan);
        }

        if ($this->foto_kawasan) {
            return asset('storage/'.$this->foto_kawasan);
        }

        return asset('images/pantai-jumiang-hero.jpg');
    }
}
