<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lokasi;
use App\Models\Umkm;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UmkmController extends Controller
{
    public function index(Request $request): View
    {
        $lokasis = Lokasi::orderBy('nama_lokasi')->get();
        $jenisList = Umkm::query()->select('jenis_usaha')->distinct()->orderBy('jenis_usaha')->pluck('jenis_usaha');

        $umkms = Umkm::with('lokasi')
            ->when($request->filled('lokasi'), fn ($q) => $q->where('lokasi_id', $request->integer('lokasi')))
            ->when($request->filled('jenis'), fn ($q) => $q->where('jenis_usaha', $request->string('jenis')->toString()))
            ->when($request->filled('status'), fn ($q) => $q->where('status_publikasi', $request->string('status')->toString()))
            ->when($request->filled('q'), function ($q) use ($request) {
                $like = '%'.mb_strtolower(trim($request->string('q')->toString())).'%';
                $q->where(function ($sub) use ($like) {
                    $sub->whereRaw('LOWER(nama_usaha) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(jenis_usaha) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(nama_pemilik) LIKE ?', [$like]);
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.umkm.index', compact('umkms', 'lokasis', 'jenisList'));
    }

    public function create(): View
    {
        $lokasis = Lokasi::orderBy('nama_lokasi')->get();

        return view('admin.umkm.create', compact('lokasis'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);
        $validated['is_rekomendasi'] = $request->boolean('is_rekomendasi');

        if ($request->hasFile('foto_produk')) {
            $validated['foto_produk'] = $request->file('foto_produk')->store('umkm', 'public');
        }

        DB::transaction(function () use ($validated) {
            Umkm::create($validated);
        });

        return redirect()->route('admin.umkm.index')
            ->with('success', 'Data UMKM berhasil ditambahkan.');
    }

    public function show(Umkm $umkm): View
    {
        $umkm->load('lokasi.kategori');

        return view('admin.umkm.show', compact('umkm'));
    }

    public function edit(Umkm $umkm): View
    {
        $lokasis = Lokasi::orderBy('nama_lokasi')->get();

        return view('admin.umkm.edit', compact('umkm', 'lokasis'));
    }

    public function update(Request $request, Umkm $umkm): RedirectResponse
    {
        $validated = $this->validateData($request);
        $validated['is_rekomendasi'] = $request->boolean('is_rekomendasi');

        if ($request->hasFile('foto_produk')) {
            $this->deleteStoredPhoto($umkm->foto_produk);
            $validated['foto_produk'] = $request->file('foto_produk')->store('umkm', 'public');
        }

        DB::transaction(function () use ($umkm, $validated) {
            $umkm->update($validated);
        });

        return redirect()->route('admin.umkm.index')
            ->with('success', 'Data UMKM berhasil diperbarui.');
    }

    public function destroy(Umkm $umkm): RedirectResponse
    {
        DB::transaction(function () use ($umkm) {
            $this->deleteStoredPhoto($umkm->foto_produk);
            $umkm->delete();
        });

        return redirect()->route('admin.umkm.index')
            ->with('success', 'Data UMKM berhasil dihapus.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'lokasi_id' => ['required', 'integer', Rule::exists('lokasi', 'id')],
            'nama_usaha' => ['required', 'string', 'max:180'],
            'jenis_usaha' => ['required', 'string', 'max:100'],
            'nama_pemilik' => ['required', 'string', 'max:140'],
            'deskripsi' => ['nullable', 'string'],
            'nomor_telepon' => ['nullable', 'string', 'max:30'],
            'status_publikasi' => ['required', Rule::in(['published', 'draft'])],
            'foto_produk' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }

    private function deleteStoredPhoto(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'images/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
