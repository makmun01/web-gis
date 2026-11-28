# JUMIANG GIS (Jumiang Geographic Information System)

**Judul Proyek:**
Perancangan dan Pengembangan Sistem Informasi Geografis Berbasis Web untuk Pemetaan Potensi Wisata Bahari Pantai Jumiang Kabupaten Pamekasan.

Aplikasi Full Stack WebGIS berbasis **Laravel 12**, **PHP 8.3+**, **PostgreSQL**, dan **PostGIS** untuk memetakan dan mengelola potensi wisata bahari Pantai Jumiang, Desa Tanjung, Kecamatan Pademawu, Kabupaten Pamekasan, Jawa Timur.

---

## Teknologi Utama

- **Backend:** Laravel 12 (PHP 8.3+)
- **Database Spasial:** PostgreSQL 16 + PostGIS 3.7 (`geometry(Point, 4326)` + indeks spasial `GIST`)
- **Frontend:** Blade Template, Bootstrap 5, Bootstrap Icons, JavaScript
- **Peta Interaktif:** Leaflet.js + OpenStreetMap (dengan pilihan layer Satelit & Topografi)
- **Visualisasi Statistik:** Chart.js

---

## Fitur Utama

### Halaman Publik (Wisatawan — Tanpa Login)
- `/` — Beranda: Hero Pantai Jumiang, deskripsi wisata, statistik jumlah lokasi/fasilitas/UMKM, destinasi unggulan, rekomendasi UMKM, dan berita terbaru.
- `/peta` — Peta GIS Interaktif: Marker dinamis dari PostgreSQL/PostGIS (`/api/lokasi/geojson`), ikon kustom per kategori, pencarian lokasi, filter kategori, layer control, zoom control, geolokasi browser, legenda kategori, popup detail, dan tombol rute Google Maps.
- `/lokasi` & `/lokasi/{id}` — Daftar & detail lokasi lengkap dengan peta mini, koordinat WGS 84 (SRID 4326), daftar fasilitas terkait, UMKM terkait, serta tombol navigasi Google Maps.
- `/fasilitas` — Daftar fasilitas umum kawasan wisata beserta status kondisi.
- `/umkm` — Direktori UMKM dan kuliner pesisir sekitar Pantai Jumiang.
- `/berita` & `/berita/{id}` — Berita dan informasi wisata terbaru.
- `/tentang` — Informasi sistem, tujuan pengembangan, dan keterangan data demo.

### Panel Admin & Pengelola (`/admin/...`)
- `/admin/login` — Autentikasi berbasis session & hash bcrypt.
- `/admin/dashboard` — Ringkasan statistik total data, grafik Chart.js (distribusi kategori & kondisi fasilitas), dan aktivitas data terbaru.
- `/admin/lokasi` — CRUD Lokasi dengan upload foto, input koordinat manual, dan **pemilih titik peta interaktif Leaflet** yang tersimpan sebagai `geometry(Point, 4326)` di PostGIS.
- `/admin/kategori` *(khusus Admin)* — CRUD Kategori spasial.
- `/admin/fasilitas` — CRUD Fasilitas umum wisata.
- `/admin/umkm` — CRUD UMKM dan produk kuliner.
- `/admin/berita` — CRUD Berita wisata.
- `/admin/users` *(khusus Admin)* — CRUD Pengguna (Admin & Pengelola Wisata).

---

## Akun Demo untuk Pengujian

| Role | Username | Email | Password | Hak Akses |
| :--- | :--- | :--- | :--- | :--- |
| **Admin** | `admin` | `admin@jumianggis.demo` | `AdminJumiang123!` | Akses penuh seluruh modul termasuk Kategori, Berita, UMKM CRUD, & Manajemen Pengguna |
| **Pengelola Wisata** | `pengelola` | `pengelola@jumianggis.demo` | `PengelolaJumiang123!` | Dashboard, Lokasi (lihat/tambah/edit), Fasilitas (CRUD), dan Informasi UMKM (lihat) |
| **Wisatawan** | `wisatawan` | `wisatawan@jumianggis.demo` | `WisatawanJumiang123!` | Akses seluruh halaman publik tanpa akses panel admin |

> **Catatan Data Spasial:** Seluruh data awal bertanda `[DEMO]` adalah data simulasi pengujian aplikasi. Titik koordinat awal merupakan referensi area Pantai Jumiang untuk demonstrasi dan bukan hasil pengukuran survei lapangan resmi.

---

## Panduan Instalasi & Menjalankan Secara Lokal

### 1. Prasyarat
- PHP **8.3+** dengan ekstensi `pdo_pgsql`, `pgsql`, `gd`, `fileinfo`, `mbstring`, `openssl`, `curl`, `zip`.
- Composer
- PostgreSQL **14/16+** dengan ekstensi **PostGIS**.

### 2. Konfigurasi Lingkungan
Salin `.env.example` menjadi `.env` (jangan mengunggah file `.env` ke repository):
```bash
cp .env.example .env
php artisan key:generate
```

Sesuaikan koneksi database PostgreSQL pada `.env`:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=jumiang_gis
DB_USERNAME=postgres
DB_PASSWORD=postgres
```

### 3. Persiapan Database PostgreSQL + PostGIS
Jika menggunakan PostgreSQL portabel yang terpasang di `C:\Users\core\pgsql16`, jalankan:
```bat
scripts\start-postgres.bat
```
Pastikan database `jumiang_gis` sudah dibuat dan ekstensi PostGIS aktif (`CREATE EXTENSION IF NOT EXISTS postgis;`).

### 4. Migrasi, Seeder, & Storage Link
```bash
composer install
php artisan migrate --seed
php artisan storage:link
```

### 5. Menjalankan Server Lokal
```bash
php artisan serve
```
Atau di Windows:
```bat
scripts\start-app.bat
```
Buka browser ke `http://127.0.0.1:8000`.

### 6. Menjalankan Pengujian Otomatis
```bash
php artisan test
```
