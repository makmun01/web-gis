# DATABASE DESIGN — JUMIANG GIS

Dokumen ini menjelaskan rancangan skema basis data **JUMIANG GIS** menggunakan **PostgreSQL 16.6** dengan ekstensi spasial **PostGIS 3.7** (`SRID 4326` / WGS 84).

---

## 1. Konfigurasi Database Spasial

- **Nama Database:** `jumiang_gis`
- **DBMS:** PostgreSQL 16.6
- **Ekstensi Spasial:** `postgis` (`CREATE EXTENSION IF NOT EXISTS postgis;`)
- **Sistem Referensi Koordinat:** `EPSG:4326` (WGS 84 — Latitude/Longitude)
- **Tipe Geometri Lokasi:** `geometry(Point, 4326)` dengan indeks spasial `GIST`

---

## 2. Struktur Tabel Inti

### 2.1 Tabel `users`
Menyimpan akun pengguna pengelola sistem (`admin` dan `pengelola`). Wisatawan publik mengakses fitur publik tanpa login.

| Kolom | Tipe Data | Constraint & Index | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `bigint` (`bigserial`) | `PRIMARY KEY` | ID unik pengguna |
| `name` | `varchar(255)` | `NOT NULL`, `INDEX` | Nama lengkap pengguna |
| `username` | `varchar(60)` | `NOT NULL`, `UNIQUE` | Username login unik |
| `email` | `varchar(255)` | `NOT NULL`, `UNIQUE` | Email login unik |
| `email_verified_at` | `timestamp` | `NULLABLE` | Waktu verifikasi email |
| `password` | `varchar(255)` | `NOT NULL` | Hash password (`bcrypt`) |
| `role` | `varchar(30)` | `NOT NULL`, default `'pengelola'`, `INDEX` | Hak akses (`admin` / `pengelola` / `wisatawan`) |
| `is_active` | `boolean` | `NOT NULL`, default `true` | Status aktif akun |
| `remember_token` | `varchar(100)` | `NULLABLE` | Token sesi ingat saya |
| `created_at`, `updated_at` | `timestamp` | `NULLABLE` | Timestamps otomatis Laravel |

---

### 2.2 Tabel `kategori`
Menyimpan kategori objek spasial kawasan Pantai Jumiang (Wisata, Fasilitas Umum, Parkir, Kuliner, UMKM, Akses Jalan).

| Kolom | Tipe Data | Constraint & Index | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `bigint` (`bigserial`) | `PRIMARY KEY` | ID unik kategori |
| `nama_kategori` | `varchar(100)` | `NOT NULL`, `INDEX` | Nama kategori |
| `slug` | `varchar(120)` | `NOT NULL`, `UNIQUE` | Slug URL unik |
| `ikon` | `varchar(60)` | `NOT NULL`, default `'bi-geo-alt-fill'` | Kelas ikon Bootstrap Icons untuk marker peta |
| `warna` | `varchar(20)` | `NOT NULL`, default `'#0f766e'` | Kode warna hex marker & badge |
| `deskripsi` | `text` | `NULLABLE` | Penjelasan kategori |
| `created_at`, `updated_at` | `timestamp` | `NULLABLE` | Timestamps otomatis Laravel |

---

### 2.3 Tabel `lokasi`
Menyimpan titik lokasi geografis potensi wisata, fasilitas umum, parkir, kuliner, UMKM, dan akses jalan beserta kolom geometri PostGIS.

| Kolom | Tipe Data | Constraint & Index | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `bigint` (`bigserial`) | `PRIMARY KEY` | ID unik lokasi |
| `kategori_id` | `bigint` | `NOT NULL`, `FK -> kategori(id)` (`ON DELETE RESTRICT`) | Referensi kategori lokasi |
| `user_id` | `bigint` | `NULLABLE`, `FK -> users(id)` (`ON DELETE SET NULL`) | Pengelola yang menginput data |
| `nama_lokasi` | `varchar(180)` | `NOT NULL`, `INDEX` | Nama objek/titik lokasi |
| `slug` | `varchar(200)` | `NOT NULL`, `UNIQUE` | Slug unik lokasi |
| `deskripsi` | `text` | `NOT NULL` | Deskripsi lengkap lokasi |
| `alamat` | `varchar(255)` | `NOT NULL` | Alamat / zona kawasan |
| `latitude` | `numeric(10,7)` | `NOT NULL` | Koordinat lintang (`-90` s.d. `90`) |
| `longitude` | `numeric(10,7)` | `NOT NULL` | Koordinat bujur (`-180` s.d. `180`) |
| `koordinat` | `geometry(Point, 4326)` | `NULLABLE`, `GIST INDEX` (`lokasi_koordinat_gist_idx`) | Kolom spasial PostGIS WGS 84 |
| `foto` | `varchar(255)` | `NULLABLE` | Path foto lokasi |
| `status_publikasi` | `varchar(20)` | `NOT NULL`, default `'published'`, `INDEX` | Status (`published` / `draft`) |
| `is_unggulan` | `boolean` | `NOT NULL`, default `false`, `INDEX` | Penanda destinasi unggulan |
| `created_at`, `updated_at` | `timestamp` | `NULLABLE` | Timestamps otomatis Laravel |

**Indeks Gabungan Tambahan:** `(kategori_id, status_publikasi)` untuk mempercepat filter kategori pada peta publik.

**Sinkronisasi PostGIS:** Setiap penyimpanan model `Lokasi` pada PostgreSQL otomatis menjalankan:
```sql
UPDATE lokasi SET koordinat = ST_SetSRID(ST_MakePoint(longitude, latitude), 4326) WHERE id = ?;
```

---

### 2.4 Tabel `fasilitas`
Menyimpan data sarana dan fasilitas umum yang berada pada suatu titik lokasi wisata.

| Kolom | Tipe Data | Constraint & Index | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `bigint` (`bigserial`) | `PRIMARY KEY` | ID unik fasilitas |
| `lokasi_id` | `bigint` | `NOT NULL`, `FK -> lokasi(id)` (`ON DELETE CASCADE`) | Lokasi tempat fasilitas berada |
| `nama_fasilitas` | `varchar(160)` | `NOT NULL`, `INDEX` | Nama fasilitas (toilet, musala, parkir, dll.) |
| `jenis_fasilitas` | `varchar(100)` | `NOT NULL`, default `'Fasilitas Umum'`, `INDEX` | Jenis fasilitas (Toilet umum, Musala, Gazebo, dll.) |
| `kondisi` | `varchar(40)` | `NOT NULL`, default `'baik'`, `INDEX` | Kondisi (`baik`, `cukup`, `rusak_ringan`, `perbaikan`) |
| `deskripsi` | `text` | `NULLABLE` | Detail kondisi atau keterangan fasilitas |
| `foto` | `varchar(255)` | `NULLABLE` | Path foto fasilitas |
| `status_publikasi` | `varchar(20)` | `NOT NULL`, default `'published'`, `INDEX` | Status (`published` / `draft`) |
| `created_at`, `updated_at` | `timestamp` | `NULLABLE` | Timestamps otomatis Laravel |

---

### 2.5 Tabel `umkm`
Menyimpan data pelaku UMKM dan kuliner lokal yang terhubung ke titik lokasi pada peta.

| Kolom | Tipe Data | Constraint & Index | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `bigint` (`bigserial`) | `PRIMARY KEY` | ID unik UMKM |
| `lokasi_id` | `bigint` | `NOT NULL`, `FK -> lokasi(id)` (`ON DELETE CASCADE`) | Lokasi gerai UMKM |
| `nama_usaha` | `varchar(180)` | `NOT NULL`, `INDEX` | Nama usaha / warung / galeri |
| `jenis_usaha` | `varchar(100)` | `NOT NULL`, `INDEX` | Jenis usaha (Kuliner Bahari, Oleh-Oleh, dll.) |
| `nama_pemilik` | `varchar(140)` | `NOT NULL` | Nama pemilik usaha |
| `deskripsi` | `text` | `NULLABLE` | Deskripsi produk atau layanan |
| `nomor_telepon` | `varchar(30)` | `NULLABLE` | Nomor kontak/WhatsApp |
| `foto_produk` | `varchar(255)` | `NULLABLE` | Path foto produk |
| `status_publikasi` | `varchar(20)` | `NOT NULL`, default `'published'`, `INDEX` | Status (`published` / `draft`) |
| `is_rekomendasi` | `boolean` | `NOT NULL`, default `false`, `INDEX` | Penanda rekomendasi beranda |
| `created_at`, `updated_at` | `timestamp` | `NULLABLE` | Timestamps otomatis Laravel |

---

### 2.6 Tabel `berita`
Menyimpan artikel berita, pengumuman, dan informasi wisata Pantai Jumiang.

| Kolom | Tipe Data | Constraint & Index | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `bigint` (`bigserial`) | `PRIMARY KEY` | ID unik berita |
| `user_id` | `bigint` | `NULLABLE`, `FK -> users(id)` (`ON DELETE SET NULL`) | User pembuat berita |
| `nama_penulis` | `varchar(140)` | `NULLABLE` | Nama penulis yang ditampilkan |
| `judul` | `varchar(200)` | `NOT NULL`, `INDEX` | Judul berita |
| `slug` | `varchar(220)` | `NOT NULL`, `UNIQUE` | Slug unik berita |
| `isi` | `text` (`longText`) | `NOT NULL` | Isi artikel berita |
| `gambar` | `varchar(255)` | `NULLABLE` | Path gambar utama |
| `tanggal_publikasi` | `date` | `NOT NULL`, `INDEX` | Tanggal publikasi berita |
| `status_publikasi` | `varchar(20)` | `NOT NULL`, default `'published'`, `INDEX` | Status (`published` / `draft`) |
| `created_at`, `updated_at` | `timestamp` | `NULLABLE` | Timestamps otomatis Laravel |

---

## 3. Tabel Pendukung Laravel
Selain 6 tabel inti domain JUMIANG GIS, migrasi standar Laravel 12 juga menyediakan tabel `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, dan `failed_jobs`.
