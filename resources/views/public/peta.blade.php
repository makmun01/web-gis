@extends('layouts.public')

@section('title', 'Peta GIS Interaktif — JUMIANG GIS')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" crossorigin="">
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css" crossorigin="">
@endpush

@section('content')
<div class="container py-4">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center mb-3 gap-2">
        <div>
            <h1 class="h3 fw-bold mb-1">Peta GIS Wisata Bahari Pantai Jumiang</h1>
            <p class="text-muted small mb-0">
                Peta interaktif persebaran objek wisata, fasilitas umum, area parkir, kuliner, UMKM, dan akses jalan berbasis PostgreSQL/PostGIS (SRID 4326).
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button type="button" id="btnGeolocate" class="btn btn-outline-teal btn-sm rounded-pill px-3">
                <i class="bi bi-crosshair me-1"></i> Lokasi Saya
            </button>
            <button type="button" id="btnFitAll" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                <i class="bi bi-fullscreen me-1"></i> Tampilkan Semua Data
            </button>
        </div>
    </div>

    <div class="alert alert-warning border-0 shadow-sm small py-2 mb-3">
        <i class="bi bi-info-circle-fill me-1"></i>
        <strong>Catatan Data Spasial:</strong> Titik lokasi bawaan bertanda <code>[DEMO]</code> adalah koordinat referensi pengujian sistem di kawasan Pantai Jumiang, Kec. Pademawu, Kab. Pamekasan dan bukan hasil survei pengukuran resmi.
    </div>

    {{-- Pencarian, Multi-Filter Kategori, & Kontrol Layer --}}
    <div class="card card-coastal p-3 mb-3">
        <form id="mapFilterForm" class="row g-3 align-items-end">
            <div class="col-lg-5">
                <label for="mapSearch" class="form-label small fw-semibold mb-1">Cari Nama Lokasi / Fasilitas / UMKM</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" id="mapSearch" class="form-control" value="{{ $searchQuery }}" placeholder="Ketik kata kunci lokasi...">
                    <button type="submit" class="btn btn-teal px-3">Cari</button>
                </div>
            </div>
            <div class="col-lg-4">
                <label class="form-label small fw-semibold mb-1 d-block">Tampilkan / Sembunyikan Layer</label>
                <div class="d-flex flex-wrap gap-3 small">
                    <div class="form-check mb-0">
                        <input class="form-check-input layer-toggle" type="checkbox" id="toggleLayerLokasi" value="lokasi" checked>
                        <label class="form-check-label fw-semibold text-teal" for="toggleLayerLokasi">Lokasi Wisata</label>
                    </div>
                    <div class="form-check mb-0">
                        <input class="form-check-input layer-toggle" type="checkbox" id="toggleLayerFasilitas" value="fasilitas">
                        <label class="form-check-label fw-semibold text-ocean" for="toggleLayerFasilitas">Fasilitas Umum</label>
                    </div>
                    <div class="form-check mb-0">
                        <input class="form-check-input layer-toggle" type="checkbox" id="toggleLayerUmkm" value="umkm">
                        <label class="form-check-label fw-semibold text-success" for="toggleLayerUmkm">UMKM &amp; Kuliner</label>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 d-flex justify-content-lg-end gap-2">
                <button type="button" id="btnClearFilter" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filter
                </button>
            </div>
        </form>

        <hr class="my-2">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="small fw-semibold text-muted me-1">Filter Kategori:</span>
            @foreach ($kategoris as $kat)
                <label class="btn btn-sm btn-outline-secondary rounded-pill py-1 px-3 d-inline-flex align-items-center gap-1 small category-chip">
                    <input type="checkbox" class="form-check-input me-1 mt-0 category-checkbox" value="{{ $kat->id }}" @checked(in_array($kat->id, $selectedKategoris ?? [], true))>
                    <span class="legend-dot" style="background-color: {{ $kat->warna }}; width: 10px; height: 10px;"></span>
                    <span>{{ $kat->nama_kategori }} ({{ $kat->lokasi_count }})</span>
                </label>
            @endforeach
        </div>
    </div>

    <div class="row g-3">
        {{-- Peta Utama --}}
        <div class="col-lg-8">
            <div class="position-relative">
                <div id="jumiangMap" class="gis-map-wrapper"></div>
                <div id="mapLoading" class="position-absolute top-0 start-50 translate-middle-x mt-3 badge bg-dark bg-opacity-75 px-3 py-2 rounded-pill d-none" style="z-index: 900;">
                    <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                    Memuat data spasial...
                </div>
            </div>
            <div id="mapEmptyState" class="alert alert-info border-0 shadow-sm small mt-2 d-none">
                <i class="bi bi-info-circle me-1"></i> Tidak ada titik lokasi terpublikasi dengan koordinat valid yang sesuai dengan filter Anda.
            </div>
            <div id="geoStatus" class="small text-muted mt-2"></div>
        </div>

        {{-- Panel Informasi Lokasi, Legenda, & Daftar Hasil --}}
        <div class="col-lg-4 d-flex flex-column gap-3">
            <div class="card card-coastal p-3" id="selectedLocationPanel">
                <h6 class="fw-bold mb-2"><i class="bi bi-info-circle-fill text-teal me-2"></i>Panel Informasi Lokasi</h6>
                <div id="selectedLocationBody" class="small text-muted">
                    Klik salah satu marker pada peta untuk melihat detail lengkap lokasi, koordinat, fasilitas, atau UMKM terkait.
                </div>
            </div>

            <div class="card card-coastal p-3">
                <h6 class="fw-bold mb-2"><i class="bi bi-map me-2 text-teal"></i>Legenda Simbol Peta</h6>
                <div class="d-grid gap-2 small">
                    @foreach ($kategoris as $kat)
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="d-flex align-items-center gap-2">
                                <span class="legend-dot" style="background-color: {{ $kat->warna }}"></span>
                                <i class="bi {{ $kat->ikon }} text-muted"></i>
                                <span>{{ $kat->nama_kategori }}</span>
                            </span>
                            <span class="badge bg-light text-dark border">{{ $kat->lokasi_count }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card card-coastal p-3 flex-grow-1">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="fw-bold mb-0"><i class="bi bi-list-ul me-2 text-ocean"></i>Hasil Peta</h6>
                    <span id="markerCount" class="badge bg-teal rounded-pill">0</span>
                </div>
                <div id="mapResultList" class="list-group list-group-flush small" style="max-height: 270px; overflow-y: auto;">
                    <div class="text-muted py-3 text-center">Memuat titik lokasi...</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const defaultCenter = [-7.2297, 113.5384];
    const defaultZoom = 15;
    const focusLokasiId = {{ $fokusLokasiId ?? 0 }};

    const osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    });

    const topoLayer = L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {
        maxZoom: 17,
        attribution: 'Map data: &copy; OpenStreetMap contributors, SRTM | Style: &copy; OpenTopoMap'
    });

    const satelliteLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        maxZoom: 19,
        attribution: 'Tiles &copy; Esri &mdash; &copy; OpenStreetMap contributors'
    });

    const map = L.map('jumiangMap', {
        center: defaultCenter,
        zoom: defaultZoom,
        layers: [osmLayer],
        zoomControl: true
    });

    const lokasiCluster = L.markerClusterGroup({ maxClusterRadius: 42 }).addTo(map);
    const fasilitasCluster = L.markerClusterGroup({ maxClusterRadius: 42 });
    const umkmCluster = L.markerClusterGroup({ maxClusterRadius: 42 });
    let userLocationLayer = null;
    let currentBounds = [];

    L.control.layers(
        {
            'OpenStreetMap': osmLayer,
            'Citra Satelit (Esri)': satelliteLayer,
            'Topografi': topoLayer
        },
        {
            'Lokasi Wisata': lokasiCluster,
            'Fasilitas Umum': fasilitasCluster,
            'UMKM & Kuliner': umkmCluster
        },
        { position: 'topright' }
    ).addTo(map);

    const searchInput = document.getElementById('mapSearch');
    const filterForm = document.getElementById('mapFilterForm');
    const categoryBoxes = document.querySelectorAll('.category-checkbox');
    const toggleLokasi = document.getElementById('toggleLayerLokasi');
    const toggleFasilitas = document.getElementById('toggleLayerFasilitas');
    const toggleUmkm = document.getElementById('toggleLayerUmkm');
    const resultList = document.getElementById('mapResultList');
    const markerCount = document.getElementById('markerCount');
    const mapLoading = document.getElementById('mapLoading');
    const mapEmptyState = document.getElementById('mapEmptyState');
    const selectedBody = document.getElementById('selectedLocationBody');
    const geoStatus = document.getElementById('geoStatus');

    function createCategoryIcon(color, iconClass) {
        return L.divIcon({
            className: 'custom-div-icon',
            html: `<div class="custom-marker-pin" style="background-color: ${color};"><i class="bi ${iconClass}"></i></div>`,
            iconSize: [36, 36],
            iconAnchor: [18, 36],
            popupAnchor: [0, -34]
        });
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    function renderSelectedPanel(props) {
        const fasilitasHtml = (props.fasilitas || []).length
            ? `<div class="mt-2"><div class="fw-semibold text-dark">Fasilitas Terkait:</div><ul class="ps-3 mb-0">${props.fasilitas.map(f => `<li>${escapeHtml(f.nama_fasilitas)} (${escapeHtml(f.kondisi)})</li>`).join('')}</ul></div>`
            : '';

        const umkmHtml = (props.umkm || []).length
            ? `<div class="mt-2"><div class="fw-semibold text-dark">UMKM Terkait:</div><ul class="ps-3 mb-0">${props.umkm.map(u => `<li>${escapeHtml(u.nama_usaha)} (${escapeHtml(u.jenis_usaha)})</li>`).join('')}</ul></div>`
            : '';

        const indukHtml = props.lokasi_induk
            ? `<div class="mb-1"><strong>Lokasi Induk:</strong> ${escapeHtml(props.lokasi_induk)}</div>`
            : '';

        selectedBody.innerHTML = `
            <img src="${escapeHtml(props.foto_url)}" alt="${escapeHtml(props.nama_lokasi)}" class="img-fluid rounded-3 mb-2 w-100" style="height:135px; object-fit:cover;">
            <span class="badge mb-1" style="background-color:${escapeHtml(props.kategori_warna)}">${escapeHtml(props.kategori_nama)}</span>
            <h6 class="fw-bold text-dark mb-1">${escapeHtml(props.nama_lokasi)}</h6>
            <p class="mb-2">${escapeHtml(props.deskripsi)}</p>
            ${indukHtml}
            <div class="mb-1"><i class="bi bi-geo-alt me-1 text-teal"></i>${escapeHtml(props.alamat)}</div>
            <div class="mb-2"><code>${props.latitude}, ${props.longitude}</code></div>
            ${fasilitasHtml}
            ${umkmHtml}
            <div class="d-flex gap-2 mt-3">
                <a href="${escapeHtml(props.detail_url)}" class="btn btn-sm btn-teal flex-grow-1 rounded-pill">Lihat Detail</a>
                <a href="${escapeHtml(props.google_maps_url)}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary rounded-pill">Google Maps</a>
            </div>
        `;
    }

    function buildQueryParams() {
        const params = new URLSearchParams();
        if (searchInput.value.trim()) {
            params.set('q', searchInput.value.trim());
        }
        const checkedCategories = Array.from(categoryBoxes)
            .filter(cb => cb.checked)
            .map(cb => cb.value);
        if (checkedCategories.length > 0) {
            params.set('kategori', checkedCategories.join(','));
        }
        return params.toString();
    }

    function createPopupHtml(props) {
        const indukLine = props.lokasi_induk
            ? `<div class="small text-muted mb-1"><i class="bi bi-link-45deg"></i>Lokasi: ${escapeHtml(props.lokasi_induk)}</div>`
            : '';
        return `
            <div style="min-width: 225px; max-width: 265px;">
                <img src="${escapeHtml(props.foto_url)}" alt="${escapeHtml(props.nama_lokasi)}" class="img-fluid rounded mb-2" style="width:100%; height:110px; object-fit:cover;">
                <span class="badge mb-1" style="background-color:${escapeHtml(props.kategori_warna)}">${escapeHtml(props.kategori_nama)}</span>
                <h6 class="fw-bold mb-1">${escapeHtml(props.nama_lokasi)}</h6>
                ${indukLine}
                <p class="small text-muted mb-1">${escapeHtml(props.deskripsi)}</p>
                <div class="small text-muted mb-2"><i class="bi bi-geo-alt me-1"></i>${escapeHtml(props.alamat)}</div>
                <div class="d-flex gap-1">
                    <a href="${escapeHtml(props.detail_url)}" class="btn btn-sm btn-teal flex-grow-1 text-white">Lihat Detail</a>
                    <a href="${escapeHtml(props.google_maps_url)}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary" title="Google Maps">
                        <i class="bi bi-sign-turn-right"></i>
                    </a>
                </div>
            </div>
        `;
    }

    function syncLayerVisibility() {
        if (toggleLokasi.checked) { map.addLayer(lokasiCluster); } else { map.removeLayer(lokasiCluster); }
        if (toggleFasilitas.checked) { map.addLayer(fasilitasCluster); } else { map.removeLayer(fasilitasCluster); }
        if (toggleUmkm.checked) { map.addLayer(umkmCluster); } else { map.removeLayer(umkmCluster); }
    }

    async function loadMapData() {
        const qs = buildQueryParams();
        mapLoading.classList.remove('d-none');
        mapEmptyState.classList.add('d-none');
        resultList.innerHTML = '<div class="text-muted py-3 text-center">Memuat data peta...</div>';

        try {
            const [lokasiRes, fasilitasRes, umkmRes] = await Promise.all([
                fetch(`{{ route('api.peta.lokasi') }}?${qs}`, { headers: { 'Accept': 'application/json' } }),
                fetch(`{{ route('api.peta.fasilitas') }}?${qs}`, { headers: { 'Accept': 'application/json' } }),
                fetch(`{{ route('api.peta.umkm') }}?${qs}`, { headers: { 'Accept': 'application/json' } })
            ]);

            const [lokasiData, fasilitasData, umkmData] = await Promise.all([
                lokasiRes.json(),
                fasilitasRes.json(),
                umkmRes.json()
            ]);

            lokasiCluster.clearLayers();
            fasilitasCluster.clearLayers();
            umkmCluster.clearLayers();
            resultList.innerHTML = '';
            currentBounds = [];

            let visibleItems = [];

            const populateCluster = (features, cluster, isEnabled) => {
                (features || []).forEach((feature) => {
                    const props = feature.properties;
                    const coords = feature.geometry.coordinates;
                    const latLng = [coords[1], coords[0]];

                    const marker = L.marker(latLng, {
                        icon: createCategoryIcon(props.kategori_warna, props.kategori_ikon)
                    });

                    marker.bindPopup(createPopupHtml(props));
                    marker.on('click', () => renderSelectedPanel(props));
                    cluster.addLayer(marker);

                    if (isEnabled) {
                        currentBounds.push(latLng);
                        visibleItems.push({ props, latLng, marker, cluster });
                    }
                });
            };

            populateCluster(lokasiData.features, lokasiCluster, toggleLokasi.checked);
            populateCluster(fasilitasData.features, fasilitasCluster, toggleFasilitas.checked);
            populateCluster(umkmData.features, umkmCluster, toggleUmkm.checked);

            syncLayerVisibility();

            markerCount.textContent = visibleItems.length;

            if (visibleItems.length === 0) {
                mapEmptyState.classList.remove('d-none');
                resultList.innerHTML = '<div class="text-muted py-3 text-center">Tidak ada data spasial yang cocok.</div>';
            } else {
                visibleItems.forEach(({ props, latLng, marker, cluster }) => {
                    const itemBtn = document.createElement('button');
                    itemBtn.type = 'button';
                    itemBtn.className = 'list-group-item list-group-item-action px-1 py-2';
                    itemBtn.innerHTML = `
                        <div class="fw-semibold text-dark">${escapeHtml(props.nama_lokasi)}</div>
                        <div class="d-flex align-items-center justify-content-between mt-1">
                            <span class="badge rounded-pill" style="background-color:${escapeHtml(props.kategori_warna)}">${escapeHtml(props.kategori_nama)}</span>
                            <span class="text-teal">Fokus <i class="bi bi-chevron-right"></i></span>
                        </div>
                    `;
                    itemBtn.addEventListener('click', () => {
                        cluster.zoomToShowLayer(marker, () => {
                            map.setView(latLng, 17, { animate: true });
                            marker.openPopup();
                            renderSelectedPanel(props);
                        });
                    });
                    resultList.appendChild(itemBtn);
                });

                map.fitBounds(currentBounds, { padding: [45, 45], maxZoom: 17 });

                if (focusLokasiId > 0) {
                    const target = visibleItems.find(item => item.props.feature_type === 'lokasi' && Number(item.props.id) === focusLokasiId);
                    if (target) {
                        target.cluster.zoomToShowLayer(target.marker, () => {
                            map.setView(target.latLng, 17, { animate: true });
                            target.marker.openPopup();
                            renderSelectedPanel(target.props);
                        });
                    }
                }
            }
        } catch (err) {
            resultList.innerHTML = '<div class="text-danger py-3 text-center">Gagal memuat data peta dari server.</div>';
        } finally {
            mapLoading.classList.add('d-none');
        }
    }

    filterForm.addEventListener('submit', function (e) {
        e.preventDefault();
        loadMapData();
    });

    categoryBoxes.forEach(cb => cb.addEventListener('change', loadMapData));
    document.querySelectorAll('.layer-toggle').forEach(el => el.addEventListener('change', loadMapData));

    document.getElementById('btnClearFilter').addEventListener('click', function () {
        searchInput.value = '';
        categoryBoxes.forEach(cb => cb.checked = false);
        toggleLokasi.checked = true;
        toggleFasilitas.checked = false;
        toggleUmkm.checked = false;
        loadMapData();
    });

    document.getElementById('btnFitAll').addEventListener('click', function () {
        if (currentBounds.length > 0) {
            map.fitBounds(currentBounds, { padding: [45, 45], maxZoom: 17 });
        } else {
            map.setView(defaultCenter, defaultZoom, { animate: true });
        }
    });

    document.getElementById('btnGeolocate').addEventListener('click', function () {
        if (!navigator.geolocation) {
            geoStatus.textContent = 'Browser Anda tidak mendukung fitur geolokasi.';
            return;
        }
        geoStatus.textContent = 'Meminta izin lokasi browser...';
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                const lat = pos.coords.latitude;
                const lng = pos.coords.longitude;
                if (userLocationLayer) {
                    map.removeLayer(userLocationLayer);
                }
                userLocationLayer = L.circleMarker([lat, lng], {
                    radius: 9,
                    color: '#ffffff',
                    weight: 3,
                    fillColor: '#2563eb',
                    fillOpacity: 1
                }).bindPopup('<strong>Posisi Anda Saat Ini</strong>').addTo(map);
                map.setView([lat, lng], 15, { animate: true });
                userLocationLayer.openPopup();
                geoStatus.textContent = `Lokasi terdeteksi: ${lat.toFixed(6)}, ${lng.toFixed(6)}`;
            },
            (err) => {
                geoStatus.textContent = 'Izin lokasi ditolak atau posisi tidak dapat dideteksi (' + err.message + ').';
            },
            { enableHighAccuracy: true, timeout: 10000 }
        );
    });

    loadMapData();
});
</script>
@endpush
