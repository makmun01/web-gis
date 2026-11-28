<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\Fasilitas;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class JumiangGisTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        if (User::count() === 0) {
            $this->seed();
        }
    }

    public function test_public_pages_render_successfully(): void
    {
        $lokasi = Lokasi::published()->firstOrFail();
        $berita = Berita::published()->firstOrFail();

        $this->get('/')->assertStatus(200)->assertSee('JUMIANG GIS');
        $this->get('/peta')->assertStatus(200)->assertSee('Peta GIS Wisata Bahari Pantai Jumiang');
        $this->get('/lokasi')->assertStatus(200)->assertSee($lokasi->nama_lokasi);
        $this->get('/lokasi/'.$lokasi->id)->assertStatus(200)->assertSee($lokasi->nama_lokasi);
        $this->get('/fasilitas')->assertStatus(200)->assertSee('Fasilitas Umum');
        $this->get('/umkm')->assertStatus(200)->assertSee('UMKM');
        $this->get('/berita')->assertStatus(200)->assertSee($berita->judul);
        $this->get('/berita/'.$berita->id)->assertStatus(200)->assertSee($berita->judul);
        $this->get('/tentang')->assertStatus(200)->assertSee('Pantai Jumiang');
    }

    public function test_geojson_api_returns_dynamic_postgis_features_with_filter_and_search(): void
    {
        $response = $this->getJson('/api/lokasi/geojson');
        $response->assertStatus(200)
            ->assertJsonPath('type', 'FeatureCollection')
            ->assertJsonStructure([
                'type',
                'features' => [
                    '*' => [
                        'type',
                        'geometry' => ['type', 'coordinates'],
                        'properties' => [
                            'id',
                            'nama_lokasi',
                            'kategori_id',
                            'kategori_nama',
                            'kategori_ikon',
                            'kategori_warna',
                            'detail_url',
                            'google_maps_url',
                        ],
                    ],
                ],
            ]);

        $wisataKategori = Kategori::where('slug', 'wisata')->firstOrFail();
        $filtered = $this->getJson('/api/lokasi/geojson?kategori='.$wisataKategori->id);
        $filtered->assertStatus(200);
        foreach ($filtered->json('features') as $feature) {
            $this->assertEquals($wisataKategori->id, $feature['properties']['kategori_id']);
        }

        $searched = $this->getJson('/api/lokasi/geojson?q=Gardu');
        $searched->assertStatus(200);
        $this->assertNotEmpty($searched->json('features'));
        $this->assertStringContainsString('Gardu', $searched->json('features.0.properties.nama_lokasi'));
    }

    public function test_admin_login_logout_and_role_permissions(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/admin/login');

        // Invalid login
        $this->post('/admin/login', [
            'login' => 'admin@jumianggis.demo',
            'password' => 'wrong-password',
        ])->assertSessionHas('error');

        // Login as Pengelola
        $pengelola = User::where('email', 'pengelola@jumianggis.demo')->firstOrFail();
        $this->post('/admin/login', [
            'login' => $pengelola->email,
            'password' => 'PengelolaJumiang123!',
        ])->assertRedirect('/admin/dashboard');

        $this->assertAuthenticatedAs($pengelola);
        $this->get('/admin/dashboard')->assertStatus(200);
        $this->get('/admin/lokasi')->assertStatus(200);
        $this->get('/admin/fasilitas')->assertStatus(200);
        $this->get('/admin/users')->assertStatus(403);
        $this->get('/admin/kategori')->assertStatus(403);

        // Logout
        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->assertGuest();

        // Login as Admin
        $admin = User::where('email', 'admin@jumianggis.demo')->firstOrFail();
        $this->post('/admin/login', [
            'login' => $admin->email,
            'password' => 'AdminJumiang123!',
        ])->assertRedirect('/admin/dashboard');

        $this->get('/admin/users')->assertStatus(200);
        $this->get('/admin/kategori')->assertStatus(200);
    }

    public function test_crud_lokasi_populates_postgis_point_srid_4326_and_handles_photo(): void
    {
        Storage::fake('public');
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $kategori = Kategori::firstOrFail();

        $this->actingAs($admin);

        // Create
        $res = $this->post('/admin/lokasi', [
            'nama_lokasi' => '[DEMO] Titik Uji Spasial',
            'kategori_id' => $kategori->id,
            'deskripsi' => 'Deskripsi uji titik koordinat PostGIS.',
            'alamat' => 'Desa Tanjung, Pademawu',
            'latitude' => -7.2310000,
            'longitude' => 113.5400000,
            'status_publikasi' => 'published',
            'is_unggulan' => '1',
            'foto' => UploadedFile::fake()->image('lokasi.jpg', 400, 300),
        ]);
        $res->assertRedirect('/admin/lokasi');

        $lokasi = Lokasi::where('nama_lokasi', '[DEMO] Titik Uji Spasial')->firstOrFail();
        $this->assertNotNull($lokasi->foto);
        Storage::disk('public')->assertExists($lokasi->foto);

        if (DB::getDriverName() === 'pgsql') {
            $geomInfo = DB::selectOne(
                'SELECT ST_SRID(koordinat) AS srid, ST_Y(koordinat) AS lat, ST_X(koordinat) AS lng FROM lokasi WHERE id = ?',
                [$lokasi->id]
            );
            $this->assertEquals(4326, (int) $geomInfo->srid);
            $this->assertEqualsWithDelta(-7.231, (float) $geomInfo->lat, 0.0001);
            $this->assertEqualsWithDelta(113.54, (float) $geomInfo->lng, 0.0001);
        }

        // Update
        $this->put('/admin/lokasi/'.$lokasi->id, [
            'nama_lokasi' => '[DEMO] Titik Uji Spasial Updated',
            'kategori_id' => $kategori->id,
            'deskripsi' => 'Deskripsi diperbarui.',
            'alamat' => 'Pantai Jumiang Pamekasan',
            'latitude' => -7.2320000,
            'longitude' => 113.5410000,
            'status_publikasi' => 'draft',
        ])->assertRedirect('/admin/lokasi');

        $lokasi->refresh();
        $this->assertEquals('[DEMO] Titik Uji Spasial Updated', $lokasi->nama_lokasi);
        $this->assertEquals('draft', $lokasi->status_publikasi);

        // Delete
        $this->delete('/admin/lokasi/'.$lokasi->id)->assertRedirect('/admin/lokasi');
        $this->assertDatabaseMissing('lokasi', ['id' => $lokasi->id]);
    }

    public function test_crud_kategori_fasilitas_umkm_berita_and_users(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $lokasi = Lokasi::firstOrFail();
        $this->actingAs($admin);

        // Kategori CRUD & delete restriction when used
        $usedKat = $lokasi->kategori;
        $this->delete('/admin/kategori/'.$usedKat->id)->assertSessionHas('error');

        $this->post('/admin/kategori', [
            'nama_kategori' => 'Kategori Uji',
            'ikon' => 'bi-star',
            'warna' => '#0f766e',
            'deskripsi' => 'Deskripsi kategori uji',
        ])->assertRedirect('/admin/kategori');

        $katUji = Kategori::where('nama_kategori', 'Kategori Uji')->firstOrFail();
        $this->put('/admin/kategori/'.$katUji->id, [
            'nama_kategori' => 'Kategori Uji Edit',
            'ikon' => 'bi-heart',
            'warna' => '#0369a1',
            'deskripsi' => 'Updated',
        ])->assertRedirect('/admin/kategori');
        $this->delete('/admin/kategori/'.$katUji->id)->assertSessionHas('success');

        // Fasilitas CRUD
        $this->post('/admin/fasilitas', [
            'lokasi_id' => $lokasi->id,
            'nama_fasilitas' => '[DEMO] Pos Kesehatan Uji',
            'jenis_fasilitas' => 'Fasilitas Umum',
            'kondisi' => 'baik',
            'status_publikasi' => 'published',
            'deskripsi' => 'Fasilitas P3K pantai',
        ])->assertRedirect('/admin/fasilitas');
        $fas = Fasilitas::where('nama_fasilitas', '[DEMO] Pos Kesehatan Uji')->firstOrFail();
        $this->put('/admin/fasilitas/'.$fas->id, [
            'lokasi_id' => $lokasi->id,
            'nama_fasilitas' => '[DEMO] Pos Kesehatan Edit',
            'jenis_fasilitas' => 'Fasilitas Umum',
            'kondisi' => 'cukup',
            'status_publikasi' => 'published',
            'deskripsi' => 'Diperbarui',
        ])->assertRedirect('/admin/fasilitas');
        $this->delete('/admin/fasilitas/'.$fas->id)->assertSessionHas('success');

        // UMKM CRUD
        $this->post('/admin/umkm', [
            'lokasi_id' => $lokasi->id,
            'nama_usaha' => '[DEMO] Warung Uji Bahari',
            'jenis_usaha' => 'Kuliner',
            'nama_pemilik' => 'Pak Uji',
            'status_publikasi' => 'published',
            'deskripsi' => 'Menu laut segar',
            'nomor_telepon' => '08123456789',
            'is_rekomendasi' => '1',
        ])->assertRedirect('/admin/umkm');
        $umkm = Umkm::where('nama_usaha', '[DEMO] Warung Uji Bahari')->firstOrFail();
        $this->put('/admin/umkm/'.$umkm->id, [
            'lokasi_id' => $lokasi->id,
            'nama_usaha' => '[DEMO] Warung Uji Edit',
            'jenis_usaha' => 'Oleh-Oleh',
            'nama_pemilik' => 'Bu Uji',
            'status_publikasi' => 'published',
        ])->assertRedirect('/admin/umkm');
        $this->delete('/admin/umkm/'.$umkm->id)->assertSessionHas('success');

        // Berita CRUD
        $this->post('/admin/berita', [
            'judul' => '[DEMO] Berita Uji Pantai Jumiang',
            'isi' => 'Konten berita uji coba sistem.',
            'tanggal_publikasi' => now()->toDateString(),
            'status_publikasi' => 'published',
        ])->assertRedirect('/admin/berita');
        $berita = Berita::where('judul', '[DEMO] Berita Uji Pantai Jumiang')->firstOrFail();
        $this->put('/admin/berita/'.$berita->id, [
            'judul' => '[DEMO] Berita Uji Edit',
            'isi' => 'Konten diperbarui.',
            'tanggal_publikasi' => now()->toDateString(),
            'status_publikasi' => 'draft',
        ])->assertRedirect('/admin/berita');
        $this->delete('/admin/berita/'.$berita->id)->assertSessionHas('success');

        // User CRUD
        $this->post('/admin/users', [
            'name' => 'Pengelola Baru Uji',
            'username' => 'uji_pengelola',
            'email' => 'uji.pengelola@jumianggis.demo',
            'password' => 'PasswordUji123!',
            'password_confirmation' => 'PasswordUji123!',
            'role' => User::ROLE_PENGELOLA,
            'is_active' => '1',
        ])->assertRedirect('/admin/users');
        $newUser = User::where('email', 'uji.pengelola@jumianggis.demo')->firstOrFail();
        $this->assertTrue(Hash::check('PasswordUji123!', $newUser->password));
        $this->delete('/admin/users/'.$newUser->id)->assertSessionHas('success');
    }

    public function test_admin_create_edit_views_and_validation_work(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $lokasi = Lokasi::firstOrFail();
        $kategori = Kategori::firstOrFail();
        $fasilitas = Fasilitas::firstOrFail();
        $umkm = Umkm::firstOrFail();
        $berita = Berita::firstOrFail();

        $this->actingAs($admin);

        $this->get('/admin/lokasi/create')->assertStatus(200)->assertSee('pickerMap');
        $this->get('/admin/lokasi/'.$lokasi->id.'/edit')->assertStatus(200)->assertSee($lokasi->nama_lokasi);
        $this->get('/admin/kategori/create')->assertStatus(200);
        $this->get('/admin/kategori/'.$kategori->id.'/edit')->assertStatus(200);
        $this->get('/admin/fasilitas/create')->assertStatus(200);
        $this->get('/admin/fasilitas/'.$fasilitas->id.'/edit')->assertStatus(200);
        $this->get('/admin/umkm/create')->assertStatus(200);
        $this->get('/admin/umkm/'.$umkm->id.'/edit')->assertStatus(200);
        $this->get('/admin/berita/create')->assertStatus(200);
        $this->get('/admin/berita/'.$berita->id.'/edit')->assertStatus(200);
        $this->get('/admin/users/create')->assertStatus(200);
        $this->get('/admin/users/'.$admin->id.'/edit')->assertStatus(200);

        // Validation check: invalid latitude/longitude rejected
        $this->post('/admin/lokasi', [
            'nama_lokasi' => 'Invalid Coords',
            'kategori_id' => $kategori->id,
            'deskripsi' => 'Test',
            'alamat' => 'Test',
            'latitude' => 120,
            'longitude' => 250,
            'status_publikasi' => 'published',
        ])->assertSessionHasErrors(['latitude', 'longitude']);
    }
}
