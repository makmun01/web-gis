<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Fasilitas;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\ProfilWisata;
use App\Models\Umkm;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $stats = [
            'lokasi' => Lokasi::published()->count(),
            'fasilitas' => Fasilitas::published()->count(),
            'umkm' => Umkm::published()->count(),
            'kategori' => Kategori::count(),
        ];

        $lokasiUnggulan = Lokasi::with('kategori')
            ->published()
            ->where('is_unggulan', true)
            ->latest()
            ->take(3)
            ->get();

        if ($lokasiUnggulan->isEmpty()) {
            $lokasiUnggulan = Lokasi::with('kategori')
                ->published()
                ->latest()
                ->take(3)
                ->get();
        }

        $fasilitasUnggulan = Fasilitas::with('lokasi')
            ->published()
            ->whereHas('lokasi', fn ($q) => $q->published())
            ->latest()
            ->take(4)
            ->get();

        $umkmRekomendasi = Umkm::with('lokasi')
            ->published()
            ->whereHas('lokasi', fn ($q) => $q->published())
            ->where('is_rekomendasi', true)
            ->latest()
            ->take(4)
            ->get();

        if ($umkmRekomendasi->isEmpty()) {
            $umkmRekomendasi = Umkm::with('lokasi')
                ->published()
                ->whereHas('lokasi', fn ($q) => $q->published())
                ->latest()
                ->take(4)
                ->get();
        }

        $beritaTerbaru = Berita::published()
            ->orderByDesc('tanggal_publikasi')
            ->latest()
            ->take(3)
            ->get();

        $profil = ProfilWisata::first();

        return view('public.home', compact(
            'stats',
            'lokasiUnggulan',
            'fasilitasUnggulan',
            'umkmRekomendasi',
            'beritaTerbaru',
            'profil'
        ));
    }

    public function profil(): View
    {
        $profil = ProfilWisata::first();

        $stats = [
            'lokasi' => Lokasi::published()->count(),
            'fasilitas' => Fasilitas::published()->count(),
            'umkm' => Umkm::published()->count(),
            'kategori' => Kategori::count(),
        ];

        $profilMapPoints = Lokasi::with('kategori')
            ->published()
            ->hasValidCoordinates()
            ->orderBy('nama_lokasi')
            ->get()
            ->map(fn (Lokasi $l) => [
                'nama' => $l->nama_lokasi,
                'kategori' => $l->kategori?->nama_kategori ?? 'Umum',
                'lat' => (float) $l->latitude,
                'lng' => (float) $l->longitude,
                'url' => route('destinasi.show', $l->id),
            ])
            ->values();

        return view('public.profil', compact('profil', 'stats', 'profilMapPoints'));
    }

    public function tentang(): View
    {
        $stats = [
            'lokasi' => Lokasi::published()->count(),
            'fasilitas' => Fasilitas::published()->count(),
            'umkm' => Umkm::published()->count(),
            'berita' => Berita::published()->count(),
        ];

        $profil = ProfilWisata::first();

        return view('public.tentang', compact('stats', 'profil'));
    }
}
