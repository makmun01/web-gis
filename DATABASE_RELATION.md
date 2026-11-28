# DATABASE RELATION & ERD — JUMIANG GIS

Dokumen ini menjelaskan relasi antar entitas pada basis data **JUMIANG GIS** serta implementasinya pada model Eloquent Laravel 12.

---

## 1. Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS ||--o{ LOKASI : "mengelola (user_id)"
    USERS ||--o{ BERITA : "menulis (user_id)"
    KATEGORI ||--o{ LOKASI : "mengelompokkan (kategori_id)"
    LOKASI ||--o{ FASILITAS : "memiliki (lokasi_id)"
    LOKASI ||--o{ UMKM : "menaungi (lokasi_id)"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string role
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    KATEGORI {
        bigint id PK
        string nama_kategori
        string slug UK
        string ikon
        string warna
        text deskripsi
        timestamp created_at
        timestamp updated_at
    }

    LOKASI {
        bigint id PK
        bigint kategori_id FK
        bigint user_id FK
        string nama_lokasi
        string slug UK
        text deskripsi
        string alamat
        decimal latitude
        decimal longitude
        geometry koordinat
        string foto
        string status_publikasi
        boolean is_unggulan
        timestamp created_at
        timestamp updated_at
    }

    FASILITAS {
        bigint id PK
        bigint lokasi_id FK
        string nama_fasilitas
        string kondisi
        text deskripsi
        string foto
        timestamp created_at
        timestamp updated_at
    }

    UMKM {
        bigint id PK
        bigint lokasi_id FK
        string nama_usaha
        string jenis_usaha
        string nama_pemilik
        text deskripsi
        string nomor_telepon
        string foto_produk
        boolean is_rekomendasi
        timestamp created_at
        timestamp updated_at
    }

    BERITA {
        bigint id PK
        bigint user_id FK
        string judul
        string slug UK
        longtext isi
        string gambar
        date tanggal_publikasi
        string status_publikasi
        timestamp created_at
        timestamp updated_at
    }
```

---

## 2. Penjelasan Kardinalitas & Aturan Integritas Referensial

| Relasi | Kardinalitas | Foreign Key | Perilaku `ON DELETE` | Alasan Desain |
| :--- | :--- | :--- | :--- | :--- |
| `kategori` $\rightarrow$ `lokasi` | One-to-Many (`1:N`) | `lokasi.kategori_id` | `RESTRICT` | Mencegah penghapusan kategori master yang masih dipakai oleh data lokasi |
| `users` $\rightarrow$ `lokasi` | One-to-Many (`1:N`) | `lokasi.user_id` | `SET NULL` | Data lokasi publik tetap terjaga meskipun akun pengelola dihapus |
| `users` $\rightarrow$ `berita` | One-to-Many (`1:N`) | `berita.user_id` | `SET NULL` | Artikel berita tetap tersimpan meskipun akun penulis dihapus |
| `lokasi` $\rightarrow$ `fasilitas` | One-to-Many (`1:N`) | `fasilitas.lokasi_id` | `CASCADE` | Fasilitas terikat langsung pada titik lokasi; jika lokasi dihapus, fasilitas ikut bersih |
| `lokasi` $\rightarrow$ `umkm` | One-to-Many (`1:N`) | `umkm.lokasi_id` | `CASCADE` | Gerai UMKM merujuk ke koordinat lokasi; penghapusan lokasi membersihkan data turunannya |

---

## 3. Implementasi Relasi pada Model Eloquent

1. **`App\Models\User`**
   - `lokasi()`: `$this->hasMany(Lokasi::class, 'user_id')`
   - `berita()`: `$this->hasMany(Berita::class, 'user_id')`

2. **`App\Models\Kategori`**
   - `lokasi()`: `$this->hasMany(Lokasi::class, 'kategori_id')`

3. **`App\Models\Lokasi`**
   - `kategori()`: `$this->belongsTo(Kategori::class, 'kategori_id')`
   - `user()`: `$this->belongsTo(User::class, 'user_id')`
   - `fasilitas()`: `$this->hasMany(Fasilitas::class, 'lokasi_id')`
   - `umkm()`: `$this->hasMany(Umkm::class, 'lokasi_id')`

4. **`App\Models\Fasilitas`**
   - `lokasi()`: `$this->belongsTo(Lokasi::class, 'lokasi_id')`

5. **`App\Models\Umkm`**
   - `lokasi()`: `$this->belongsTo(Lokasi::class, 'lokasi_id')`

6. **`App\Models\Berita`**
   - `penulis()`: `$this->belongsTo(User::class, 'user_id')`
