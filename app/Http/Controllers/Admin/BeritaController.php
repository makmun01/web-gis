<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BeritaController extends Controller
{
    public function index(Request $request): View
    {
        $beritas = Berita::with('penulis')
            ->when($request->filled('status'), fn ($q) => $q->where('status_publikasi', $request->string('status')->toString()))
            ->when($request->filled('q'), function ($q) use ($request) {
                $like = '%'.mb_strtolower(trim($request->string('q')->toString())).'%';
                $q->where(function ($sub) use ($like) {
                    $sub->whereRaw('LOWER(judul) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(COALESCE(nama_penulis, \'\')) LIKE ?', [$like]);
                });
            })
            ->orderByDesc('tanggal_publikasi')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.berita.index', compact('beritas'));
    }

    public function create(): View
    {
        return view('admin.berita.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);
        $validated['user_id'] = $request->user()->id;
        $validated['nama_penulis'] = ! empty($validated['nama_penulis'])
            ? $validated['nama_penulis']
            : $request->user()->name;
        $validated['slug'] = ! empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : Berita::generateUniqueSlug($validated['judul']);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('berita', 'public');
        }

        DB::transaction(function () use ($validated) {
            Berita::create($validated);
        });

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita wisata berhasil disimpan.');
    }

    public function show(Berita $beritum): View
    {
        $berita = $beritum->load('penulis');

        return view('admin.berita.show', compact('berita'));
    }

    public function edit(Berita $beritum): View
    {
        $berita = $beritum;

        return view('admin.berita.edit', compact('berita'));
    }

    public function update(Request $request, Berita $beritum): RedirectResponse
    {
        $validated = $this->validateData($request, $beritum->id);
        $validated['nama_penulis'] = ! empty($validated['nama_penulis'])
            ? $validated['nama_penulis']
            : ($beritum->penulis?->name ?? $request->user()->name);
        $validated['slug'] = ! empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : Berita::generateUniqueSlug($validated['judul'], $beritum->id);

        if ($request->hasFile('gambar')) {
            $this->deleteStoredPhoto($beritum->gambar);
            $validated['gambar'] = $request->file('gambar')->store('berita', 'public');
        }

        DB::transaction(function () use ($beritum, $validated) {
            $beritum->update($validated);
        });

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita wisata berhasil diperbarui.');
    }

    public function destroy(Berita $beritum): RedirectResponse
    {
        DB::transaction(function () use ($beritum) {
            $this->deleteStoredPhoto($beritum->gambar);
            $beritum->delete();
        });

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita wisata berhasil dihapus.');
    }

    private function validateData(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220', Rule::unique('berita', 'slug')->ignore($ignoreId)],
            'nama_penulis' => ['nullable', 'string', 'max:140'],
            'isi' => ['required', 'string'],
            'tanggal_publikasi' => ['required', 'date'],
            'status_publikasi' => ['required', Rule::in(['published', 'draft'])],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }

    private function deleteStoredPhoto(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'images/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
