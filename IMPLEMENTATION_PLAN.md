# IMPLEMENTATION PLAN — JUMIANG GIS

**Judul Proyek:**
Perancangan dan Pengembangan Sistem Informasi Geografis Berbasis Web untuk Pemetaan Potensi Wisata Bahari Pantai Jumiang Kabupaten Pamekasan (**JUMIANG GIS**).

---

## 1. Hasil Pemeriksaan Lingkungan Pengembangan

Pemeriksaan awal pada `c:\Users\core\Documents\APK GIS` dan sistem Windows menunjukkan kondisi berikut:

| Komponen | Kebutuhan Master Prompt | Status Saat Ini | Tindak Lanjut |
| :--- | :--- | :--- | :--- |
| Direktori Proyek | Berisi proyek Laravel 12 | Kosong (`APK GIS`) | Inisialisasi proyek Laravel 12 baru |
| PHP | PHP 8.3+ (dengan `pdo_pgsql`, `pgsql`, `gd`, `mbstring`, `openssl`, `fileinfo`) | Hanya tersedia XAMPP PHP 8.0.30 (`C:\xampp\php\php.exe`) | Instal PHP 8.3+ (CLI & ekstensi PostgreSQL) |
| Composer | Versi terbaru | Tidak ditemukan di PATH | Instal Composer |
| Database | PostgreSQL + ekstensi PostGIS | Tidak terinstal (hanya terdapat DBeaver & QGIS 4.0.1) | Instal PostgreSQL (16/17) + PostGIS |
| Node.js & NPM | Opsional untuk Vite / aset frontend | Tidak ditemukan di PATH | Instal Node.js LTS (atau kelola Bootstrap/Leaflet/Chart.js lokal + Vite) |

> **Catatan:** Karena PHP 8.3+, Composer, dan PostgreSQL+PostGIS belum terinstal dan sandbox tidak memiliki akses jaringan, instalasi prasyarat dan `composer create-project` memerlukan persetujuan eksekusi di luar sandbox (atau instalasi manual oleh pengguna terlebih dahulu).

---

## 2. Tahap 1 — Persiapan Lingkungan & Inisialisasi Proyek

1. Instal **PHP 8.3+** (aktifkan ekstensi `pdo_pgsql`, `pgsql`, `mbstring`, `openssl`, `gd`, `fileinfo`, `curl`, `zip`).
2. Instal **Composer**.
3. Instal **PostgreSQL** dan ekstensi **PostGIS** (melalui EDB PostgreSQL + Stack Builder / paket resmi).
4. Instal **Node.js LTS** (untuk asset bundling Laravel Vite jika diperlukan).
5. Buat proyek Laravel 12 di `c:\Users\core\Documents\APK GIS`.
6. Buat database PostgreSQL bernama `jumiang_gis` dan aktifkan ekstensi `CREATE EXTENSION IF NOT EXISTS postgis;`.
7. Konfigurasikan `.env` untuk koneksi `pgsql` (`DB_CONNECTION=pgsql`, `DB_HOST=127.0.0.1`, `DB_PORT=5432`, `DB_DATABASE=jumiang_gis`, dll.) dan pastikan `.env` tidak diunggah ke repository (`.gitignore`).

---

## 3. Tahap 2 — Perancangan & Migrasi Database (PostgreSQL + PostGIS)

Urutan migrasi disusun agar seluruh relasi foreign key valid:

1. **`users`** (bawaan + penyesuaian)
   - `id` (PK), `name`, `email` (unique), `password` (hashed), `role` (`admin` | `pengelola`), `is_active` (boolean), `remember_token`, `timestamps`.
   - Index pada `role`, `name`.
2. **`kategori`**
   - `id` (PK), `nama_kategori`, `slug` (unique), `ikon` (kelas Bootstrap Icons / penanda marker), `warna` (kode hex untuk marker & badge), `deskripsi`, `timestamps`.
   - Index pada `nama_kategori`.
   - Kategori awal: Wisata, Fasilitas umum, Parkir, Kuliner, UMKM, Akses jalan.
3. **`lokasi`**
   - `id` (PK), `kategori_id` (FK -> `kategori.id`, `onDelete('restrict')`), `user_id` (FK -> `users.id` nullable, `onDelete('set null')`), `nama_lokasi`, `slug` (unique), `deskripsi`, `alamat`, `latitude` (decimal 10,7), `longitude` (decimal 10,7), `koordinat` (`geometry(Point, 4326)` via PostGIS), `foto`, `status_publikasi` (`published` | `draft`), `is_unggulan` (boolean), `timestamps`.
   - Index: index biasa pada `nama_lokasi`, `status_publikasi`, `kategori_id`, serta `GIST` spatial index pada kolom `koordinat`.
   - Sinkronisasi otomatis: setiap insert/update `latitude` & `longitude` mengisi kolom `koordinat` menggunakan `ST_SetSRID(ST_MakePoint(longitude, latitude), 4326)`.
4. **`fasilitas`**
   - `id` (PK), `lokasi_id` (FK -> `lokasi.id`, `onDelete('cascade')`), `nama_fasilitas`, `kondisi` (`baik` | `cukup` | `rusak_ringan` | `perbaikan`), `deskripsi`, `foto`, `timestamps`.
   - Index pada `nama_fasilitas`, `kondisi`, `lokasi_id`.
5. **`umkm`**
   - `id` (PK), `lokasi_id` (FK -> `lokasi.id`, `onDelete('cascade')`), `nama_usaha`, `jenis_usaha`, `nama_pemilik`, `deskripsi`, `nomor_telepon`, `foto_produk`, `is_rekomendasi` (boolean), `timestamps`.
   - Index pada `nama_usaha`, `jenis_usaha`, `lokasi_id`.
6. **`berita`**
   - `id` (PK), `user_id` (FK -> `users.id`, `onDelete('set null')`), `judul`, `slug` (unique), `isi`, `gambar`, `tanggal_publikasi` (date/datetime), `status_publikasi` (`published` | `draft`), `timestamps`.
   - Index pada `judul`, `status_publikasi`, `tanggal_publikasi`.

---

## 4. Tahap 3 — Model, Seeder & Data Demo

1. Buat Eloquent Model (`User`, `Kategori`, `Lokasi`, `Fasilitas`, `Umkm`, `Berita`) lengkap dengan relasi (`hasMany`, `belongsTo`), scope (`published`), dan helper PostGIS (mis. mutator/observer atau query `ST_AsGeoJSON(koordinat)` / `ST_DistanceSphere`).
2. Buat `DatabaseSeeder` dengan akun demo dan data awal berlabel `[DEMO]`:
   - **Akun Demo:**
     - Admin: `admin@jumianggis.demo` (password terenkripsi, didokumentasikan di README)
     - Pengelola Wisata: `pengelola@jumianggis.demo` (password terenkripsi, didokumentasikan di README)
   - **Kategori:** 6 kategori wajib (Wisata, Fasilitas umum, Parkir, Kuliner, UMKM, Akses jalan).
   - **Lokasi, Fasilitas, UMKM, Berita `[DEMO]`:** Menggunakan titik referensi estimasi kawasan Pantai Jumiang, Kecamatan Pademawu, Kabupaten Pamekasan yang diberi label eksplisit `[DEMO]` sebagai data uji coba sistem (bukan hasil survei lapangan resmi).

---

## 5. Tahap 4 — Autentikasi, Middleware & Keamanan

1. Implementasi login/logout khusus panel admin di `/admin/login` dan `/admin/logout` menggunakan Laravel Auth (session-based, password hash `bcrypt`, CSRF token).
2. Middleware `RoleMiddleware`:
   - `admin`: akses penuh seluruh modul termasuk manajemen `users`, `kategori`, `lokasi`, `fasilitas`, `umkm`, `berita`.
   - `pengelola`: akses `/admin/dashboard`, serta pengelolaan `lokasi` (dan pembaruan informasi wisata), `fasilitas`, `umkm`, dan `berita` sesuai hak akses, namun dibatasi dari manajemen `users` dan penghapusan/pengubahan `kategori` master.
3. Form Request Validation untuk setiap input teks, angka koordinat (`latitude` -90..90, `longitude` -180..180), relasi `exists`, serta validasi upload gambar (`image`, `mimes:jpg,jpeg,png,webp`, `max:2048`) disimpan di `storage/app/public/...`.
4. Pencegahan SQL Injection via Eloquent ORM & parameterized query pada ekspresi PostGIS.

---

## 6. Tahap 5 — Backend Controller & API Spasial (GeoJSON)

1. **Public Controllers:**
   - `HomeController` (`/`, `/tentang`): statistik real-time, destinasi unggulan, rekomendasi UMKM, berita terbaru.
   - `PetaController` (`/peta`, `/api/lokasi/geojson`): endpoint GeoJSON dinamis dari PostgreSQL/PostGIS (`ST_AsGeoJSON(koordinat)`), mendukung filter `kategori_id` dan pencarian `q`.
   - `LokasiPublikController` (`/lokasi`, `/lokasi/{id}`): daftar & detail lokasi wisata lengkap dengan fasilitas terkait, UMKM terkait, peta mini, dan tombol rute Google Maps.
   - `FasilitasPublikController` (`/fasilitas`), `UmkmPublikController` (`/umkm`), `BeritaPublikController` (`/berita`, `/berita/{id}`).
2. **Admin Controllers:**
   - `AuthController` (`/admin/login`, `/admin/logout`).
   - `DashboardController` (`/admin/dashboard`): ringkasan total lokasi, kategori, fasilitas, UMKM, berita, data grafik Chart.js (distribusi lokasi per kategori, kondisi fasilitas, tren publikasi), dan aktivitas data terbaru.
   - Resource Controllers dengan pagination & flash notification: `LokasiController`, `KategoriController`, `FasilitasController`, `UmkmController`, `BeritaController`, `UserController`.

---

## 7. Tahap 6 — Antarmuka Pengguna (UI/UX) & Modul Peta GIS

1. **Tema & Desain:**
   - Palet warna pesisir modern: Hijau laut (`#0f766e`), Biru laut (`#0369a1`), Putih (`#ffffff`), Krem pasir (`#f8f4ec`).
   - Layout publik: Navbar responsif, Hero section Pantai Jumiang, card informasi bersih, footer informatif.
   - Layout admin: Sidebar responsif + topbar user & logout, alert sukses/gagal, tabel ber-pagination, konfirmasi hapus.
2. **Peta GIS Interaktif (`/peta`) dengan Leaflet.js & OpenStreetMap:**
   - Memuat data dinamis dari `/api/lokasi/geojson`.
   - Custom icon marker per kategori (berdasarkan warna & ikon kategori).
   - Popup detail ringkas + tautan ke `/lokasi/{id}` dan tombol arahkan ke Google Maps (`https://www.google.com/maps/dir/?api=1&destination=lat,lng`).
   - Pencarian lokasi, filter kategori (checkbox/dropdown), layer control (OSM Standard, Satellite/Topografi), zoom control, geolocation pengguna (izin browser + penanda posisi), dan legenda kategori.
3. **Pemilih Koordinat di Form Admin Lokasi:**
   - Input manual `latitude` dan `longitude` yang tersinkron dua arah dengan klik/drag marker di peta Leaflet mini.

---

## 8. Tahap 7 — Pengujian & Dokumentasi

1. **Automated Testing (PHPUnit / Laravel Feature Tests):**
   - Uji autentikasi login/logout dan proteksi middleware role (`admin` vs `pengelola` vs guest).
   - Uji CRUD lengkap (Create, Read, Update, Delete) untuk Kategori, Lokasi (beserta verifikasi geometri PostGIS POINT SRID 4326), Fasilitas, UMKM, Berita, dan Users.
   - Uji validasi form & upload foto.
   - Uji endpoint publik (`/`, `/peta`, `/api/lokasi/geojson`, `/lokasi`, `/lokasi/{id}`, `/fasilitas`, `/umkm`, `/berita`, `/berita/{id}`, `/tentang`).
2. **Verifikasi Browser / Fungsional:**
   - Menjalankan server lokal, memeriksa render peta Leaflet, marker dinamis, filter kategori, pencarian lokasi, dan responsivitas layout.
3. **Dokumentasi (`README.md`):**
   - Persyaratan sistem, langkah instalasi PostgreSQL + PostGIS, migrasi & seeder, cara menjalankan server, dan kredensial akun demo.
