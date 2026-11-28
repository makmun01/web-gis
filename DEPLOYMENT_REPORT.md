# DEPLOYMENT REPORT — JUMIANG GIS

Laporan status persiapan deployment dan publikasi aplikasi **JUMIANG GIS (Jumiang Geographic Information System)**.

---

## 1. Ringkasan Status Deployment

- **Status Publikasi Internet:** **Siap Dideploy / Menunggu Kredensial Hosting & Domain dari Pengguna**
- **URL Publik:** *Belum dipublikasikan ke internet (saat ini berjalan terverifikasi pada lingkungan lokal `http://127.0.0.1:8000`).*
- **Platform Lingkungan Terverifikasi Saat Ini:** Windows (Lokal) + OpenSSH Client terpasang (`ssh.exe`, `scp.exe`); target server produksi yang direkomendasikan adalah **VPS Ubuntu/Debian dengan PostgreSQL + PostGIS** (lihat [DEPLOYMENT_GUIDE.md](file:///c:/Users/core/Documents/APK%20GIS/DEPLOYMENT_GUIDE.md)).

> Sesuai aturan proyek, tidak ada pembuatan akun hosting berbayar atau klaim URL domain fiktif sebelum akun VPS/hosting, domain, dan kredensial server disiapkan oleh pengguna.

---

## 2. Audit Kesiapan & Versi Teknologi Terverifikasi

| Komponen | Hasil Audit | Status |
| :--- | :--- | :--- |
| **PHP** | `8.3.37` (ekstensi `pdo_pgsql`, `pgsql`, `gd`, `fileinfo`, `mbstring`, `openssl`, `curl`, `zip`, `intl`) | Lulus |
| **Laravel Framework** | `12.74.0` | Lulus |
| **Composer** | `2.11.3` (`composer.json` valid) | Lulus |
| **PostgreSQL & PostGIS** | `PostgreSQL 16.6` + `PostGIS 3.7` (`USE_GEOS=1 USE_PROJ=1 USE_STATS=1`) | Lulus |
| **Storage Link** | `public/storage` terhubung ke `storage/app/public` | Lulus |
| **Konfigurasi Production** | Template [.env.production.example](file:///c:/Users/core/Documents/APK%20GIS/.env.production.example) (`APP_ENV=production`, `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`), HTTPS enforcement di `AppServiceProvider`, & `trustProxies` di `bootstrap/app.php` | Lulus |
| **Optimasi Cache Laravel** | `php artisan optimize` (`config:cache`, `route:cache`, `view:cache`) berhasil tanpa error serialisasi | Lulus |
| **Backup Spasial** | Command `php artisan jumiang:backup` teruji mengekspor 7 tabel inti beserta `ST_AsText(koordinat)` (`SRID 4326`) | Lulus |

---

## 3. Artefak Deployment yang Dibuat

1. [.env.production.example](file:///c:/Users/core/Documents/APK%20GIS/.env.production.example) — template konfigurasi `.env` produksi tanpa kredensial hardcoded.
2. [BackupDatabaseCommand.php](file:///c:/Users/core/Documents/APK%20GIS/app/Console/Commands/BackupDatabaseCommand.php) — perintah `php artisan jumiang:backup` untuk backup database spasial.
3. [scripts/deploy-production.sh](file:///c:/Users/core/Documents/APK%20GIS/scripts/deploy-production.sh) — skrip otomatisasi instalasi dependensi production, migrasi, backup, dan caching Laravel.
4. [deploy/nginx-jumiang-gis.conf](file:///c:/Users/core/Documents/APK%20GIS/deploy/nginx-jumiang-gis.conf) — konfigurasi virtual host Nginx + PHP-FPM 8.3 + HTTPS + proteksi `.env`.
5. [DEPLOYMENT_GUIDE.md](file:///c:/Users/core/Documents/APK%20GIS/DEPLOYMENT_GUIDE.md) — panduan lengkap deployment server produksi.
6. [DeploymentReadinessTest.php](file:///c:/Users/core/Documents/APK%20GIS/tests/Feature/DeploymentReadinessTest.php) — pengujian otomatis kesiapan artefak deployment & perintah backup.

---

## 4. Hasil Pengujian Terakhir

- **`php artisan test`:** Seluruh **45 kasus uji** (`DatabaseFoundationTest`, `AuthAndRoleTest`, `DashboardAndLokasiTest`, `Tahap5ModulesTest`, `GisIntegrationTest`, `PublicWebsiteTest`, `SecurityAndQaTest`, `DeploymentReadinessTest`, `JumiangGisTest`, `ExampleTest`) lulus tanpa kegagalan.
- **`php artisan optimize`:** Caching konfigurasi, route, dan view berjalan bersih (kemudian di-clear kembali di lingkungan lokal agar `.env` lokal tetap fleksibel).
- **`php artisan jumiang:backup`:** Berhasil membuat arsip JSON berisi seluruh data tabel inti beserta geometri PostGIS `POINT SRID 4326`.

---

## 5. Kendala & Solusi

1. **Belum Tersedianya Server Hosting / Domain Publik:** Pada mesin lokal hanya tersedia client `ssh.exe`/`scp.exe` tanpa kredensial VPS atau domain aktif. **Solusi:** Seluruh artefak produksi (`.env.production.example`, Nginx config, skrip deploy, HTTPS & proxy support, backup command, serta `DEPLOYMENT_GUIDE.md`) telah disiapkan agar proses upload dan publikasi dapat langsung dijalankan begitu akses SSH VPS/hosting dan domain disediakan.
2. **Paket Biner PostgreSQL Portabel Lokal Tidak Menyertakan `pg_dump.exe`:** Paket embedded lokal hanya menyertakan `postgres.exe`, `initdb.exe`, dan `pg_ctl.exe`. **Solusi:** Dibuat perintah Artisan `php artisan jumiang:backup` untuk backup portabel kapan saja, sementara pada server Linux VPS produksi tetap tersedia `pg_dump`/`pg_restore` standar sebagaimana didokumentasikan di `DEPLOYMENT_GUIDE.md`.
