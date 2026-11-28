<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use App\Models\Lokasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FasilitasController extends Controller
{
    public function index(Request $request): View
    {
        $lokasis = Lokasi::orderBy('nama_lokasi')->get();

        $fasilitas = Fasilitas::with('lokasi')
            ->when($request->filled('lokasi'), fn ($q) => $q->where('lokasi_id', $request->integer('lokasi')))
            ->when($request->filled('kondisi'), fn ($q) => $q->where('kondisi', $request->string('kondisi')->toString()))
            ->when($request->filled('jenis'), fn ($q) => $q->where('jenis_fasilitas', $request->string('jenis')->toString()))
            ->when($request->filled('status'), fn ($q) => $q->where('status_publikasi', $request->string('status')->toString()))
            ->when($request->filled('q'), function ($q) use ($request) {
                $like = '%'.mb_strtolower(trim($request->string('q')->toString())).'%';
                $q->where(function ($sub) use ($like) {
                    $sub->whereRaw('LOWER(nama_fasilitas) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(jenis_fasilitas) LIKE ?', [$like]);
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.fasilitas.index', compact('fasilitas', 'lokasis'));
    }

    public function create(): View
    {
        $lokasis = Lokasi::orderBy('nama_lokasi')->get();

        return view('admin.fasilitas.create', compact('lokasis'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('fasilitas', 'public');
        }

        DB::transaction(function () use ($validated) {
            Fasilitas::create($validated);
        });

        return redirect()->route('admin.fasilitas.index')
            ->with('success', 'Data fasilitas berhasil ditambahkan.');
    }

    public function show(Fasilitas $fasilita): View
    {
        $fasilitas = $fasilita->load('lokasi.kategori');

        return view('admin.fasilitas.show', compact('fasilitas'));
    }

    public function edit(Fasilitas $fasilita): View
    {
        $fasilitas = $fasilita;
        $lokasis = Lokasi::orderBy('nama_lokasi')->get();

        return view('admin.fasilitas.edit', compact('fasilitas', 'lokasis'));
    }

    public function update(Request $request, Fasilitas $fasilita): RedirectResponse
    {
        $validated = $this->validateData($request);

        if ($request->hasFile('foto')) {
            $this->deleteStoredPhoto($fasilita->foto);
            $validated['foto'] = $request->file('foto')->store('fasilitas', 'public');
        }

        DB::transaction(function () use ($fasilita, $validated) {
            $fasilita->update($validated);
        });

        return redirect()->route('admin.fasilitas.index')
            ->with('success', 'Data fasilitas berhasil diperbarui.');
    }

    public function destroy(Fasilitas $fasilita): RedirectResponse
    {
        DB::transaction(function () use ($fasilita) {
            $this->deleteStoredPhoto($fasilita->foto);
            $fasilita->delete();
        });

        return redirect()->route('admin.fasilitas.index')
            ->with('success', 'Data fasilitas berhasil dihapus.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'lokasi_id' => ['required', 'integer', Rule::exists('lokasi', 'id')],
            'nama_fasilitas' => ['required', 'string', 'max:160'],
            'jenis_fasilitas' => ['required', 'string', 'max:100'],
            'kondisi' => ['required', Rule::in(array_keys(Fasilitas::KONDISI_OPTIONS))],
            'status_publikasi' => ['required', Rule::in(['published', 'draft'])],
            'deskripsi' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }

    private function deleteStoredPhoto(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'images/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
