@extends('layouts.admin')

@section('title', 'Dashboard Admin — JUMIANG GIS')
@section('page_title', 'Dashboard Administrator')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
@endpush

@section('content')
{{-- 4 Kartu Statistik Utama --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat-tile h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small text-muted fw-semibold">Total Lokasi Wisata</span>
                <span class="stat-icon bg-teal bg-opacity-10 text-teal"><i class="bi bi-geo-alt-fill"></i></span>
            </div>
            <div class="fs-2 fw-bold">{{ $totals['lokasi'] }}</div>
            <div class="d-flex justify-content-between align-items-center mt-2">
                <small class="text-muted">{{ $totals['lokasi_published'] }} terpublikasi</small>
                <a href="{{ route('admin.lokasi.index') }}" class="small text-teal text-decoration-none fw-semibold">Kelola &rarr;</a>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-tile h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small text-muted fw-semibold">Total Fasilitas</span>
                <span class="stat-icon bg-primary bg-opacity-10 text-ocean"><i class="bi bi-building-check"></i></span>
            </div>
            <div class="fs-2 fw-bold">{{ $totals['fasilitas'] }}</div>
            <div class="d-flex justify-content-between align-items-center mt-2">
                <small class="text-muted">{{ $totals['fasilitas_perhatian'] }} perlu perhatian</small>
                <a href="{{ route('admin.fasilitas.index') }}" class="small text-ocean text-decoration-none fw-semibold">Kelola &rarr;</a>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-tile h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small text-muted fw-semibold">Total UMKM</span>
                <span class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-shop"></i></span>
            </div>
            <div class="fs-2 fw-bold">{{ $totals['umkm'] }}</div>
            <div class="d-flex justify-content-between align-items-center mt-2">
                <small class="text-muted">Ekonomi pesisir</small>
                <a href="{{ route('admin.umkm.index') }}" class="small text-success text-decoration-none fw-semibold">Kelola &rarr;</a>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-tile h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small text-muted fw-semibold">Total Berita</span>
                <span class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-newspaper"></i></span>
            </div>
            <div class="fs-2 fw-bold">{{ $totals['berita'] }}</div>
            <div class="d-flex justify-content-between align-items-center mt-2">
                <small class="text-muted">{{ $totals['kategori'] }} kategori &bull; {{ $totals['users'] }} user</small>
                <a href="{{ route('admin.berita.index') }}" class="small text-warning text-decoration-none fw-semibold">Kelola &rarr;</a>
            </div>
        </div>
    </div>
</div>

{{-- Grafik Statistik (4 Chart.js Dinamis) --}}
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card card-coastal p-4 h-100">
            <h6 class="fw-bold mb-3"><i class="bi bi-bar-chart-fill text-teal me-2"></i>Jumlah Lokasi Berdasarkan Kategori</h6>
            <div style="height: 260px;">
                <canvas id="chartKategori"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card card-coastal p-4 h-100">
            <h6 class="fw-bold mb-3"><i class="bi bi-pie-chart-fill text-success me-2"></i>Jumlah UMKM Berdasarkan Jenis Usaha</h6>
            <div style="height: 260px;">
                <canvas id="chartUmkmJenis"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card card-coastal p-4 h-100">
            <h6 class="fw-bold mb-3"><i class="bi bi-building-check text-ocean me-2"></i>Perbandingan Kondisi Fasilitas</h6>
            <div style="height: 250px;">
                <canvas id="chartFasilitas"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card card-coastal p-4 h-100">
            <h6 class="fw-bold mb-3"><i class="bi bi-graph-up-arrow text-teal me-2"></i>Aktivitas Penambahan Data (7 Hari Terakhir)</h6>
            <div style="height: 250px;">
                <canvas id="chartAktivitasWaktu"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Peta Ringkasan & Aktivitas Terbaru --}}
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card card-coastal p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-map-fill text-teal me-2"></i>Peta Ringkasan Lokasi</h6>
                <a href="{{ route('peta') }}" target="_blank" class="btn btn-sm btn-teal rounded-pill px-3">
                    Buka Peta GIS <i class="bi bi-box-arrow-up-right ms-1"></i>
                </a>
            </div>
            <div id="adminMiniMap" class="mini-map-wrapper" style="height: 310px;"></div>
            <div class="d-flex flex-wrap gap-2 mt-3 small">
                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-1">
                    <i class="bi bi-check-circle me-1"></i>{{ $totals['lokasi_valid_coords'] }} Koordinat Valid
                </span>
                @if ($totals['lokasi_invalid_coords'] > 0)
                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 rounded-pill px-3 py-1">
                        <i class="bi bi-exclamation-triangle me-1"></i>{{ $totals['lokasi_invalid_coords'] }} Belum Valid
                    </span>
                @else
                    <span class="badge bg-light text-muted border rounded-pill px-3 py-1">Semua lokasi memiliki koordinat valid</span>
                @endif
            </div>
            @if ($lokasiInvalidCoords->isNotEmpty())
                <div class="alert alert-warning py-2 px-3 small mt-2 mb-0">
                    <strong>Perlu Lengkapi Koordinat:</strong>
                    @foreach ($lokasiInvalidCoords->take(3) as $inv)
                        <a href="{{ route('admin.lokasi.edit', $inv) }}" class="d-block text-dark">{{ $inv->nama_lokasi }}</a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card card-coastal p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-clock-history text-ocean me-2"></i>Aktivitas Data Terbaru</h6>
                <span class="small text-muted">Berdasarkan timestamp database</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small">
                        <tr>
                            <th>Modul</th>
                            <th>Nama Data</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse ($recentActivities as $act)
                            <tr>
                                <td><span class="badge {{ $act['badge'] }} rounded-pill"><i class="bi {{ $act['ikon'] }} me-1"></i>{{ $act['modul'] }}</span></td>
                                <td>
                                    <div class="fw-semibold">{{ str($act['nama'])->limit(36) }}</div>
                                    <div class="text-muted">{{ str($act['keterangan'])->limit(36) }}</div>
                                </td>
                                <td class="text-muted text-nowrap">{{ $act['tanggal']?->format('d M Y H:i') }}</td>
                                <td><span class="badge {{ $act['status_class'] }} rounded-pill">{{ $act['status'] }}</span></td>
                                <td class="text-end">
                                    <a href="{{ $act['url'] }}" class="btn btn-sm btn-outline-secondary">{{ $act['label'] }}</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data tercatat.</td></tr>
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
    new Chart(document.getElementById('chartKategori'), {
        type: 'bar',
        data: {
            labels: @json($chartKategori['labels']),
            datasets: [{
                label: 'Jumlah Lokasi',
                data: @json($chartKategori['counts']),
                backgroundColor: @json($chartKategori['colors']),
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });

    new Chart(document.getElementById('chartUmkmJenis'), {
        type: 'doughnut',
        data: {
            labels: @json($chartUmkmJenis['labels']),
            datasets: [{
                data: @json($chartUmkmJenis['counts']),
                backgroundColor: ['#0f766e', '#0369a1', '#059669', '#d97706', '#7c3aed']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } }
        }
    });

    new Chart(document.getElementById('chartFasilitas'), {
        type: 'bar',
        data: {
            labels: @json($chartFasilitas['labels']),
            datasets: [{
                label: 'Jumlah Fasilitas',
                data: @json($chartFasilitas['counts']),
                backgroundColor: ['#059669', '#0284c7', '#d97706', '#dc2626'],
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });

    new Chart(document.getElementById('chartAktivitasWaktu'), {
        type: 'line',
        data: {
            labels: @json($chartAktivitasWaktu['labels']),
            datasets: [{
                label: 'Data Ditambahkan',
                data: @json($chartAktivitasWaktu['counts']),
                borderColor: '#0f766e',
                backgroundColor: 'rgba(15, 118, 110, 0.14)',
                fill: true,
                tension: 0.35
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });

    const esc = (str) => { const d = document.createElement('div'); d.textContent = str ?? ''; return d.innerHTML; };
    const markers = @json($mapMarkers);
    const map = L.map('adminMiniMap').setView([-7.2297, 113.5384], 15);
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
                .bindPopup(`<strong>${esc(m.nama_lokasi)}</strong><br><small>${esc(m.kategori_nama)} (${esc(m.status)})</small><br><a href="${esc(m.edit_url)}">Kelola Lokasi</a>`)
                .addTo(map);
        });
        map.fitBounds(bounds, { padding: [30, 30], maxZoom: 16 });
    }
});
</script>
@endpush
