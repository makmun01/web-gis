<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use App\Models\Lokasi;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FasilitasPublikController extends Controller
{
    public function index(Request $request): View
    {
        $lokasis = Lokasi::published()->orderBy('nama_lokasi')->get();
        $jenisList = Fasilitas::published()
            ->whereHas('lokasi', fn ($q) => $q->published())
            ->select('jenis_fasilitas')
            ->distinct()
            ->orderBy('jenis_fasilitas')
            ->pluck('jenis_fasilitas');

        $fasilitas = Fasilitas::with('lokasi.kategori')
            ->published()
            ->whereHas('lokasi', fn ($q) => $q->published())
            ->when($request->filled('lokasi'), fn ($q) => $q->where('lokasi_id', $request->integer('lokasi')))
            ->when($request->filled('jenis'), fn ($q) => $q->where('jenis_fasilitas', $request->string('jenis')->toString()))
            ->when($request->filled('kondisi'), fn ($q) => $q->where('kondisi', $request->string('kondisi')->toString()))
            ->when($request->filled('q'), function ($q) use ($request) {
                $like = '%'.mb_strtolower(trim($request->string('q')->toString())).'%';
                $q->where(function ($sub) use ($like) {
                    $sub->whereRaw('LOWER(nama_fasilitas) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(jenis_fasilitas) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(deskripsi) LIKE ?', [$like]);
                });
            })
            ->orderBy('nama_fasilitas')
            ->paginate(9)
            ->withQueryString();

        return view('public.fasilitas.index', compact('fasilitas', 'lokasis', 'jenisList'));
    }
}
