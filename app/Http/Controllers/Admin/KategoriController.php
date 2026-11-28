<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KategoriController extends Controller
{
    public function index(Request $request): View
    {
        $kategoris = Kategori::withCount('lokasi')
            ->when($request->filled('q'), function ($q) use ($request) {
                $like = '%'.mb_strtolower(trim($request->string('q')->toString())).'%';
                $q->whereRaw('LOWER(nama_kategori) LIKE ?', [$like]);
            })
            ->orderBy('nama_kategori')
            ->paginate(10)
            ->withQueryString();

        return view('admin.kategori.index', compact('kategoris'));
    }

    public function create(): View
    {
        return view('admin.kategori.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
            'ikon' => ['required', 'string', 'max:60'],
            'warna' => ['required', 'string', 'max:20'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $validated['slug'] = Kategori::generateUniqueSlug($validated['nama_kategori']);

        Kategori::create($validated);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    public function show(Kategori $kategori): RedirectResponse
    {
        return redirect()->route('admin.kategori.edit', $kategori);
    }

    public function edit(Kategori $kategori): View
    {
        return view('admin.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
            'ikon' => ['required', 'string', 'max:60'],
            'warna' => ['required', 'string', 'max:20'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $validated['slug'] = Kategori::generateUniqueSlug($validated['nama_kategori'], $kategori->id);
        $kategori->update($validated);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori): RedirectResponse
    {
        if ($kategori->lokasi()->exists()) {
            return redirect()->route('admin.kategori.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh data lokasi.');
        }

        $kategori->delete();

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
