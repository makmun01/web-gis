<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Fasilitas;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\Umkm;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $isAdmin = $user->isAdmin();

        $validQuery = Lokasi::query()->hasValidCoordinates();
        $koordinatValidCount = (clone $validQuery)->count();
        $validIds = (clone $validQuery)->pluck('id');
        $lokasiInvalidCoords = Lokasi::with('kategori')
            ->whereNotIn('id', $validIds)
            ->latest()
            ->get();

        $totals = [
            'lokasi' => Lokasi::count(),
            'lokasi_published' => Lokasi::published()->count(),
            'lokasi_valid_coords' => $koordinatValidCount,
            'lokasi_invalid_coords' => $lokasiInvalidCoords->count(),
            'kategori' => Kategori::count(),
            'fasilitas' => Fasilitas::count(),
            'fasilitas_perhatian' => Fasilitas::whereIn('kondisi', ['rusak_ringan', 'perbaikan'])->count(),
            'umkm' => Umkm::count(),
            'berita' => Berita::count(),
            'users' => User::count(),
        ];

        $kategoriStats = Kategori::withCount('lokasi')
            ->orderBy('nama_kategori')
            ->get();

        $chartKategori = [
            'labels' => $kategoriStats->pluck('nama_kategori')->values(),
            'counts' => $kategoriStats->pluck('lokasi_count')->values(),
            'colors' => $kategoriStats->pluck('warna')->values(),
        ];

        $umkmJenisStats = Umkm::query()
            ->select('jenis_usaha', DB::raw('COUNT(*) as total'))
            ->groupBy('jenis_usaha')
            ->orderByDesc('total')
            ->get();

        $chartUmkmJenis = [
            'labels' => $umkmJenisStats->pluck('jenis_usaha')->values(),
            'counts' => $umkmJenisStats->pluck('total')->map(fn ($v) => (int) $v)->values(),
        ];

        $kondisiCounts = [];
        $kondisiLabels = [];
        $kondisiSummary = [];
        foreach (Fasilitas::KONDISI_OPTIONS as $key => $label) {
            $count = Fasilitas::where('kondisi', $key)->count();
            $kondisiLabels[] = $label;
            $kondisiCounts[] = $count;
            $kondisiSummary[$key] = [
                'label' => $label,
                'count' => $count,
            ];
        }

        $chartFasilitas = [
            'labels' => $kondisiLabels,
            'counts' => $kondisiCounts,
        ];

        // Real time-series activity from database created_at timestamps over the last 7 days
        $days = collect(range(6, 0))->map(fn ($offset) => Carbon::today()->subDays($offset));
        $timelineLabels = $days->map(fn (Carbon $d) => $d->translatedFormat('d M'))->values();
        $timelineCounts = $days->map(function (Carbon $d) {
            $start = $d->copy()->startOfDay();
            $end = $d->copy()->endOfDay();

            return Lokasi::whereBetween('created_at', [$start, $end])->count()
                + Fasilitas::whereBetween('created_at', [$start, $end])->count()
                + Umkm::whereBetween('created_at', [$start, $end])->count()
                + Berita::whereBetween('created_at', [$start, $end])->count();
        })->values();

        $chartAktivitasWaktu = [
            'labels' => $timelineLabels,
            'counts' => $timelineCounts,
        ];

        $mapMarkers = Lokasi::with('kategori')
            ->hasValidCoordinates()
            ->latest()
            ->get()
            ->map(fn (Lokasi $lokasi) => [
                'id' => $lokasi->id,
                'nama_lokasi' => $lokasi->nama_lokasi,
                'alamat' => $lokasi->alamat,
                'latitude' => (float) $lokasi->latitude,
                'longitude' => (float) $lokasi->longitude,
                'status' => ucfirst($lokasi->status_publikasi),
                'kategori_nama' => $lokasi->kategori?->nama_kategori ?? 'Umum',
                'kategori_ikon' => $lokasi->kategori?->ikon ?? 'bi-geo-alt-fill',
                'kategori_warna' => $lokasi->kategori?->warna ?? '#0f766e',
                'edit_url' => route('admin.lokasi.edit', $lokasi->id),
                'detail_url' => route('lokasi.show', $lokasi->id),
            ])
            ->values();

        $recentLokasi = Lokasi::with('kategori')->latest('created_at')->take(5)->get();
        $recentFasilitas = Fasilitas::with('lokasi')->latest('created_at')->take(5)->get();

        $recentActivities = collect()
            ->merge(
                $recentLokasi->map(fn ($item) => [
                    'modul' => 'Lokasi',
                    'ikon' => 'bi-geo-alt-fill',
                    'badge' => 'bg-teal',
                    'nama' => $item->nama_lokasi,
                    'keterangan' => $item->kategori?->nama_kategori ?? 'Umum',
                    'status' => ucfirst($item->status_publikasi),
                    'status_class' => $item->status_publikasi === 'published' ? 'bg-success' : 'bg-secondary',
                    'tanggal' => $item->created_at,
                    'url' => route('admin.lokasi.edit', $item->id),
                    'label' => 'Edit',
                ])
            )
            ->merge(
                $recentFasilitas->map(fn ($item) => [
                    'modul' => 'Fasilitas',
                    'ikon' => 'bi-building-check',
                    'badge' => 'bg-primary',
                    'nama' => $item->nama_fasilitas,
                    'keterangan' => $item->lokasi?->nama_lokasi ?? '-',
                    'status' => $item->kondisiLabel(),
                    'status_class' => $item->kondisiBadgeClass(),
                    'tanggal' => $item->created_at,
                    'url' => route('admin.fasilitas.edit', $item->id),
                    'label' => 'Edit',
                ])
            );

        if ($isAdmin) {
            $recentActivities = $recentActivities
                ->merge(
                    Umkm::with('lokasi')->latest('created_at')->take(5)->get()->map(fn ($item) => [
                        'modul' => 'UMKM',
                        'ikon' => 'bi-shop',
                        'badge' => 'bg-success',
                        'nama' => $item->nama_usaha,
                        'keterangan' => $item->jenis_usaha.' • '.$item->nama_pemilik,
                        'status' => $item->is_rekomendasi ? 'Rekomendasi' : 'Terdaftar',
                        'status_class' => $item->is_rekomendasi ? 'bg-warning text-dark' : 'bg-info text-dark',
                        'tanggal' => $item->created_at,
                        'url' => route('admin.umkm.edit', $item->id),
                        'label' => 'Edit',
                    ])
                )
                ->merge(
                    Berita::latest('created_at')->take(5)->get()->map(fn ($item) => [
                        'modul' => 'Berita',
                        'ikon' => 'bi-newspaper',
                        'badge' => 'bg-warning text-dark',
                        'nama' => $item->judul,
                        'keterangan' => 'Publikasi: '.($item->tanggal_publikasi?->format('d M Y') ?? '-'),
                        'status' => ucfirst($item->status_publikasi),
                        'status_class' => $item->status_publikasi === 'published' ? 'bg-success' : 'bg-secondary',
                        'tanggal' => $item->created_at,
                        'url' => route('admin.berita.edit', $item->id),
                        'label' => 'Edit',
                    ])
                );
        }

        $recentActivities = $recentActivities
            ->sortByDesc('tanggal')
            ->take(10)
            ->values();

        if (! $isAdmin) {
            return view('admin.dashboard-pengelola', compact(
                'totals',
                'kondisiSummary',
                'chartFasilitas',
                'mapMarkers',
                'lokasiInvalidCoords',
                'recentLokasi',
                'recentFasilitas',
                'recentActivities'
            ));
        }

        return view('admin.dashboard', compact(
            'totals',
            'chartKategori',
            'chartUmkmJenis',
            'chartFasilitas',
            'chartAktivitasWaktu',
            'mapMarkers',
            'lokasiInvalidCoords',
            'recentActivities'
        ));
    }
}
