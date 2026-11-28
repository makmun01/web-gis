@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
@endpush

<div class="row g-4">
    <div class="col-lg-6">
        <div class="mb-3">
            <label for="nama_lokasi" class="form-label fw-semibold small">Nama Lokasi <span class="text-danger">*</span></label>
            <input type="text" id="nama_lokasi" name="nama_lokasi" value="{{ old('nama_lokasi', $lokasi->nama_lokasi ?? '') }}" class="form-control" required>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="kategori_id" class="form-label fw-semibold small">Kategori Lokasi <span class="text-danger">*</span></label>
                <select id="kategori_id" name="kategori_id" class="form-select" required>
                    <option value="">Pilih Kategori</option>
                    @foreach ($kategoris as $kat)
                        <option value="{{ $kat->id }}" @selected(old('kategori_id', $lokasi->kategori_id ?? '') == $kat->id)>{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label for="status_publikasi" class="form-label fw-semibold small">Status Publikasi <span class="text-danger">*</span></label>
                <select id="status_publikasi" name="status_publikasi" class="form-select" required>
                    <option value="published" @selected(old('status_publikasi', $lokasi->status_publikasi ?? 'published') === 'published')>Published</option>
                    <option value="draft" @selected(old('status_publikasi', $lokasi->status_publikasi ?? '') === 'draft')>Draft</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label for="alamat" class="form-label fw-semibold small">Alamat Lengkap <span class="text-danger">*</span></label>
            <input type="text" id="alamat" name="alamat" value="{{ old('alamat', $lokasi->alamat ?? '') }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="deskripsi" class="form-label fw-semibold small">Deskripsi <span class="text-danger">*</span></label>
            <textarea id="deskripsi" name="deskripsi" rows="4" class="form-control" required>{{ old('deskripsi', $lokasi->deskripsi ?? '') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="foto" class="form-label fw-semibold small">Foto Lokasi (JPG, JPEG, PNG, WEBP maks. 2 MB)</label>
            <input type="file" id="foto" name="foto" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
            @isset($lokasi)
                @if ($lokasi->foto)
                    <div class="mt-2">
                        <img src="{{ $lokasi->fotoUrl() }}" alt="Preview" class="rounded border" style="height: 80px; object-fit: cover;">
                    </div>
                @endif
            @endisset
        </div>

        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="is_unggulan" name="is_unggulan" value="1" @checked(old('is_unggulan', $lokasi->is_unggulan ?? false))>
            <label class="form-check-label small fw-semibold" for="is_unggulan">Tampilkan sebagai Destinasi Unggulan di Beranda</label>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="row g-3 mb-2">
            <div class="col-sm-6">
                <label for="latitude" class="form-label fw-semibold small">Latitude (-90 s.d. 90) <span class="text-danger">*</span></label>
                <input type="number" step="0.0000001" min="-90" max="90" id="latitude" name="latitude" value="{{ old('latitude', $lokasi->latitude ?? '') }}" class="form-control" required placeholder="Contoh: -7.2301500">
            </div>
            <div class="col-sm-6">
                <label for="longitude" class="form-label fw-semibold small">Longitude (-180 s.d. 180) <span class="text-danger">*</span></label>
                <input type="number" step="0.0000001" min="-180" max="180" id="longitude" name="longitude" value="{{ old('longitude', $lokasi->longitude ?? '') }}" class="form-control" required placeholder="Contoh: 113.5387500">
            </div>
        </div>

        <div class="mb-2">
            <label for="koordinat_geografis" class="form-label fw-semibold small">Koordinat Geografis (PostGIS Point SRID 4326)</label>
            <input type="text" id="koordinat_geografis" class="form-control form-control-sm bg-light font-monospace" readonly value="{{ isset($lokasi) ? "POINT({$lokasi->longitude} {$lokasi->latitude}) | SRID:4326" : 'Belum dipilih — klik peta atau isi koordinat' }}">
        </div>

        <div class="d-flex flex-wrap gap-2 mb-2">
            <button type="button" id="btnCurrentLocation" class="btn btn-sm btn-outline-teal rounded-pill">
                <i class="bi bi-crosshair me-1"></i> Gunakan Lokasi Saat Ini
            </button>
            <button type="button" id="btnResetMarker" class="btn btn-sm btn-outline-secondary rounded-pill">
                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Marker
            </button>
        </div>

        <div id="pickerGeoStatus" class="small text-muted mb-2">
            <i class="bi bi-cursor me-1 text-teal"></i>Klik pada peta atau seret marker untuk menentukan titik koordinat.
        </div>

        <div id="pickerMap" class="mini-map-wrapper" style="height: 330px;"></div>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    const geomPreview = document.getElementById('koordinat_geografis');
    const geoStatus = document.getElementById('pickerGeoStatus');

    const initialLat = @json(old('latitude', $lokasi->latitude ?? null));
    const initialLng = @json(old('longitude', $lokasi->longitude ?? null));
    const areaCenter = [-7.2297, 113.5384];

    const hasInitial = initialLat !== null && initialLat !== '' && initialLng !== null && initialLng !== '';
    const startCenter = hasInitial ? [parseFloat(initialLat), parseFloat(initialLng)] : areaCenter;

    const map = L.map('pickerMap').setView(startCenter, hasInitial ? 16 : 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let marker = null;

    function updateGeomDisplay(lat, lng) {
        if (lat !== '' && lng !== '' && !isNaN(lat) && !isNaN(lng)) {
            geomPreview.value = `POINT(${Number(lng).toFixed(7)} ${Number(lat).toFixed(7)}) | SRID:4326`;
        } else {
            geomPreview.value = 'Belum dipilih — klik peta atau isi koordinat';
        }
    }

    function setMarkerAt(lat, lng, pan = false) {
        const fixedLat = Number(lat).toFixed(7);
        const fixedLng = Number(lng).toFixed(7);
        latInput.value = fixedLat;
        lngInput.value = fixedLng;
        updateGeomDisplay(fixedLat, fixedLng);

        if (!marker) {
            marker = L.marker([lat, lng], { draggable: true }).addTo(map);
            marker.on('dragend', function (e) {
                const pos = e.target.getLatLng();
                setMarkerAt(pos.lat, pos.lng, false);
            });
        } else {
            marker.setLatLng([lat, lng]);
        }

        if (pan) {
            map.setView([lat, lng], 16, { animate: true });
        }
    }

    if (hasInitial) {
        setMarkerAt(parseFloat(initialLat), parseFloat(initialLng), false);
    }

    map.on('click', function (e) {
        setMarkerAt(e.latlng.lat, e.latlng.lng, false);
    });

    function syncFromInputs() {
        const lat = parseFloat(latInput.value);
        const lng = parseFloat(lngInput.value);
        if (!isNaN(lat) && !isNaN(lng) && lat >= -90 && lat <= 90 && lng >= -180 && lng <= 180) {
            setMarkerAt(lat, lng, true);
        }
    }

    latInput.addEventListener('change', syncFromInputs);
    lngInput.addEventListener('change', syncFromInputs);

    document.getElementById('btnResetMarker').addEventListener('click', function () {
        if (hasInitial) {
            setMarkerAt(parseFloat(initialLat), parseFloat(initialLng), true);
            geoStatus.textContent = 'Marker dikembalikan ke koordinat awal.';
        } else {
            if (marker) {
                map.removeLayer(marker);
                marker = null;
            }
            latInput.value = '';
            lngInput.value = '';
            updateGeomDisplay('', '');
            map.setView(areaCenter, 15, { animate: true });
            geoStatus.textContent = 'Marker direset. Klik peta untuk menentukan titik baru.';
        }
    });

    document.getElementById('btnCurrentLocation').addEventListener('click', function () {
        if (!navigator.geolocation) {
            geoStatus.textContent = 'Browser tidak mendukung geolokasi.';
            return;
        }
        geoStatus.textContent = 'Mengambil lokasi saat ini...';
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                setMarkerAt(pos.coords.latitude, pos.coords.longitude, true);
                geoStatus.textContent = 'Koordinat berhasil diambil dari lokasi browser saat ini.';
            },
            (err) => {
                geoStatus.textContent = 'Gagal mengambil lokasi: ' + err.message;
            },
            { enableHighAccuracy: true, timeout: 10000 }
        );
    });
});
</script>
@endpush
