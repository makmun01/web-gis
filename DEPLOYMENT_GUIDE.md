# DEPLOYMENT GUIDE — JUMIANG GIS

Panduan lengkap deployment, konfigurasi PostgreSQL + PostGIS, pengaturan domain & HTTPS, optimasi production, backup/restore, serta pemeliharaan aplikasi **JUMIANG GIS**.

---

## 1. Persyaratan Server Production

| Komponen | Spesifikasi Minimum | Keterangan |
| :--- | :--- | :--- |
| **OS Server** | Ubuntu 22.04 / 24.04 LTS atau Debian 12 | Disarankan VPS/Cloud VM dengan akses SSH root/sudo |
| **PHP** | **PHP 8.3+** (`php8.3-fpm`, `php8.3-cli`) | Ekstensi wajib: `pdo_pgsql`, `pgsql`, `mbstring`, `openssl`, `gd`, `fileinfo`, `curl`, `zip`, `xml`, `bcmath`, `intl` |
| **Composer** | Composer 2.x | Untuk instalasi dependensi production (`--no-dev`) |
| **Database** | **PostgreSQL 14/16+** & **PostGIS 3.x** | Paket Linux: `postgresql`, `postgis`, `postgresql-16-postgis-3` |
| **Web Server** | Nginx atau Apache 2.4 (`mod_rewrite`) | Terintegrasi dengan PHP-FPM 8.3 & SSL Let's Encrypt |
| **Node.js** | Tidak wajib saat runtime | Aset frontend Bootstrap 5, Leaflet.js, dan Chart.js langsung disajikan melalui Blade & `public/` |

### Rekomendasi Hosting yang Kompatibel dengan PostGIS
- **VPS / Cloud VM (Direkomendasikan):** DigitalOcean Droplet, Vultr, Linode, Biznet Gio NEO, IDCloudHost VPS, AWS Lightsail / EC2.
- **Managed PostgreSQL + PostGIS:** AWS RDS for PostgreSQL, Neon, Supabase, DigitalOcean Managed PostgreSQL, Railway PostgreSQL (pastikan ekstensi `postgis` dapat diaktifkan).
- **Catatan Shared Hosting:** Shared hosting cPanel konvensional umumnya hanya menyediakan MySQL/MariaDB atau PostgreSQL tanpa izin mengaktifkan ekstensi `postgis`. Gunakan VPS atau layanan PostgreSQL yang mendukung `CREATE EXTENSION postgis;`.

---

## 2. Persiapan Database & PostGIS di Server

1. Masuk ke PostgreSQL sebagai superuser:
   ```bash
   sudo -u postgres psql
   ```
2. Buat user database berpassword kuat dan database `jumiang_gis_prod`:
   ```sql
   CREATE USER jumiang_user WITH PASSWORD 'GANTI_DENGAN_PASSWORD_KUAT';
   CREATE DATABASE jumiang_gis_prod OWNER jumiang_user;
   \c jumiang_gis_prod
   CREATE EXTENSION IF NOT EXISTS postgis;
   SELECT PostGIS_Version();
   ```

---

## 3. Langkah Deployment ke VPS (Ubuntu + Nginx)

1. **Unggah Kode Proyek** ke `/var/www/jumiang-gis` (via `git clone` atau `scp`, **jangan** unggah `.env` lokal atau folder `storage/logs`).
2. **Salin Konfigurasi Production:**
   ```bash
   cd /var/www/jumiang-gis
   cp .env.production.example .env
   ```
   Lengkapi `.env` dengan:
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_URL=https://domain-anda.example`
   - Kredensial database PostgreSQL production (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
3. **Instal Dependensi & Generate App Key:**
   ```bash
   composer install --no-dev --optimize-autoloader --no-interaction
   php artisan key:generate --force
   ```
4. **Jalankan Migrasi & Storage Link:**
   ```bash
   php artisan migrate --force
   php artisan storage:link
   ```
   *(Opsional — hanya jika ingin memuat data awal kategori & akun demo untuk pengujian awal; segera ganti seluruh password akun demo di produksi!)*
   ```bash
   php artisan db:seed --force
   ```
5. **Atur Hak Akses Folder:**
   ```bash
   sudo chown -R www-data:www-data /var/www/jumiang-gis
   sudo chmod -R 755 /var/www/jumiang-gis
   sudo chmod -R 775 /var/www/jumiang-gis/storage /var/www/jumiang-gis/bootstrap/cache
   chmod 600 /var/www/jumiang-gis/.env
   ```

---

## 4. Konfigurasi Domain, Nginx, & HTTPS (SSL)

1. Arahkan DNS **A Record** domain Anda (`domain-anda.example` dan `www.domain-anda.example`) ke IP publik VPS.
2. Gunakan template konfigurasi Nginx yang tersedia di [deploy/nginx-jumiang-gis.conf](file:///c:/Users/core/Documents/APK%20GIS/deploy/nginx-jumiang-gis.conf):
   ```bash
   sudo cp deploy/nginx-jumiang-gis.conf /etc/nginx/sites-available/jumiang-gis
   sudo ln -s /etc/nginx/sites-available/jumiang-gis /etc/nginx/sites-enabled/
   sudo nginx -t
   ```
3. Terbitkan sertifikat SSL gratis menggunakan **Certbot (Let's Encrypt)**:
   ```bash
   sudo apt install -y certbot python3-certbot-nginx
   sudo certbot --nginx -d domain-anda.example -d www.domain-anda.example
   ```
4. Pastikan `.env` memiliki `APP_URL=https://domain-anda.example` dan `SESSION_SECURE_COOKIE=true`. `AppServiceProvider` otomatis memaksa skema `https://` saat `APP_ENV=production`, dan `bootstrap/app.php` sudah mengaktifkan `trustProxies(at: '*')`.

---

## 5. Perintah Optimasi Production

Jalankan setiap kali merilis pembaruan kode (atau jalankan [scripts/deploy-production.sh](file:///c:/Users/core/Documents/APK%20GIS/scripts/deploy-production.sh)):

```bash
composer install --no-dev --optimize-autoloader --no-interaction
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 6. Backup & Restore Database Spasial

### A. Backup via `pg_dump` (Direkomendasikan di Server Linux)
```bash
# Backup format custom terkompresi (menjaga geometry PostGIS)
pg_dump -U jumiang_user -h 127.0.0.1 -F c -b -v -f "jumiang_gis_$(date +%Y%m%d_%H%M%S).dump" jumiang_gis_prod

# Restore ke database baru yang sudah mengaktifkan PostGIS
pg_restore -U jumiang_user -h 127.0.0.1 -d jumiang_gis_prod --clean --if-exists jumiang_gis_20261128_090000.dump
```

### B. Backup via Artisan Command (`php artisan jumiang:backup`)
Tersedia perintah bawaan [BackupDatabaseCommand.php](file:///c:/Users/core/Documents/APK%20GIS/app/Console/Commands/BackupDatabaseCommand.php) yang mengekspor seluruh tabel inti termasuk geometri `ST_AsText(koordinat)` (`SRID 4326`) ke `storage/app/backups/`:
```bash
php artisan jumiang:backup
```
Jadwalkan cron harian pada server:
```cron
0 2 * * * cd /var/www/jumiang-gis && php artisan jumiang:backup >> /dev/null 2>&1
```

---

## 7. Pemeliharaan & Solusi Masalah Umum

- **Error 500 setelah ubah `.env`:** Jalankan `php artisan config:clear && php artisan config:cache`.
- **Foto tidak muncul di web:** Pastikan symlink `public/storage` terhubung (`php artisan storage:link`) dan izin folder `storage/app/public` terbaca oleh `www-data`.
- **Error `could not load library postgis-3`:** Pastikan ekstensi `postgis` terpasang pada versi PostgreSQL yang sama dan `CREATE EXTENSION IF NOT EXISTS postgis;` dijalankan pada database target.
- **Session / CSRF 419 di balik HTTPS proxy:** Pastikan `SESSION_SECURE_COOKIE=true`, `APP_URL` menggunakan `https://`, dan header `X-Forwarded-Proto` diteruskan oleh Nginx/Cloudflare.
