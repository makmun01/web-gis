# GIS IMPLEMENTATION — JUMIANG GIS

Dokumen teknis implementasi **WebGIS JUMIANG GIS** menggunakan **Leaflet.js**, **OpenStreetMap**, **GeoJSON**, **Laravel 12**, dan **PostgreSQL + PostGIS (SRID 4326)**.

---

## 1. Arsitektur Integrasi Spasial

1. **Penyimpanan Spasial (PostgreSQL + PostGIS)**
   - Tabel `lokasi` memiliki kolom numerik `latitude` (`decimal(10,7)`), `longitude` (`decimal(10,7)`), dan kolom geometri `koordinat` bertipe `geometry(Point, 4326)` dengan indeks spasial `GIST` (`lokasi_koordinat_gist_idx`).
   - Setiap operasi `create` atau `update` pada model `App\Models\Lokasi` menyinkronkan kolom `koordinat` secara otomatis:
     ```sql
     UPDATE lokasi
     SET koordinat = ST_SetSRID(ST_MakePoint(longitude, latitude), 4326)
     WHERE id = ?;
     ```
   - Validasi koordinat diterapkan melalui `Lokasi::scopeHasValidCoordinates()` sehingga titik tanpa koordinat valid (atau berstatus `draft`) tidak dikirim sebagai marker publik dan tidak dibuatkan koordinat palsu.

2. **Backend GeoJSON (Laravel `PetaController`)**
   - Mengambil data langsung dari PostgreSQL menggunakan `ST_AsGeoJSON(koordinat)` sehingga struktur geometri mengikuti standar RFC 7946 GeoJSON dengan urutan koordinat **`[longitude, latitude]`**.
   - Fasilitas dan UMKM mengambil koordinat titik langsung dari relasi `lokasi` induknya (`BelongsTo Lokasi`).

3. **Frontend Peta Interaktif (`/peta`)**
   - Menggunakan **Leaflet.js 1.9.4** dan **Leaflet.markercluster 1.5.3**.
   - Layer dasar: **OpenStreetMap** (`https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png` dengan atribusi resmi), **Citra Satelit (Esri)**, dan **Topografi (OpenTopoMap)**.
   - Marker dikelompokkan berdasarkan kategori dengan warna & ikon kustom (`L.divIcon`), mendukung clustering, pencarian real-time, kombinasi multi-filter kategori, kontrol tampil/sembunyikan layer (`Lokasi Wisata`, `Fasilitas Umum`, `UMKM & Kuliner`), panel informasi lokasi saat marker diklik, geolocation browser, dan tombol kembali ke seluruh data (`fitBounds`).

---

## 2. Dokumentasi Endpoint API Spasial

| Endpoint | Method | Parameter Query | Deskripsi |
| :--- | :--- | :--- | :--- |
| `/api/peta/lokasi` | `GET` | `q`, `kategori` (id tunggal atau dipisah koma `1,2`) | Mengembalikan GeoJSON `FeatureCollection` lokasi wisata yang `published` dan memiliki koordinat valid |
| `/api/peta/fasilitas` | `GET` | `q`, `kategori` | Mengembalikan GeoJSON `FeatureCollection` fasilitas umum yang `published` beserta koordinat lokasi induknya |
| `/api/peta/umkm` | `GET` | `q`, `kategori` | Mengembalikan GeoJSON `FeatureCollection` UMKM & kuliner yang `published` beserta koordinat lokasi induknya |
| `/api/peta/geojson` | `GET` | `q`, `kategori`, `layers` (`lokasi,fasilitas,umkm`) | Mengembalikan gabungan GeoJSON seluruh layer terpilih dengan metadata `srid: 4326` |
| `/api/lokasi/geojson` | `GET` | `q`, `kategori` | Alias kompatibel untuk daftar lokasi beserta daftar fasilitas & UMKM terkait di tiap properti fitur |

### Contoh Struktur Respons GeoJSON
```json
{
  "type": "FeatureCollection",
  "features": [
    {
      "type": "Feature",
      "geometry": {
        "type": "Point",
        "coordinates": [113.53875, -7.23015]
      },
      "properties": {
        "feature_type": "lokasi",
        "id": 1,
        "nama_lokasi": "[DEMO] Pantai Utama & Tebing Karang Jumiang",
        "kategori_id": 1,
        "kategori_nama": "Wisata",
        "kategori_ikon": "bi-water",
        "kategori_warna": "#0f766e",
        "alamat": "Dusun Jumiang, Desa Tanjung, Kec. Pademawu, Kab. Pamekasan, Jawa Timur",
        "latitude": -7.23015,
        "longitude": 113.53875,
        "detail_url": "http://127.0.0.1:8000/lokasi/1",
        "google_maps_url": "https://www.google.com/maps/dir/?api=1&destination=-7.23015,113.53875"
      }
    }
  ]
}
```

---

## 3. Cara Menambahkan Titik Koordinat Lokasi

1. Login ke panel admin (`/admin/login`) sebagai **Admin** atau **Pengelola Wisata**.
2. Buka menu **Data Lokasi** $\rightarrow$ **Tambah Lokasi** (`/admin/lokasi/create`).
3. Isi **Nama Lokasi**, **Kategori**, **Alamat**, **Deskripsi**, **Foto**, dan **Status Publikasi**.
4. Tentukan titik koordinat melalui salah satu dari 3 cara berikut:
   - **Klik langsung pada peta** OpenStreetMap di sisi kanan form (atau seret marker untuk penyesuaian presisi).
   - Klik tombol **Gunakan Lokasi Saat Ini** untuk mengambil koordinat GPS/browser perangkat.
   - Ketik nilai **Latitude** (`-90` s.d. `90`) dan **Longitude** (`-180` s.d. `180`) secara manual.
5. Klik **Simpan Lokasi**. Laravel memvalidasi input dan menyimpan baris ke PostgreSQL beserta kolom geometri `POINT SRID 4326`.

---

## 4. Ringkasan Hasil Pengujian GIS

Seluruh pengujian otomatis pada `tests/Feature/GisIntegrationTest.php` memverifikasi:
1. Halaman `/peta` terrender dengan Leaflet, MarkerCluster, kontrol layer, filter kategori, pencarian, dan panel informasi.
2. Endpoint `/api/peta/lokasi`, `/api/peta/fasilitas`, `/api/peta/umkm`, `/api/peta/geojson`, dan `/api/lokasi/geojson` menghasilkan GeoJSON `Point` dengan urutan `[longitude, latitude]` yang persis cocok dengan database.
3. Kombinasi filter multi-kategori (`?kategori=id1,id2`) dan pencarian (`?q=...`) bekerja akurat.
4. Lokasi tanpa koordinat valid (`koordinat IS NULL` atau koordinat `0,0`) otomatis dikecualikan dari marker publik dan muncul pada pemantauan koordinat di Dashboard Admin/Pengelola.
5. Data berstatus `draft` tidak muncul di seluruh endpoint GeoJSON publik maupun halaman publik.
