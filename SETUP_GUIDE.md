# SETUP GUIDE — JUMIANG GIS

Panduan instalasi lingkungan pengembangan, konfigurasi PostgreSQL + PostGIS, migrasi basis data, dan cara menjalankan aplikasi **JUMIANG GIS** secara lokal di Windows.

---

## 1. Pemeriksaan & Prasyarat Lingkungan

| Komponen | Versi yang Digunakan | Status di Lingkungan Lokal | Catatan |
| :--- | :--- | :--- | :--- |
| **PHP** | `8.3.37` (CLI) | Terpasang (via WinGet) | Ekstensi aktif: `pdo_pgsql`, `pgsql`, `gd`, `fileinfo`, `mbstring`, `openssl`, `curl`, `zip`, `intl` |
| **Composer** | `2.11.3` | Terpasang di direktori PHP 8.3 | Mengelola dependensi Laravel 12 |
| **PostgreSQL** | `16.6` | Terpasang di `C:\Users\core\pgsql16` | Database `jumiang_gis` pada port `5432` |
| **PostGIS** | `3.7` | Terpasang & aktif di `jumiang_gis` | Mendukung kolom `geometry(Point, 4326)` dan indeks `GIST` |
| **Laravel Framework** | `12.74.0` | Terpasang di `c:\Users\core\Documents\APK GIS` | Arsitektur MVC modular |
| **Node.js & NPM** | Opsional (LTS) | Belum terpasang di PATH | Aset frontend Bootstrap 5, Leaflet.js, dan Chart.js tidak memerlukan build Node.js; instalasi Node.js dijelaskan di bawah jika ingin memakai Vite |

### Cara Instalasi Node.js & NPM (Opsional untuk Asset Bundling)
Jika Anda ingin menjalankan `npm install` / `npm run build` dengan Vite di kemudian hari:
1. Jalankan PowerShell atau Command Prompt, lalu pasang Node.js LTS melalui WinGet (setujui prompt UAC Administrator bila muncul):
   ```powershell
   winget install --id OpenJS.NodeJS.LTS --exact
   ```
   Atau unduh installer resmi dari `https://nodejs.org/` dan pilih versi **LTS**.
2. Tutup lalu buka ulang terminal, kemudian verifikasi:
   ```powershell
   node -v
   npm -v
   ```

---

## 2. Konfigurasi File `.env`

Pastikan file `.env` (hasil salinan dari `.env.example`) sudah mengarah ke PostgreSQL:

```env
APP_NAME="JUMIANG GIS"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

APP_LOCALE=id
APP_FALLBACK_LOCALE=id
APP_FAKER_LOCALE=id_ID

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=jumiang_gis
DB_USERNAME=postgres
DB_PASSWORD=postgres
```

> **Keamanan:** File `.env` sudah tercatat dalam `.gitignore` agar kredensial lokal tidak ikut terunggah ke repository Git.

---

## 3. Menjalankan Database PostgreSQL + PostGIS

### Menggunakan Skrip Portabel Lokal
1. Jalankan PostgreSQL 16 + PostGIS di port `5432`:
   ```bat
   scripts\start-postgres.bat
   ```
2. Untuk menghentikan PostgreSQL saat selesai:
   ```bat
   scripts\stop-postgres.bat
   ```

### Persiapan Database Baru (Jika Instalasi Manual di Mesin Lain)
```sql
CREATE DATABASE jumiang_gis;
\c jumiang_gis
CREATE EXTENSION IF NOT EXISTS postgis;
SELECT PostGIS_Version();
```

---

## 4. Migrasi, Seeder, & Storage Link

Jalankan perintah berikut dari root proyek `c:\Users\core\Documents\APK GIS`:

```powershell
$phpDir = "C:\Users\core\AppData\Local\Microsoft\WinGet\Packages\PHP.PHP.8.3_Microsoft.Winget.Source_8wekyb3d8bbwe"
& "$phpDir\php.exe" artisan migrate --seed
& "$phpDir\php.exe" artisan storage:link
```

Data awal yang dihasilkan seeder:
- **6 Kategori:** `Wisata`, `Fasilitas Umum`, `Parkir`, `Kuliner`, `UMKM`, `Akses Jalan`
- **3 Akun Penguji:**
  - **Admin:** username `admin` / email `admin@jumianggis.demo` / password `AdminJumiang123!`
  - **Pengelola Wisata:** username `pengelola` / email `pengelola@jumianggis.demo` / password `PengelolaJumiang123!`
  - **Wisatawan:** username `wisatawan` / email `wisatawan@jumianggis.demo` / password `WisatawanJumiang123!`
- **Data Lokasi, Fasilitas, UMKM, & Berita `[DEMO]`:** Seluruh titik koordinat awal diberi label `[DEMO]` sebagai data simulasi aplikasi dan bukan hasil pengukuran survei lapangan resmi.

---

## 5. Menjalankan Server Aplikasi & Pengujian

1. Jalankan aplikasi:
   ```bat
   scripts\start-app.bat
   ```
   Atau secara langsung:
   ```powershell
   & "$phpDir\php.exe" artisan serve --host=127.0.0.1 --port=8000
   ```
2. Akses di browser:
   - Publik: `http://127.0.0.1:8000`
   - Peta GIS: `http://127.0.0.1:8000/peta`
   - Panel Admin: `http://127.0.0.1:8000/admin/login`
3. Jalankan pengujian otomatis (koneksi PostgreSQL, PostGIS, migrasi, seeder, relasi model, serta CRUD & autentikasi):
   ```powershell
   & "$phpDir\php.exe" artisan test
   ```
