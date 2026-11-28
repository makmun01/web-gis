@extends('layouts.admin')

@section('title', 'Dashboard Pengelola — JUMIANG GIS')
@section('page_title', 'Dashboard Pengelola Wisata')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
@endpush

@section('content')
<div class="alert alert-info border-0 shadow-sm small mb-4">
    <i class="bi bi-info-circle-fill me-2"></i>
    Anda masuk sebagai <strong>Pengelola Wisata</strong>. Anda dapat melihat dan memperbarui data lokasi serta mengelola fasilitas umum kawasan Pantai Jumiang.
</div>

{{-- Kartu Ringkasan Pengelola --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat-tile h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small text-muted fw-semibold">Lokasi Dikelola</span>
                <span class="stat-icon bg-teal bg-opacity-10 text-teal"><i class="bi bi-geo-alt-fill"></i></span>
            </div>
            <div class="fs-2 fw-bold">{{ $totals['lokasi'] }}</div>
            <a href="{{ route('admin.lokasi.index') }}" class="small text-teal text-decoration-none fw-semibold">Kelola lokasi &rarr;</a>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-tile h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small text-muted fw-semibold">Lokasi Terpublikasi</span>
                <span class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-check2-circle"></i></span>
            </div>
            <div class="fs-2 fw-bold">{{ $totals['lokasi_published'] }}</div>
            <span class="small text-muted">Tampil di peta publik</span>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-tile h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small text-muted fw-semibold">Total Fasilitas</span>
                <span class="stat-icon bg-primary bg-opacity-10 text-ocean"><i class="bi bi-building-check"></i></span>
            </div>
            <div class="fs-2 fw-bold">{{ $totals['fasilitas'] }}</div>
            <a href="{{ route('admin.fasilitas.index') }}" class="small text-ocean text-decoration-none fw-semibold">Kelola fasilitas &rarr;</a>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-tile h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small text-muted fw-semibold">Perlu Perhatian</span>
                <span class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-tools"></i></span>
            </div>
            <div class="fs-2 fw-bold">{{ $totals['fasilitas_perhatian'] }}</div>
            <span class="small text-muted">Rusak ringan / perbaikan</span>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card card-coastal p-4 h-100">
            <h6 class="fw-bold mb-3"><i class="bi bi-pie-chart-fill text-ocean me-2"></i>Ringkasan Kondisi Fasilitas</h6>
            <div style="height: 240px;" class="mb-3">
                <canvas id="chartFasilitasPengelola"></canvas>
            </div>
            <div class="row g-2 small">
                @foreach ($kondisiSummary as $summary)
                    <div class="col-6">
                        <div class="border rounded-3 px-3 py-2 d-flex justify-content-between align-items-center bg-light">
                            <span>{{ $summary['label'] }}</span>
                            <span class="fw-bold">{{ $summary['count'] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card card-coastal p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-map-fill text-teal me-2"></i>Peta Lokasi Wisata</h6>
                <a href="{{ route('peta') }}" target="_blank" class="btn btn-sm btn-teal rounded-pill px-3">
                    Buka Peta GIS <i class="bi bi-box-arrow-up-right ms-1"></i>
                </a>
            </div>
            <div id="pengelolaMiniMap" class="mini-map-wrapper" style="height: 280px;"></div>
            <div class="d-flex flex-wrap gap-2 mt-2 small">
                <span class="badge bg-success bg-opacity-10 text-success border rounded-pill px-3 py-1">
                    <i class="bi bi-check-circle me-1"></i>{{ $totals['lokasi_valid_coords'] }} Koordinat Valid
                </span>
                @if ($totals['lokasi_invalid_coords'] > 0)
                    <span class="badge bg-danger bg-opacity-10 text-danger border rounded-pill px-3 py-1">
                        <i class="bi bi-exclamation-triangle me-1"></i>{{ $totals['lokasi_invalid_coords'] }} Perlu Verifikasi
                    </span>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card card-coastal p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-geo-alt text-teal me-2"></i>Informasi Lokasi Terbaru</h6>
                <a href="{{ route('admin.lokasi.create') }}" class="btn btn-sm btn-outline-teal rounded-pill">+ Tambah</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Nama Lokasi</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentLokasi as $lok)
                            <tr>
                                <td class="fw-semibold">{{ $lok->nama_lokasi }}</td>
                                <td>{{ $lok->kategori?->nama_kategori }}</td>
                                <td><span class="badge {{ $lok->status_publikasi === 'published' ? 'bg-success' : 'bg-secondary' }} rounded-pill">{{ ucfirst($lok->status_publikasi) }}</span></td>
                                <td class="text-end"><a href="{{ route('admin.lokasi.edit', $lok) }}" class="btn btn-sm btn-outline-primary">Edit</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">Belum ada data lokasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card card-coastal p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-building-check text-ocean me-2"></i>Data Fasilitas Terbaru</h6>
                <a href="{{ route('admin.fasilitas.create') }}" class="btn btn-sm btn-outline-teal rounded-pill">+ Tambah</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Fasilitas</th>
                            <th>Lokasi</th>
                            <th>Kondisi</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentFasilitas as $fas)
                            <tr>
                                <td class="fw-semibold">{{ $fas->nama_fasilitas }}</td>
                                <td>{{ str($fas->lokasi?->nama_lokasi ?? '-')->limit(28) }}</td>
                                <td><span class="badge {{ $fas->kondisiBadgeClass() }} rounded-pill">{{ $fas->kondisiLabel() }}</span></td>
                                <td class="text-end"><a href="{{ route('admin.fasilitas.edit', $fas) }}" class="btn btn-sm btn-outline-primary">Edit</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">Belum ada data fasilitas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    new Chart(document.getElementById('chartFasilitasPengelola'), {
        type: 'doughnut',
        data: {
            labels: @json($chartFasilitas['labels']),
            datasets: [{
                data: @json($chartFasilitas['counts']),
                backgroundColor: ['#059669', '#0284c7', '#d97706', '#dc2626']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } }
        }
    });

    const esc = (str) => { const d = document.createElement('div'); d.textContent = str ?? ''; return d.innerHTML; };
    const markers = @json($mapMarkers);
    const map = L.map('pengelolaMiniMap').setView([-7.2297, 113.5384], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    if (markers.length > 0) {
        const bounds = [];
        markers.forEach((m) => {
            const latLng = [m.latitude, m.longitude];
            bounds.push(latLng);
            const icon = L.divIcon({
                className: 'custom-div-icon',
                html: `<div class="custom-marker-pin" style="background-color: ${esc(m.kategori_warna)};"><i class="bi ${esc(m.kategori_ikon)}"></i></div>`,
                iconSize: [36, 36],
                iconAnchor: [18, 36],
                popupAnchor: [0, -34]
            });
            L.marker(latLng, { icon })
                .bindPopup(`<strong>${esc(m.nama_lokasi)}</strong><br><small>${esc(m.kategori_nama)}</small><br><a href="${esc(m.edit_url)}">Perbarui</a>`)
                .addTo(map);
        });
        map.fitBounds(bounds, { padding: [30, 30], maxZoom: 16 });
    }
});
</script>
@endpush
