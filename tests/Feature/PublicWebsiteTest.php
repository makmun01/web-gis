<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\Fasilitas;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\ProfilWisata;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicWebsiteTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        if (User::count() === 0) {
            $this->seed();
        }
    }

    public function test_all_public_navigation_routes_render_cleanly(): void
    {
        $lokasi = Lokasi::published()->firstOrFail();
        $berita = Berita::published()->firstOrFail();

        $this->get('/')->assertStatus(200)
            ->assertSee('Jelajahi Pesona Wisata Pantai Jumiang')
            ->assertSee('Jelajahi Peta')
            ->assertSee('Lihat Destinasi')
            ->assertSee('Fasilitas Kawasan Wisata')
            ->assertSee('Rekomendasi UMKM')
            ->assertSee('Berita');

        $this->get('/profil')->assertStatus(200)
            ->assertSee('Sejarah Pantai Jumiang')
            ->assertSee('Gambaran Umum Kawasan')
            ->assertSee('Daya Tarik Wisata')
            ->assertSee('Potensi Ekonomi Masyarakat')
            ->assertSee('Potensi UMKM')
            ->assertSee('Informasi Geografis')
            ->assertSee('profilMiniMap');

        $this->get('/peta')->assertStatus(200);
        $this->get('/peta?fokus='.$lokasi->id)->assertStatus(200)->assertSee('focusLokasiId = '.$lokasi->id);
        $this->get('/destinasi')->assertStatus(200)->assertSee($lokasi->nama_lokasi);
        $this->get('/destinasi/'.$lokasi->id)->assertStatus(200)->assertSee($lokasi->nama_lokasi)->assertSee('Lihat di Peta');
        $this->get('/lokasi')->assertStatus(200);
        $this->get('/lokasi/'.$lokasi->id)->assertStatus(200);
        $this->get('/fasilitas')->assertStatus(200)->assertSee('Lihat di Peta');
        $this->get('/umkm')->assertStatus(200)->assertSee('Lihat Lokasi di Peta');
        $this->get('/berita')->assertStatus(200)->assertSee($berita->judul);
        $this->get('/berita/'.$berita->id)->assertStatus(200)->assertSee($berita->judul);
        $this->get('/tentang')->assertStatus(200)
            ->assertSee('Manfaat bagi Wisatawan')
            ->assertSee('Manfaat bagi Pengelola')
            ->assertSee('Manfaat bagi Pelaku UMKM')
            ->assertSee('Teknologi yang Digunakan');
    }

    public function test_public_filters_and_draft_isolation_work_across_modules(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $kategori = Kategori::where('slug', 'wisata')->firstOrFail();
        $publishedLokasi = Lokasi::published()->firstOrFail();

        $draftLokasi = Lokasi::create([
            'kategori_id' => $kategori->id,
            'user_id' => $admin->id,
            'nama_lokasi' => '[DEMO] Destinasi Draft Publik Test',
            'deskripsi' => 'Draft tidak boleh tampil.',
            'alamat' => 'Desa Tanjung',
            'latitude' => -7.2309,
            'longitude' => 113.5399,
            'status_publikasi' => 'draft',
        ]);

        $draftFasilitas = Fasilitas::create([
            'lokasi_id' => $publishedLokasi->id,
            'nama_fasilitas' => '[DEMO] Fasilitas Draft Publik Test',
            'jenis_fasilitas' => 'Gazebo',
            'kondisi' => 'baik',
            'status_publikasi' => 'draft',
        ]);

        $draftUmkm = Umkm::create([
            'lokasi_id' => $publishedLokasi->id,
            'nama_usaha' => '[DEMO] UMKM Draft Publik Test',
            'jenis_usaha' => 'Kuliner',
            'nama_pemilik' => 'Tester',
            'status_publikasi' => 'draft',
        ]);

        $draftBerita = Berita::create([
            'user_id' => $admin->id,
            'nama_penulis' => 'Tester',
            'judul' => '[DEMO] Berita Draft Publik Test',
            'isi' => 'Konten draft',
            'tanggal_publikasi' => now()->toDateString(),
            'status_publikasi' => 'draft',
        ]);

        $this->get('/destinasi?kategori='.$kategori->id)->assertStatus(200)->assertDontSee($draftLokasi->nama_lokasi);
        $this->get('/destinasi/'.$draftLokasi->id)->assertStatus(404);
        $this->get('/fasilitas?jenis=Musala')->assertStatus(200)->assertSee('Musala');
        $this->get('/fasilitas')->assertStatus(200)->assertDontSee($draftFasilitas->nama_fasilitas);
        $this->get('/umkm?jenis=Kuliner+Bahari')->assertStatus(200)->assertDontSee($draftUmkm->nama_usaha);
        $this->get('/berita')->assertStatus(200)->assertDontSee($draftBerita->judul);
        $this->get('/berita/'.$draftBerita->id)->assertStatus(404);
    }

    public function test_admin_can_update_profil_wisata_and_pengelola_is_forbidden(): void
    {
        Storage::fake('public');
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $pengelola = User::where('role', User::ROLE_PENGELOLA)->firstOrFail();

        $this->actingAs($pengelola)->get('/admin/profil-wisata')->assertStatus(403);

        $this->actingAs($admin)
            ->get('/admin/profil-wisata')
            ->assertStatus(200);

        $this->actingAs($admin)
            ->put('/admin/profil-wisata', [
                'judul' => 'Profil Wisata Pantai Jumiang Terverifikasi',
                'subjudul' => 'Desa Tanjung, Pademawu, Pamekasan',
                'sejarah' => 'Sejarah terverifikasi.',
                'gambaran_umum' => 'Gambaran umum terverifikasi.',
                'daya_tarik' => 'Daya tarik terverifikasi.',
                'potensi_ekonomi' => 'Potensi ekonomi terverifikasi.',
                'potensi_umkm' => 'Potensi UMKM terverifikasi.',
                'informasi_geografis' => 'Informasi geografis terverifikasi.',
                'foto_kawasan' => UploadedFile::fake()->image('kawasan.jpg', 800, 500),
            ])
            ->assertRedirect('/admin/profil-wisata');

        $profil = ProfilWisata::firstOrFail();
        Storage::disk('public')->assertExists($profil->foto_kawasan);

        $this->get('/profil')->assertStatus(200)->assertSee('Profil Wisata Pantai Jumiang Terverifikasi');
    }
}
