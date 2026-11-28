<?php

namespace Database\Seeders;

use App\Models\Berita;
use App\Models\Fasilitas;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\ProfilWisata;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@jumianggis.demo'],
            [
                'name' => 'Administrator Jumiang [DEMO]',
                'username' => 'admin',
                'password' => Hash::make('AdminJumiang123!'),
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
            ]
        );

        $pengelola = User::updateOrCreate(
            ['email' => 'pengelola@jumianggis.demo'],
            [
                'name' => 'Pengelola Wisata Pantai Jumiang [DEMO]',
                'username' => 'pengelola',
                'password' => Hash::make('PengelolaJumiang123!'),
                'role' => User::ROLE_PENGELOLA,
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'wisatawan@jumianggis.demo'],
            [
                'name' => 'Wisatawan Demo [DEMO]',
                'username' => 'wisatawan',
                'password' => Hash::make('WisatawanJumiang123!'),
                'role' => User::ROLE_WISATAWAN,
                'is_active' => true,
            ]
        );

        $kategoriData = [
            [
                'nama_kategori' => 'Wisata',
                'slug' => 'wisata',
                'ikon' => 'bi-water',
                'warna' => '#0f766e',
                'deskripsi' => 'Daya tarik wisata bahari, spot panorama tebing, dan area pantai.',
            ],
            [
                'nama_kategori' => 'Fasilitas Umum',
                'slug' => 'fasilitas-umum',
                'ikon' => 'bi-building',
                'warna' => '#0369a1',
                'deskripsi' => 'Sarana penunjang pengunjung seperti musala, toilet, gazebo, dan pos informasi.',
            ],
            [
                'nama_kategori' => 'Parkir',
                'slug' => 'parkir',
                'ikon' => 'bi-p-circle-fill',
                'warna' => '#1d4ed8',
                'deskripsi' => 'Area parkir kendaraan roda dua, roda empat, dan bus wisata.',
            ],
            [
                'nama_kategori' => 'Kuliner',
                'slug' => 'kuliner',
                'ikon' => 'bi-cup-hot-fill',
                'warna' => '#d97706',
                'deskripsi' => 'Sentra kuliner pesisir, warung ikan bakar, dan sajian khas Madura.',
            ],
            [
                'nama_kategori' => 'UMKM',
                'slug' => 'umkm',
                'ikon' => 'bi-shop',
                'warna' => '#059669',
                'deskripsi' => 'Usaha mikro kecil menengah masyarakat sekitar kawasan wisata.',
            ],
            [
                'nama_kategori' => 'Akses Jalan',
                'slug' => 'akses-jalan',
                'ikon' => 'bi-signpost-split-fill',
                'warna' => '#7c3aed',
                'deskripsi' => 'Titik gerbang masuk, simpang akses, dan jalur menuju Pantai Jumiang.',
            ],
        ];

        $kategoriMap = [];
        foreach ($kategoriData as $item) {
            $kategori = Kategori::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
            $kategoriMap[$item['slug']] = $kategori;
        }

        // Catatan: Koordinat di bawah adalah titik referensi demonstrasi [DEMO] kawasan Pantai Jumiang,
        // Kecamatan Pademawu, Kabupaten Pamekasan, bukan hasil pengukuran survei lapangan resmi.
        $lokasiSeed = [
            [
                'kategori' => 'wisata',
                'user_id' => $admin->id,
                'nama_lokasi' => '[DEMO] Pantai Utama & Tebing Karang Jumiang',
                'slug' => 'demo-pantai-utama-tebing-karang-jumiang',
                'deskripsi' => '[DEMO] Titik referensi utama kawasan wisata bahari Pantai Jumiang yang memadukan hamparan pasir pesisir, panorama tebing karang, dan pemandangan matahari terbit di pesisir selatan Pamekasan. Data ini merupakan data demonstrasi sistem.',
                'alamat' => 'Dusun Jumiang, Desa Tanjung, Kec. Pademawu, Kab. Pamekasan, Jawa Timur',
                'latitude' => -7.2301500,
                'longitude' => 113.5387500,
                'foto' => 'images/demo-pantai.svg',
                'status_publikasi' => 'published',
                'is_unggulan' => true,
            ],
            [
                'kategori' => 'wisata',
                'user_id' => $pengelola->id,
                'nama_lokasi' => '[DEMO] Gardu Pandang Tanjung Jumiang',
                'slug' => 'demo-gardu-pandang-tanjung-jumiang',
                'deskripsi' => '[DEMO] Area anjungan pandang di atas perbukitan karang untuk menikmati lanskap laut Selat Madura dan aktivitas perahu nelayan. Koordinat bersifat demonstrasi.',
                'alamat' => 'Kawasan Tebing Timur Pantai Jumiang, Kec. Pademawu, Kab. Pamekasan',
                'latitude' => -7.2307800,
                'longitude' => 113.5396200,
                'foto' => 'images/demo-tebing.svg',
                'status_publikasi' => 'published',
                'is_unggulan' => true,
            ],
            [
                'kategori' => 'fasilitas-umum',
                'user_id' => $pengelola->id,
                'nama_lokasi' => '[DEMO] Pusat Informasi & Musala Al-Bahri',
                'slug' => 'demo-pusat-informasi-musala-al-bahri',
                'deskripsi' => '[DEMO] Zona layanan pengunjung terpadu yang menaungi pos informasi wisata, musala, dan fasilitas sanitasi umum kawasan Pantai Jumiang.',
                'alamat' => 'Area Pelayanan Wisata Pantai Jumiang, Desa Tanjung, Kec. Pademawu',
                'latitude' => -7.2294500,
                'longitude' => 113.5382100,
                'foto' => 'images/fasilitas-placeholder.svg',
                'status_publikasi' => 'published',
                'is_unggulan' => false,
            ],
            [
                'kategori' => 'parkir',
                'user_id' => $pengelola->id,
                'nama_lokasi' => '[DEMO] Area Parkir Terpadu Pesisir Jumiang',
                'slug' => 'demo-area-parkir-terpadu-pesisir-jumiang',
                'deskripsi' => '[DEMO] Lahan parkir kendaraan wisatawan roda dua, mobil pribadi, dan minibus yang terhubung langsung dengan jalur pedestrian menuju bibir pantai.',
                'alamat' => 'Zona Parkir Utara Pantai Jumiang, Desa Tanjung, Kec. Pademawu',
                'latitude' => -7.2289200,
                'longitude' => 113.5378400,
                'foto' => 'images/fasilitas-placeholder.svg',
                'status_publikasi' => 'published',
                'is_unggulan' => false,
            ],
            [
                'kategori' => 'kuliner',
                'user_id' => $admin->id,
                'nama_lokasi' => '[DEMO] Sentra Kuliner Bahari Pesisir Jumiang',
                'slug' => 'demo-sentra-kuliner-bahari-pesisir-jumiang',
                'deskripsi' => '[DEMO] Deretan kios kuliner pesisir yang menyajikan olahan ikan bakar segar, rujak cingur, es kelapa muda, dan jajanan khas Pamekasan.',
                'alamat' => 'Koridor Kuliner Pantai Jumiang, Desa Tanjung, Kec. Pademawu',
                'latitude' => -7.2296800,
                'longitude' => 113.5389800,
                'foto' => 'images/umkm-placeholder.svg',
                'status_publikasi' => 'published',
                'is_unggulan' => true,
            ],
            [
                'kategori' => 'umkm',
                'user_id' => $admin->id,
                'nama_lokasi' => '[DEMO] Galeri UMKM & Oleh-Oleh Tanjung',
                'slug' => 'demo-galeri-umkm-oleh-oleh-tanjung',
                'deskripsi' => '[DEMO] Pusat pemasaran produk olahan hasil laut, kerajinan kerang, terasi udang, dan batik pesisir karya warga Desa Tanjung.',
                'alamat' => 'Jl. Akses Pantai Jumiang, Desa Tanjung, Kec. Pademawu, Kab. Pamekasan',
                'latitude' => -7.2285400,
                'longitude' => 113.5373200,
                'foto' => 'images/umkm-placeholder.svg',
                'status_publikasi' => 'published',
                'is_unggulan' => false,
            ],
            [
                'kategori' => 'akses-jalan',
                'user_id' => $admin->id,
                'nama_lokasi' => '[DEMO] Gerbang Utama Wisata Pantai Jumiang',
                'slug' => 'demo-gerbang-utama-wisata-pantai-jumiang',
                'deskripsi' => '[DEMO] Titik akses masuk utama menuju kawasan wisata Pantai Jumiang dari jalur utama Kecamatan Pademawu.',
                'alamat' => 'Simpang Gerbang Pantai Jumiang, Desa Tanjung, Kec. Pademawu',
                'latitude' => -7.2278500,
                'longitude' => 113.5368000,
                'foto' => 'images/jumiang-placeholder.svg',
                'status_publikasi' => 'published',
                'is_unggulan' => false,
            ],
        ];

        $lokasiMap = [];
        foreach ($lokasiSeed as $item) {
            $kategoriSlug = $item['kategori'];
            unset($item['kategori']);
            $item['kategori_id'] = $kategoriMap[$kategoriSlug]->id;

            $lokasi = Lokasi::updateOrCreate(['slug' => $item['slug']], $item);
            $lokasiMap[$item['slug']] = $lokasi;
        }

        $fasilitasSeed = [
            [
                'lokasi_slug' => 'demo-pusat-informasi-musala-al-bahri',
                'nama_fasilitas' => '[DEMO] Musala & Tempat Wudhu Wisatawan',
                'jenis_fasilitas' => 'Musala',
                'kondisi' => 'baik',
                'deskripsi' => '[DEMO] Musala bersih dengan kapasitas sekitar 30 jamaah beserta tempat wudhu terpisah.',
                'foto' => 'images/fasilitas-placeholder.svg',
                'status_publikasi' => 'published',
            ],
            [
                'lokasi_slug' => 'demo-pusat-informasi-musala-al-bahri',
                'nama_fasilitas' => '[DEMO] Toilet Umum & Bilas Pasir',
                'jenis_fasilitas' => 'Toilet umum',
                'kondisi' => 'baik',
                'deskripsi' => '[DEMO] Bilik toilet dan kamar bilas air tawar bagi pengunjung setelah bermain di pantai.',
                'foto' => 'images/fasilitas-placeholder.svg',
                'status_publikasi' => 'published',
            ],
            [
                'lokasi_slug' => 'demo-area-parkir-terpadu-pesisir-jumiang',
                'nama_fasilitas' => '[DEMO] Pos Retribusi & Area Parkir Roda 2/4',
                'jenis_fasilitas' => 'Tempat parkir',
                'kondisi' => 'cukup',
                'deskripsi' => '[DEMO] Area parkir teduh dengan penataan jalur masuk dan keluar kendaraan wisata.',
                'foto' => 'images/fasilitas-placeholder.svg',
                'status_publikasi' => 'published',
            ],
            [
                'lokasi_slug' => 'demo-pantai-utama-tebing-karang-jumiang',
                'nama_fasilitas' => '[DEMO] Gazebo Istirahat Pesisir',
                'jenis_fasilitas' => 'Gazebo',
                'kondisi' => 'baik',
                'deskripsi' => '[DEMO] Beberapa unit gazebo kayu untuk tempat istirahat keluarga menikmati angin laut.',
                'foto' => 'images/fasilitas-placeholder.svg',
                'status_publikasi' => 'published',
            ],
            [
                'lokasi_slug' => 'demo-gardu-pandang-tanjung-jumiang',
                'nama_fasilitas' => '[DEMO] Pagar Pengaman & Bangku Tebing',
                'jenis_fasilitas' => 'Tempat istirahat',
                'kondisi' => 'rusak_ringan',
                'deskripsi' => '[DEMO] Pembatas tepi tebing untuk keselamatan wisatawan; sebagian cat memerlukan peremajaan.',
                'foto' => 'images/fasilitas-placeholder.svg',
                'status_publikasi' => 'published',
            ],
        ];

        foreach ($fasilitasSeed as $item) {
            $lokasi = $lokasiMap[$item['lokasi_slug']];
            Fasilitas::updateOrCreate(
                [
                    'lokasi_id' => $lokasi->id,
                    'nama_fasilitas' => $item['nama_fasilitas'],
                ],
                [
                    'jenis_fasilitas' => $item['jenis_fasilitas'],
                    'kondisi' => $item['kondisi'],
                    'deskripsi' => $item['deskripsi'],
                    'foto' => $item['foto'],
                    'status_publikasi' => $item['status_publikasi'],
                ]
            );
        }

        $umkmSeed = [
            [
                'lokasi_slug' => 'demo-sentra-kuliner-bahari-pesisir-jumiang',
                'nama_usaha' => '[DEMO] Warung Ikan Bakar Pesisir Ibu Halimah',
                'jenis_usaha' => 'Kuliner Bahari',
                'nama_pemilik' => 'Ibu Halimah',
                'deskripsi' => '[DEMO] Menyajikan kakap dan tongkol bakar sambal petis khas Pamekasan serta kelapa muda segar.',
                'nomor_telepon' => '081234560001',
                'foto_produk' => 'images/umkm-placeholder.svg',
                'is_rekomendasi' => true,
            ],
            [
                'lokasi_slug' => 'demo-sentra-kuliner-bahari-pesisir-jumiang',
                'nama_usaha' => '[DEMO] Kedai Es Kelapa & Rujak Tanjung',
                'jenis_usaha' => 'Minuman & Jajanan',
                'nama_pemilik' => 'Bapak Syaiful',
                'deskripsi' => '[DEMO] Es degan segar, rujak bumbu petis Madura, dan camilan ringan untuk pengunjung pantai.',
                'nomor_telepon' => '081234560002',
                'foto_produk' => 'images/umkm-placeholder.svg',
                'is_rekomendasi' => true,
            ],
            [
                'lokasi_slug' => 'demo-galeri-umkm-oleh-oleh-tanjung',
                'nama_usaha' => '[DEMO] Keripik Ikan & Terasi Pesisir Jumiang',
                'jenis_usaha' => 'Oleh-Oleh Olahan Laut',
                'nama_pemilik' => 'Kelompok Usaha Mina Tanjung',
                'deskripsi' => '[DEMO] Produk olahan tangkapan nelayan lokal: keripik teri crispy, petis ikan, dan terasi kemasan higienis.',
                'nomor_telepon' => '081234560003',
                'foto_produk' => 'images/umkm-placeholder.svg',
                'is_rekomendasi' => true,
            ],
            [
                'lokasi_slug' => 'demo-galeri-umkm-oleh-oleh-tanjung',
                'nama_usaha' => '[DEMO] Kerajinan Cangkang Kerang & Souvenir',
                'jenis_usaha' => 'Kerajinan Tangan',
                'nama_pemilik' => 'Ibu Mastura',
                'deskripsi' => '[DEMO] Aksesori gantungan kunci, bingkai cermin kerang, dan suvenir khas wisata bahari Pamekasan.',
                'nomor_telepon' => '081234560004',
                'foto_produk' => 'images/umkm-placeholder.svg',
                'is_rekomendasi' => false,
            ],
        ];

        foreach ($umkmSeed as $item) {
            $lokasi = $lokasiMap[$item['lokasi_slug']];
            Umkm::updateOrCreate(
                [
                    'lokasi_id' => $lokasi->id,
                    'nama_usaha' => $item['nama_usaha'],
                ],
                [
                    'jenis_usaha' => $item['jenis_usaha'],
                    'nama_pemilik' => $item['nama_pemilik'],
                    'deskripsi' => $item['deskripsi'],
                    'nomor_telepon' => $item['nomor_telepon'],
                    'foto_produk' => $item['foto_produk'],
                    'status_publikasi' => 'published',
                    'is_rekomendasi' => $item['is_rekomendasi'],
                ]
            );
        }

        $beritaSeed = [
            [
                'user_id' => $admin->id,
                'nama_penulis' => 'Tim Redaksi JUMIANG GIS',
                'judul' => '[DEMO] Peluncuran Peta Digital JUMIANG GIS untuk Wisatawan Pamekasan',
                'slug' => 'demo-peluncuran-peta-digital-jumiang-gis',
                'isi' => "[DEMO] Sistem Informasi Geografis Berbasis Web (JUMIANG GIS) hadir sebagai sarana pemetaan interaktif potensi wisata bahari Pantai Jumiang, Kecamatan Pademawu, Kabupaten Pamekasan.\n\nMelalui peta digital berbasis OpenStreetMap dan PostgreSQL/PostGIS, wisatawan dapat menemukan posisi spot wisata, area parkir, musala, toilet, hingga gerai UMKM lokal dengan mudah sebelum maupun saat berkunjung.\n\nCatatan: Artikel ini merupakan konten demonstrasi sistem.",
                'gambar' => 'images/berita-placeholder.svg',
                'tanggal_publikasi' => now()->subDays(5)->toDateString(),
                'status_publikasi' => 'published',
            ],
            [
                'user_id' => $pengelola->id,
                'judul' => '[DEMO] Penataan Zona Kuliner & Pemberdayaan UMKM Pesisir Jumiang',
                'slug' => 'demo-penataan-zona-kuliner-umkm-pesisir-jumiang',
                'isi' => "[DEMO] Pengelola wisata bersama pelaku UMKM Desa Tanjung terus meningkatkan kualitas layanan kuliner dan oleh-oleh pesisir untuk memberikan pengalaman nyaman bagi wisatawan keluarga.\n\nPemetaan lokasi UMKM pada JUMIANG GIS diharapkan membantu pengunjung menemukan produk unggulan masyarakat sekitar secara langsung.\n\nCatatan: Artikel ini merupakan konten demonstrasi sistem.",
                'gambar' => 'images/berita-placeholder.svg',
                'tanggal_publikasi' => now()->subDays(2)->toDateString(),
                'status_publikasi' => 'published',
            ],
            [
                'user_id' => $pengelola->id,
                'judul' => '[DEMO] Tips Berkunjung Menikmati Panorama Tebing Karang & Matahari Terbit',
                'slug' => 'demo-tips-berkunjung-menikmati-panorama-jumiang',
                'isi' => "[DEMO] Waktu terbaik menikmati keindahan Pantai Jumiang adalah pagi hari menjelang matahari terbit atau sore hari saat cuaca cerah.\n\nPengunjung diimbau menjaga kebersihan kawasan pesisir, mematuhi rambu keselamatan di area tebing karang, serta memanfaatkan fasilitas umum dan area parkir yang telah dipetakan.\n\nCatatan: Artikel ini merupakan konten demonstrasi sistem.",
                'gambar' => 'images/berita-placeholder.svg',
                'tanggal_publikasi' => now()->toDateString(),
                'status_publikasi' => 'published',
            ],
        ];

        foreach ($beritaSeed as $item) {
            Berita::updateOrCreate(['slug' => $item['slug']], $item);
        }

        ProfilWisata::updateOrCreate(
            ['id' => 1],
            [
                'judul' => 'Profil Kawasan Wisata Bahari Pantai Jumiang',
                'subjudul' => 'Desa Tanjung, Kecamatan Pademawu, Kabupaten Pamekasan, Jawa Timur',
                'sejarah' => "[Konten Awal — Dapat Diperbarui Admin]\nKawasan pesisir Pantai Jumiang terletak di Desa Tanjung, Kecamatan Pademawu, Kabupaten Pamekasan, Jawa Timur. Narasi sejarah resmi kawasan dan catatan pengelola lokal dapat dilengkapi langsung oleh Administrator melalui menu Profil Wisata di panel admin.",
                'gambaran_umum' => "[Konten Awal — Dapat Diperbarui Admin]\nPantai Jumiang merupakan kawasan wisata bahari di pesisir selatan Kabupaten Pamekasan yang memiliki perpaduan garis pantai, perbukitan tebing karang, serta aktivitas ekonomi masyarakat pesisir dan nelayan.",
                'daya_tarik' => "[Konten Awal — Dapat Diperbarui Admin]\nDaya tarik utama meliputi panorama laut Selat Madura dari area tebing karang, pemandangan matahari terbit dan sore hari, suasana pesisir keluarga, serta akses menuju area kuliner bahari.",
                'potensi_ekonomi' => "[Konten Awal — Dapat Diperbarui Admin]\nKehadiran wisatawan mendukung perputaran ekonomi masyarakat Desa Tanjung dan sekitarnya melalui sektor perikanan tangkap, jasa wisata, pengelolaan area parkir, serta perdagangan produk lokal.",
                'potensi_umkm' => "[Konten Awal — Dapat Diperbarui Admin]\nPelaku UMKM di sekitar kawasan memproduksi olahan ikan laut, kuliner ikan bakar khas Madura, minuman segar pesisir, oleh-oleh terasi dan keripik laut, serta kerajinan lokal.",
                'informasi_geografis' => "[Konten Awal — Dapat Diperbarui Admin]\nSecara administratif berada di Desa Tanjung, Kecamatan Pademawu, Kabupaten Pamekasan, Provinsi Jawa Timur. Seluruh titik lokasi, fasilitas umum, dan gerai UMKM dipetakan menggunakan sistem koordinat geografis WGS 84 (EPSG:4326) pada basis data PostgreSQL/PostGIS.",
                'foto_kawasan' => 'images/pantai-jumiang-hero.jpg',
                'alamat_sekretariat' => 'Desa Tanjung, Kec. Pademawu, Kab. Pamekasan, Jawa Timur',
            ]
        );
    }
}
