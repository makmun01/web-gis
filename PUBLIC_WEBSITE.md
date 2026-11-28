# PUBLIC WEBSITE — JUMIANG GIS

Dokumentasi website publik **JUMIANG GIS (Jumiang Geographic Information System)** sebagai portal informasi pariwisata bahari Pantai Jumiang, Kabupaten Pamekasan.

---

## 1. Halaman Website Publik & Navigasi

Seluruh halaman publik dapat diakses bebas oleh **Wisatawan** tanpa kewajiban login:

| Menu Navbar | Route | Deskripsi |
| :--- | :--- | :--- |
| **Beranda** | `/` (`home`) | Hero Pantai Jumiang ("Jelajahi Pesona Wisata Pantai Jumiang"), tombol **Jelajahi Peta** & **Lihat Destinasi**, statistik database real-time, rekomendasi lokasi wisata, daftar fasilitas kawasan, rekomendasi UMKM, berita terbaru, dan footer pengelola. |
| **Profil** | `/profil` (`profil`) | Sejarah Pantai Jumiang, gambaran umum kawasan, daya tarik wisata, potensi ekonomi masyarakat, potensi UMKM, informasi geografis, foto kawasan, serta peta mini titik terpublikasi. |
| **Peta GIS** | `/peta` (`peta`) | Peta interaktif Leaflet.js + OpenStreetMap + MarkerCluster dengan pencarian, multi-filter kategori, kontrol layer (`Lokasi`, `Fasilitas`, `UMKM`), legenda, geolocation, dan fokus marker otomatis (`?fokus={id}`). |
| **Destinasi** | `/destinasi` (`destinasi.index`) & `/destinasi/{id}` (`destinasi.show`) *(juga `/lokasi` & `/lokasi/{id}`)* | Katalog card objek wisata terpublikasi dengan pencarian, filter kategori, pagination, detail lengkap, daftar fasilitas & UMKM terkait, tombol **Lihat di Peta**, dan navigasi Google Maps. |
| **Fasilitas** | `/fasilitas` (`fasilitas.index`) | Daftar fasilitas umum (`published`) dengan filter jenis fasilitas, kondisi, lokasi, dan tombol **Lihat di Peta**. |
| **UMKM** | `/umkm` (`umkm.index`) | Direktori UMKM & kuliner lokal (`published`) dengan foto produk, jenis usaha, pemilik, kontak, pencarian, filter jenis usaha, dan tombol **Lihat Lokasi di Peta**. |
| **Berita** | `/berita` (`berita.index`) & `/berita/{id}` (`berita.show`) | Daftar dan detail artikel berita wisata berstatus `published`. |
| **Tentang** | `/tentang` (`tentang`) | Penjelasan JUMIANG GIS, tujuan pengembangan, manfaat bagi wisatawan/pengelola/UMKM, dan teknologi yang digunakan. |

---

## 2. Integrasi Database & Peta GIS

- **Publikasi Ketat:** Hanya record berstatus `published` pada `lokasi`, `fasilitas`, `umkm`, dan `berita` yang ditampilkan ke publik. Item `draft` otomatis tersembunyi (dan halaman detail mengembalikan `404`).
- **Tautan Peta Terintegrasi:** Tombol **Lihat di Peta** pada halaman Beranda, Destinasi, Fasilitas, dan UMKM mengarah ke `/peta?fokus={lokasi_id}` menggunakan koordinat asli database PostgreSQL/PostGIS (`SRID 4326`), memfokuskan peta pada marker tersebut dan membuka popup detailnya.

---

## 3. Pengelolaan Konten oleh Admin

Administrator mengelola seluruh konten website publik melalui panel admin (`/admin/login`):
- **Profil Wisata (`/admin/profil-wisata`):** Mengedit narasi sejarah, gambaran umum, daya tarik, potensi ekonomi, potensi UMKM, informasi geografis, foto kawasan, dan informasi kontak pengelola di footer.
- **Lokasi (`/admin/lokasi`), Fasilitas (`/admin/fasilitas`), UMKM (`/admin/umkm`), Berita (`/admin/berita`):** CRUD penuh beserta unggah foto dan pengaturan status `published` / `draft`.

---

## 4. Ringkasan Pengujian Website Publik

Seluruh pengujian pada `tests/Feature/PublicWebsiteTest.php` memverifikasi:
1. Seluruh menu navigasi (`/`, `/profil`, `/peta`, `/destinasi`, `/destinasi/{id}`, `/lokasi`, `/fasilitas`, `/umkm`, `/berita`, `/berita/{id}`, `/tentang`) merespons `HTTP 200` tanpa link rusak atau error.
2. Halaman Beranda menampilkan judul hero, tombol **Jelajahi Peta** & **Lihat Destinasi**, statistik database, lokasi unggulan, fasilitas, UMKM, dan berita terbaru.
3. Halaman `/profil` menampilkan konten profil wisata yang dikelola admin beserta titik peta dari database.
4. Filter jenis fasilitas di `/fasilitas`, filter jenis usaha di `/umkm`, filter kategori/pencarian di `/destinasi`, dan tautan `/peta?fokus={id}` berjalan benar.
5. Item berstatus `draft` pada lokasi, fasilitas, UMKM, dan berita tidak tampil di website publik.
