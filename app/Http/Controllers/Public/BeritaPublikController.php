<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BeritaPublikController extends Controller
{
    public function index(Request $request): View
    {
        $beritas = Berita::with('penulis')
            ->published()
            ->when($request->filled('q'), function ($q) use ($request) {
                $like = '%'.mb_strtolower(trim($request->string('q')->toString())).'%';
                $q->where(function ($sub) use ($like) {
                    $sub->whereRaw('LOWER(judul) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(isi) LIKE ?', [$like]);
                });
            })
            ->orderByDesc('tanggal_publikasi')
            ->latest()
            ->paginate(6)
            ->withQueryString();

        return view('public.berita.index', compact('beritas'));
    }

    public function show(int $id): View
    {
        $berita = Berita::with('penulis')->published()->findOrFail($id);

        $beritaLainnya = Berita::published()
            ->where('id', '!=', $berita->id)
            ->orderByDesc('tanggal_publikasi')
            ->take(4)
            ->get();

        return view('public.berita.show', compact('berita', 'beritaLainnya'));
    }
}
