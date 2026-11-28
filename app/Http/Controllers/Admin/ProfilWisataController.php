<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfilWisata;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfilWisataController extends Controller
{
    public function edit(): View
    {
        $profil = ProfilWisata::first();

        return view('admin.profil-wisata.edit', compact('profil'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'subjudul' => ['nullable', 'string', 'max:255'],
            'sejarah' => ['required', 'string'],
            'gambaran_umum' => ['required', 'string'],
            'daya_tarik' => ['required', 'string'],
            'potensi_ekonomi' => ['required', 'string'],
            'potensi_umkm' => ['required', 'string'],
            'informasi_geografis' => ['required', 'string'],
            'kontak_pengelola' => ['nullable', 'string', 'max:100'],
            'email_pengelola' => ['nullable', 'email', 'max:120'],
            'alamat_sekretariat' => ['nullable', 'string', 'max:255'],
            'foto_kawasan' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $profil = ProfilWisata::first();

        if ($request->hasFile('foto_kawasan')) {
            if ($profil && $profil->foto_kawasan && ! str_starts_with($profil->foto_kawasan, 'images/')) {
                Storage::disk('public')->delete($profil->foto_kawasan);
            }
            $validated['foto_kawasan'] = $request->file('foto_kawasan')->store('profil', 'public');
        }

        if ($profil) {
            $profil->update($validated);
        } else {
            ProfilWisata::create($validated);
        }

        return redirect()->route('admin.profil-wisata.edit')
            ->with('success', 'Profil wisata Pantai Jumiang berhasil diperbarui.');
    }
}
