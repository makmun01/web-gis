<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Lokasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LokasiController extends Controller
{
    public function index(Request $request): View
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        $lokasis = Lokasi::with(['kategori', 'user'])
            ->withCount(['fasilitas', 'umkm'])
            ->when($request->filled('kategori'), fn ($q) => $q->where('kategori_id', $request->integer('kategori')))
            ->when($request->filled('status'), fn ($q) => $q->where('status_publikasi', $request->string('status')->toString()))
            ->when($request->filled('q'), fn ($q) => $q->search($request->string('q')->toString()))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.lokasi.index', compact('lokasis', 'kategoris'));
    }

    public function create(): View
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('admin.lokasi.create', compact('kategoris'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);
        $validated['user_id'] = $request->user()->id;
        $validated['slug'] = Lokasi::generateUniqueSlug($validated['nama_lokasi']);
        $validated['is_unggulan'] = $request->boolean('is_unggulan');

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('lokasi', 'public');
        }

        DB::transaction(function () use ($validated) {
            Lokasi::create($validated);
        });

        return redirect()->route('admin.lokasi.index')
            ->with('success', 'Data lokasi wisata berhasil ditambahkan.');
    }

    public function show(Lokasi $lokasi): View
    {
        $lokasi->load(['kategori', 'user', 'fasilitas', 'umkm']);

        $postgisInfo = null;
        if (DB::getDriverName() === 'pgsql') {
            $postgisInfo = DB::selectOne(
                'SELECT ST_AsText(koordinat) AS wkt, ST_SRID(koordinat) AS srid FROM lokasi WHERE id = ?',
                [$lokasi->id]
            );
        }

        return view('admin.lokasi.show', compact('lokasi', 'postgisInfo'));
    }

    public function edit(Lokasi $lokasi): View
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('admin.lokasi.edit', compact('lokasi', 'kategoris'));
    }

    public function update(Request $request, Lokasi $lokasi): RedirectResponse
    {
        $validated = $this->validateData($request, $lokasi->id);
        $validated['slug'] = Lokasi::generateUniqueSlug($validated['nama_lokasi'], $lokasi->id);
        $validated['is_unggulan'] = $request->boolean('is_unggulan');

        if ($request->hasFile('foto')) {
            $this->deleteStoredPhoto($lokasi->foto);
            $validated['foto'] = $request->file('foto')->store('lokasi', 'public');
        }

        DB::transaction(function () use ($lokasi, $validated) {
            $lokasi->update($validated);
        });

        return redirect()->route('admin.lokasi.index')
            ->with('success', 'Data lokasi wisata berhasil diperbarui.');
    }

    public function destroy(Lokasi $lokasi): RedirectResponse
    {
        DB::transaction(function () use ($lokasi) {
            $this->deleteStoredPhoto($lokasi->foto);
            $lokasi->delete();
        });

        return redirect()->route('admin.lokasi.index')
            ->with('success', 'Data lokasi wisata berhasil dihapus.');
    }

    private function validateData(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'nama_lokasi' => ['required', 'string', 'max:180'],
            'kategori_id' => ['required', 'integer', Rule::exists('kategori', 'id')],
            'deskripsi' => ['required', 'string'],
            'alamat' => ['required', 'string', 'max:255'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'status_publikasi' => ['required', Rule::in(['published', 'draft'])],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'nama_lokasi.required' => 'Nama lokasi wajib diisi.',
            'kategori_id.required' => 'Kategori lokasi wajib dipilih.',
            'latitude.between' => 'Latitude harus berada di antara -90 sampai 90.',
            'longitude.between' => 'Longitude harus berada di antara -180 sampai 180.',
            'foto.mimes' => 'Foto hanya mendukung format JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);
    }

    private function deleteStoredPhoto(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'images/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
