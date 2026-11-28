# QA REPORT — JUMIANG GIS

Laporan hasil pengujian menyeluruh (*System Testing & Quality Assurance*) aplikasi **JUMIANG GIS (Jumiang Geographic Information System)**.

---

## 1. Ringkasan Eksekusi Pengujian Otomatis

Seluruh test suite Laravel (`php artisan test`) dijalankan langsung terhadap database **PostgreSQL 16.6 + PostGIS 3.7** (`jumiang_gis`):

- **Total Test Suite:** `9` file test (`Unit` & `Feature`)
- **Total Kasus Uji:** **43 passed (620 assertions)** — `0 failed` (`Duration: 8.80s`)
- **Cakupan Test Suite:**
  1. `DatabaseFoundationTest` — Koneksi PostgreSQL, ekstensi PostGIS 3.7, kolom `geometry(Point, 4326)`, indeks spasial `GIST`, seeder, dan relasi Eloquent.
  2. `AuthAndRoleTest` — Login `username`/`email`, rate limiting (5 percobaan/menit), logout, pembatasan role `Admin`, `Pengelola`, `Wisatawan`, redirect login guest, dan pencegahan eskalasi role.
  3. `DashboardAndLokasiTest` — Statistik database real-time pada dashboard Admin & Pengelola, Chart.js datasets, mini map, halaman detail `/admin/lokasi/{id}`, validasi koordinat & foto, isolasi `draft`.
  4. `Tahap5ModulesTest` — CRUD Fasilitas, UMKM, Berita, upload file ke `storage/app/public`, filter/pencarian, relasi lokasi, dan hak akses backend.
  5. `GisIntegrationTest` — Halaman `/peta`, MarkerCluster, endpoint `/api/peta/lokasi`, `/api/peta/fasilitas`, `/api/peta/umkm`, `/api/peta/geojson`, urutan koordinat `[longitude, latitude]`, kombinasi multi-filter, serta eksklusi koordinat tidak valid dan data `draft`.
  6. `PublicWebsiteTest` — Seluruh halaman publik (`/`, `/profil`, `/peta`, `/destinasi`, `/destinasi/{id}`, `/lokasi`, `/fasilitas`, `/umkm`, `/berita`, `/berita/{id}`, `/tentang`), filter publik, serta manajemen `/admin/profil-wisata`.
  7. `SecurityAndQaTest` — Proteksi SQL Injection, XSS escaping, validasi upload file berbahaya/oversize, hashing & penyembunyian password, serta konsistensi PostGIS (`ST_X`, `ST_Y`, `ST_SRID = 4326`) dengan GeoJSON.
  8. `JumiangGisTest` — End-to-end CRUD seluruh modul utama.

---

## 2. Pemeriksaan Keamanan & Kualitas Kode

- **CSRF Protection:** Seluruh form `POST`, `PUT`, dan `DELETE` dilindungi token `@csrf` dan middleware `web` Laravel; pengujian langsung dengan `curl`/HTTP probe tanpa token ditolak dengan status `419 Page Expired`.
- **SQL Injection Prevention:** Audit seluruh direktori `app/` memastikan seluruh query `whereRaw`, `DB::selectOne`, dan `DB::statement` menggunakan parameterized bindings (`?` / array binding). Payload SQLi pada login, pencarian publik, dan API GeoJSON ditangani aman sebagai string literal.
- **XSS Prevention:** Audit `resources/views/` memastikan tidak ada directive `{!! ... !!}` yang tidak ter-escape. Seluruh popup dinamis Leaflet.js pada `/peta`, `/profil`, dan dashboard Admin/Pengelola menggunakan fungsi `escapeHtml()` / `esc()` DOM text-node escaping.
- **File Upload Security:** Validasi backend membatasi unggahan hanya untuk tipe gambar `jpg, jpeg, png, webp` dengan ukuran maksimal `2 MB` dan disimpan dengan nama hash acak di disk `public`.
- **Password & Data Sensitif:** Seluruh password di-hash dengan `bcrypt` (`BCRYPT_ROUNDS=12`), atribut `password` & `remember_token` disembunyikan pada `User::$hidden`, tidak ada password plaintext pada antarmuka login, dan `.env` tercatat di `.gitignore`.

---

## 3. Verifikasi Endpoint HTTP Langsung

Pengujian HTTP langsung pada `http://127.0.0.1:8000` (termasuk uji CSRF `419`, seluruh halaman publik, endpoint API GeoJSON, dan login session Admin) seluruhnya lulus tanpa error pada `storage/logs/laravel.log`.

> **Catatan Menjelang Deployment Produksi:** Pastikan pada server produksi nilai `.env` diatur ke `APP_ENV=production` dan `APP_DEBUG=false`, serta jalankan `php artisan config:cache`, `php artisan route:cache`, dan `php artisan view:cache`.
