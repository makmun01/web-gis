<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\Fasilitas;
use App\Models\Lokasi;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Tahap5ModulesTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        if (User::count() === 0) {
            $this->seed();
        }
    }

    public function test_fasilitas_crud_upload_search_filter_and_location_relation(): void
    {
        Storage::fake('public');
        $pengelola = User::where('role', User::ROLE_PENGELOLA)->firstOrFail();
        $lokasi = Lokasi::published()->firstOrFail();

        $this->actingAs($pengelola);

        // Create with image upload
        $this->post('/admin/fasilitas', [
            'lokasi_id' => $lokasi->id,
            'nama_fasilitas' => '[DEMO] Gazebo Pantai Utara',
            'jenis_fasilitas' => 'Gazebo',
            'kondisi' => 'baik',
            'status_publikasi' => 'published',
            'deskripsi' => 'Gazebo teduh untuk istirahat wisatawan.',
            'foto' => UploadedFile::fake()->image('gazebo.png', 400, 300),
        ])->assertRedirect('/admin/fasilitas');

        $fasilitas = Fasilitas::where('nama_fasilitas', '[DEMO] Gazebo Pantai Utara')->firstOrFail();
        $this->assertSame($lokasi->id, $fasilitas->lokasi->id);
        Storage::disk('public')->assertExists($fasilitas->foto);

        // Detail page & search/filter
        $this->get('/admin/fasilitas/'.$fasilitas->id)->assertStatus(200)->assertSee('Gazebo Pantai Utara');
        $this->get('/admin/fasilitas?q=Gazebo&kondisi=baik&status=published')->assertStatus(200)->assertSee('Gazebo Pantai Utara');

        // GeoJSON map reflects published fasilitas on related lokasi
        $geo = $this->getJson('/api/lokasi/geojson')->assertStatus(200);
        $feature = collect($geo->json('features'))->firstWhere('properties.id', $lokasi->id);
        $this->assertNotNull($feature);
        $this->assertTrue(collect($feature['properties']['fasilitas'])->pluck('nama_fasilitas')->contains($fasilitas->nama_fasilitas));

        // Update to draft -> hidden from public /fasilitas
        $this->put('/admin/fasilitas/'.$fasilitas->id, [
            'lokasi_id' => $lokasi->id,
            'nama_fasilitas' => '[DEMO] Gazebo Pantai Utara Draft',
            'jenis_fasilitas' => 'Gazebo',
            'kondisi' => 'perbaikan',
            'status_publikasi' => 'draft',
            'deskripsi' => 'Sedang diperbaiki.',
        ])->assertRedirect('/admin/fasilitas');

        $this->get('/fasilitas')->assertStatus(200)->assertDontSee('[DEMO] Gazebo Pantai Utara Draft');

        // Delete
        $this->delete('/admin/fasilitas/'.$fasilitas->id)->assertRedirect('/admin/fasilitas');
        $this->assertDatabaseMissing('fasilitas', ['id' => $fasilitas->id]);
    }

    public function test_umkm_crud_upload_search_filter_and_geojson_integration(): void
    {
        Storage::fake('public');
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $lokasi = Lokasi::published()->firstOrFail();

        $this->actingAs($admin);

        $this->post('/admin/umkm', [
            'lokasi_id' => $lokasi->id,
            'nama_usaha' => '[DEMO] Kedai Rujak Petis Jumiang',
            'jenis_usaha' => 'Kuliner',
            'nama_pemilik' => 'Ibu Sari',
            'nomor_telepon' => '081299998888',
            'status_publikasi' => 'published',
            'deskripsi' => 'Rujak petis khas Pamekasan.',
            'is_rekomendasi' => '1',
            'foto_produk' => UploadedFile::fake()->image('rujak.webp', 400, 300),
        ])->assertRedirect('/admin/umkm');

        $umkm = Umkm::where('nama_usaha', '[DEMO] Kedai Rujak Petis Jumiang')->firstOrFail();
        $this->assertSame($lokasi->id, $umkm->lokasi->id);
        Storage::disk('public')->assertExists($umkm->foto_produk);

        // Admin detail view includes mini map from lokasi coords
        $this->get('/admin/umkm/'.$umkm->id)->assertStatus(200)->assertSee('umkmMiniMap')->assertSee((string) $lokasi->latitude);
        $this->get('/admin/umkm?jenis=Kuliner&q=Rujak&status=published')->assertStatus(200)->assertSee('Kedai Rujak Petis Jumiang');

        // GeoJSON map includes UMKM on related lokasi
        $geo = $this->getJson('/api/lokasi/geojson')->assertStatus(200);
        $feature = collect($geo->json('features'))->firstWhere('properties.id', $lokasi->id);
        $this->assertTrue(collect($feature['properties']['umkm'])->pluck('nama_usaha')->contains($umkm->nama_usaha));

        // Update to draft -> hidden on public /umkm
        $this->put('/admin/umkm/'.$umkm->id, [
            'lokasi_id' => $lokasi->id,
            'nama_usaha' => '[DEMO] Kedai Rujak Petis Draft',
            'jenis_usaha' => 'Kuliner',
            'nama_pemilik' => 'Ibu Sari',
            'status_publikasi' => 'draft',
        ])->assertRedirect('/admin/umkm');

        $this->get('/umkm')->assertStatus(200)->assertDontSee('[DEMO] Kedai Rujak Petis Draft');

        $this->delete('/admin/umkm/'.$umkm->id)->assertRedirect('/admin/umkm');
        $this->assertDatabaseMissing('umkm', ['id' => $umkm->id]);
    }

    public function test_berita_crud_upload_slug_and_draft_visibility(): void
    {
        Storage::fake('public');
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $this->actingAs($admin);

        $this->post('/admin/berita', [
            'judul' => '[DEMO] Festival Bahari Pantai Jumiang',
            'slug' => 'demo-festival-bahari-pantai-jumiang',
            'nama_penulis' => 'Kontributor Wisata Pamekasan',
            'isi' => 'Informasi kegiatan wisata bahari Pantai Jumiang.',
            'tanggal_publikasi' => now()->toDateString(),
            'status_publikasi' => 'draft',
            'gambar' => UploadedFile::fake()->image('festival.jpg', 600, 400),
        ])->assertRedirect('/admin/berita');

        $berita = Berita::where('slug', 'demo-festival-bahari-pantai-jumiang')->firstOrFail();
        $this->assertSame($admin->id, $berita->user_id);
        $this->assertSame('Kontributor Wisata Pamekasan', $berita->nama_penulis);
        Storage::disk('public')->assertExists($berita->gambar);

        // Draft must NOT appear in public /berita or /berita/{id}
        $this->get('/berita')->assertStatus(200)->assertDontSee($berita->judul);
        $this->get('/berita/'.$berita->id)->assertStatus(404);

        // Publish -> visible publicly
        $this->put('/admin/berita/'.$berita->id, [
            'judul' => $berita->judul,
            'slug' => $berita->slug,
            'nama_penulis' => $berita->nama_penulis,
            'isi' => $berita->isi,
            'tanggal_publikasi' => now()->toDateString(),
            'status_publikasi' => 'published',
        ])->assertRedirect('/admin/berita');

        $this->get('/berita')->assertStatus(200)->assertSee($berita->judul);
        $this->get('/berita/'.$berita->id)->assertStatus(200)->assertSee('Kontributor Wisata Pamekasan');

        // Delete
        $this->delete('/admin/berita/'.$berita->id)->assertRedirect('/admin/berita');
        $this->assertDatabaseMissing('berita', ['id' => $berita->id]);
    }

    public function test_input_validation_and_role_restrictions_for_tahap5_modules(): void
    {
        Storage::fake('public');
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $pengelola = User::where('role', User::ROLE_PENGELOLA)->firstOrFail();

        // Validation failures as Admin
        $this->actingAs($admin)
            ->post('/admin/fasilitas', [
                'lokasi_id' => 999999,
                'nama_fasilitas' => '',
                'jenis_fasilitas' => '',
                'kondisi' => 'tidak_valid',
                'status_publikasi' => 'invalid',
                'foto' => UploadedFile::fake()->create('script.txt', 10, 'text/plain'),
            ])
            ->assertSessionHasErrors(['lokasi_id', 'nama_fasilitas', 'jenis_fasilitas', 'kondisi', 'status_publikasi', 'foto']);

        // Pengelola role enforcement
        $umkm = Umkm::firstOrFail();
        $this->actingAs($pengelola)->get('/admin/umkm')->assertStatus(200);
        $this->actingAs($pengelola)->get('/admin/umkm/'.$umkm->id)->assertStatus(200);
        $this->actingAs($pengelola)->get('/admin/umkm/create')->assertStatus(403);
        $this->actingAs($pengelola)->post('/admin/umkm', [])->assertStatus(403);
        $this->actingAs($pengelola)->get('/admin/berita')->assertStatus(403);
        $this->actingAs($pengelola)->post('/admin/berita', [])->assertStatus(403);
    }
}
