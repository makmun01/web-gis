<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Lokasi;
use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UmkmPublikController extends Controller
{
    public function index(Request $request): View
    {
        $lokasis = Lokasi::published()->orderBy('nama_lokasi')->get();
        $jenisList = Umkm::published()->select('jenis_usaha')->distinct()->orderBy('jenis_usaha')->pluck('jenis_usaha');

        $umkms = Umkm::with('lokasi')
            ->published()
            ->whereHas('lokasi', fn ($q) => $q->published())
            ->when($request->filled('lokasi'), fn ($q) => $q->where('lokasi_id', $request->integer('lokasi')))
            ->when($request->filled('jenis'), fn ($q) => $q->where('jenis_usaha', $request->string('jenis')->toString()))
            ->when($request->filled('q'), function ($q) use ($request) {
                $like = '%'.mb_strtolower(trim($request->string('q')->toString())).'%';
                $q->where(function ($sub) use ($like) {
                    $sub->whereRaw('LOWER(nama_usaha) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(jenis_usaha) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(nama_pemilik) LIKE ?', [$like]);
                });
            })
            ->orderByDesc('is_rekomendasi')
            ->orderBy('nama_usaha')
            ->paginate(9)
            ->withQueryString();

        return view('public.umkm.index', compact('umkms', 'lokasis', 'jenisList'));
    }
}
