<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\Umkm;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PetaController extends Controller
{
    public function index(Request $request): View
    {
        $kategoris = Kategori::withCount(['lokasi' => fn ($q) => $q->published()->hasValidCoordinates()])
            ->orderBy('nama_kategori')
            ->get();

        $selectedKategoris = $this->parseKategoriIds($request);
        $searchQuery = $request->string('q')->toString();
        $fokusLokasiId = $request->integer('fokus');

        return view('public.peta', compact('kategoris', 'selectedKategoris', 'searchQuery', 'fokusLokasiId'));
    }

    public function geojson(Request $request): JsonResponse
    {
        $lokasiFeatures = $this->buildLokasiFeatures($request);

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $lokasiFeatures->values(),
        ]);
    }

    public function apiLokasi(Request $request): JsonResponse
    {
        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $this->buildLokasiFeatures($request)->values(),
        ]);
    }

    public function apiFasilitas(Request $request): JsonResponse
    {
        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $this->buildFasilitasFeatures($request)->values(),
        ]);
    }

    public function apiUmkm(Request $request): JsonResponse
    {
        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $this->buildUmkmFeatures($request)->values(),
        ]);
    }

    public function apiCombinedGeojson(Request $request): JsonResponse
    {
        $layers = collect(explode(',', $request->string('layers', 'lokasi,fasilitas,umkm')->toString()))
            ->map(fn ($v) => trim(strtolower($v)))
            ->filter()
            ->values();

        if ($layers->isEmpty()) {
            $layers = collect(['lokasi', 'fasilitas', 'umkm']);
        }

        $features = collect();

        if ($layers->contains('lokasi')) {
            $features = $features->merge($this->buildLokasiFeatures($request));
        }
        if ($layers->contains('fasilitas')) {
            $features = $features->merge($this->buildFasilitasFeatures($request));
        }
        if ($layers->contains('umkm')) {
            $features = $features->merge($this->buildUmkmFeatures($request));
        }

        return response()->json([
            'type' => 'FeatureCollection',
            'meta' => [
                'srid' => 4326,
                'total_features' => $features->count(),
            ],
            'features' => $features->values(),
        ]);
    }

    private function buildLokasiFeatures(Request $request): Collection
    {
        $kategoriIds = $this->parseKategoriIds($request);

        $query = Lokasi::query()
            ->with([
                'kategori',
                'fasilitas' => fn ($q) => $q->published(),
                'umkm' => fn ($q) => $q->published(),
            ])
            ->published()
            ->hasValidCoordinates();

        if (DB::getDriverName() === 'pgsql') {
            $query->select('lokasi.*')
                ->selectRaw('ST_AsGeoJSON(koordinat) as geojson_geom');
        }

        if (! empty($kategoriIds)) {
            $query->whereIn('kategori_id', $kategoriIds);
        }

        if ($request->filled('q')) {
            $query->search($request->string('q')->toString());
        }

        return $query->orderBy('nama_lokasi')->get()->map(function (Lokasi $lokasi) {
            $geometry = $this->extractGeometry($lokasi);

            return [
                'type' => 'Feature',
                'geometry' => $geometry,
                'properties' => [
                    'feature_type' => 'lokasi',
                    'id' => $lokasi->id,
                    'nama_lokasi' => $lokasi->nama_lokasi,
                    'deskripsi' => str($lokasi->deskripsi)->limit(140)->toString(),
                    'alamat' => $lokasi->alamat,
                    'latitude' => (float) $lokasi->latitude,
                    'longitude' => (float) $lokasi->longitude,
                    'foto_url' => $lokasi->fotoUrl(),
                    'detail_url' => route('lokasi.show', $lokasi->id),
                    'google_maps_url' => $lokasi->googleMapsUrl(),
                    'is_unggulan' => (bool) $lokasi->is_unggulan,
                    'kategori_id' => $lokasi->kategori_id,
                    'kategori_nama' => $lokasi->kategori?->nama_kategori ?? 'Umum',
                    'kategori_ikon' => $lokasi->kategori?->ikon ?? 'bi-geo-alt-fill',
                    'kategori_warna' => $lokasi->kategori?->warna ?? '#0f766e',
                    'fasilitas' => $lokasi->fasilitas->map(fn ($f) => [
                        'id' => $f->id,
                        'nama_fasilitas' => $f->nama_fasilitas,
                        'jenis_fasilitas' => $f->jenis_fasilitas,
                        'kondisi' => $f->kondisiLabel(),
                    ])->values(),
                    'umkm' => $lokasi->umkm->map(fn ($u) => [
                        'id' => $u->id,
                        'nama_usaha' => $u->nama_usaha,
                        'jenis_usaha' => $u->jenis_usaha,
                        'nama_pemilik' => $u->nama_pemilik,
                        'nomor_telepon' => $u->nomor_telepon,
                    ])->values(),
                ],
            ];
        });
    }

    private function buildFasilitasFeatures(Request $request): Collection
    {
        $kategoriIds = $this->parseKategoriIds($request);
        $term = $request->filled('q') ? '%'.mb_strtolower(trim($request->string('q')->toString())).'%' : null;

        $query = Fasilitas::query()
            ->with('lokasi.kategori')
            ->published()
            ->whereHas('lokasi', function ($q) use ($kategoriIds) {
                $q->published()->hasValidCoordinates();
                if (! empty($kategoriIds)) {
                    $q->whereIn('kategori_id', $kategoriIds);
                }
            });

        if ($term) {
            $query->where(function ($sub) use ($term) {
                $sub->whereRaw('LOWER(nama_fasilitas) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(jenis_fasilitas) LIKE ?', [$term])
                    ->orWhereHas('lokasi', fn ($lq) => $lq->search(trim($term, '%')));
            });
        }

        return $query->orderBy('nama_fasilitas')->get()->map(function (Fasilitas $fasilitas) {
            $lokasi = $fasilitas->lokasi;

            return [
                'type' => 'Feature',
                'geometry' => [
                    'type' => 'Point',
                    'coordinates' => [(float) $lokasi->longitude, (float) $lokasi->latitude],
                ],
                'properties' => [
                    'feature_type' => 'fasilitas',
                    'id' => $fasilitas->id,
                    'nama_lokasi' => $fasilitas->nama_fasilitas,
                    'kategori_nama' => 'Fasilitas: '.$fasilitas->jenis_fasilitas,
                    'kategori_ikon' => 'bi-building-check',
                    'kategori_warna' => '#0369a1',
                    'kondisi' => $fasilitas->kondisiLabel(),
                    'deskripsi' => str($fasilitas->deskripsi ?: 'Fasilitas umum kawasan Pantai Jumiang.')->limit(140)->toString(),
                    'alamat' => $lokasi->alamat,
                    'latitude' => (float) $lokasi->latitude,
                    'longitude' => (float) $lokasi->longitude,
                    'foto_url' => $fasilitas->fotoUrl(),
                    'lokasi_id' => $lokasi->id,
                    'lokasi_induk' => $lokasi->nama_lokasi,
                    'detail_url' => route('lokasi.show', $lokasi->id),
                    'google_maps_url' => $lokasi->googleMapsUrl(),
                ],
            ];
        });
    }

    private function buildUmkmFeatures(Request $request): Collection
    {
        $kategoriIds = $this->parseKategoriIds($request);
        $term = $request->filled('q') ? '%'.mb_strtolower(trim($request->string('q')->toString())).'%' : null;

        $query = Umkm::query()
            ->with('lokasi.kategori')
            ->published()
            ->whereHas('lokasi', function ($q) use ($kategoriIds) {
                $q->published()->hasValidCoordinates();
                if (! empty($kategoriIds)) {
                    $q->whereIn('kategori_id', $kategoriIds);
                }
            });

        if ($term) {
            $query->where(function ($sub) use ($term) {
                $sub->whereRaw('LOWER(nama_usaha) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(jenis_usaha) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(nama_pemilik) LIKE ?', [$term])
                    ->orWhereHas('lokasi', fn ($lq) => $lq->search(trim($term, '%')));
            });
        }

        return $query->orderBy('nama_usaha')->get()->map(function (Umkm $umkm) {
            $lokasi = $umkm->lokasi;

            return [
                'type' => 'Feature',
                'geometry' => [
                    'type' => 'Point',
                    'coordinates' => [(float) $lokasi->longitude, (float) $lokasi->latitude],
                ],
                'properties' => [
                    'feature_type' => 'umkm',
                    'id' => $umkm->id,
                    'nama_lokasi' => $umkm->nama_usaha,
                    'kategori_nama' => 'UMKM: '.$umkm->jenis_usaha,
                    'kategori_ikon' => 'bi-shop',
                    'kategori_warna' => '#059669',
                    'nama_pemilik' => $umkm->nama_pemilik,
                    'nomor_telepon' => $umkm->nomor_telepon,
                    'deskripsi' => str($umkm->deskripsi ?: 'Pelaku UMKM lokal sekitar Pantai Jumiang.')->limit(140)->toString(),
                    'alamat' => $lokasi->alamat,
                    'latitude' => (float) $lokasi->latitude,
                    'longitude' => (float) $lokasi->longitude,
                    'foto_url' => $umkm->fotoUrl(),
                    'lokasi_id' => $lokasi->id,
                    'lokasi_induk' => $lokasi->nama_lokasi,
                    'detail_url' => route('lokasi.show', $lokasi->id),
                    'google_maps_url' => $lokasi->googleMapsUrl(),
                ],
            ];
        });
    }

    private function extractGeometry(Lokasi $lokasi): array
    {
        if (! empty($lokasi->geojson_geom)) {
            $decoded = json_decode($lokasi->geojson_geom, true);
            if (is_array($decoded) && isset($decoded['coordinates'])) {
                return $decoded;
            }
        }

        return [
            'type' => 'Point',
            'coordinates' => [(float) $lokasi->longitude, (float) $lokasi->latitude],
        ];
    }

    /**
     * @return list<int>
     */
    private function parseKategoriIds(Request $request): array
    {
        $raw = $request->input('kategori');

        if (is_array($raw)) {
            return collect($raw)->map(fn ($id) => (int) $id)->filter(fn ($id) => $id > 0)->values()->all();
        }

        if (is_string($raw) && $raw !== '') {
            return collect(explode(',', $raw))
                ->map(fn ($id) => (int) trim($id))
                ->filter(fn ($id) => $id > 0)
                ->values()
                ->all();
        }

        return [];
    }
}
