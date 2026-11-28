<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Lokasi;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LokasiPublikController extends Controller
{
    public function index(Request $request): View
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        $lokasis = Lokasi::with('kategori')
            ->withCount([
                'fasilitas' => fn ($q) => $q->published(),
                'umkm' => fn ($q) => $q->published(),
            ])
            ->published()
            ->when($request->filled('kategori'), fn ($q) => $q->where('kategori_id', $request->integer('kategori')))
            ->when($request->filled('q'), fn ($q) => $q->search($request->string('q')->toString()))
            ->orderByDesc('is_unggulan')
            ->orderBy('nama_lokasi')
            ->paginate(9)
            ->withQueryString();

        return view('public.lokasi.index', compact('lokasis', 'kategoris'));
    }

    public function show(int $id): View
    {
        $lokasi = Lokasi::with([
            'kategori',
            'fasilitas' => fn ($q) => $q->published(),
            'umkm' => fn ($q) => $q->published(),
        ])
            ->published()
            ->findOrFail($id);

        $lokasiLainnya = Lokasi::with('kategori')
            ->published()
            ->where('id', '!=', $lokasi->id)
            ->latest()
            ->take(3)
            ->get();

        return view('public.lokasi.show', compact('lokasi', 'lokasiLainnya'));
    }
}
