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
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DashboardAndLokasiTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        if (User::count() === 0) {
            $this->seed();
        }
    }

    public function test_admin_dashboard_displays_live_db_stats_charts_minimap_and_activities(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200)
            ->assertSee('Dashboard Administrator')
            ->assertSee('Total Lokasi Wisata')
            ->assertSee('Total Fasilitas')
            ->assertSee('Total UMKM')
            ->assertSee('Total Berita')
            ->assertSee('chartKategori')
            ->assertSee('chartUmkmJenis')
            ->assertSee('chartFasilitas')
            ->assertSee('chartAktivitasWaktu')
            ->assertSee('adminMiniMap')
            ->assertSee('Aktivitas Data Terbaru')
            ->assertSee('Manajemen Pengguna')
            ->assertSee('Profil Saya')
            ->assertViewHas('totals', function ($totals) {
                return $totals['lokasi'] === Lokasi::count()
                    && $totals['fasilitas'] === Fasilitas::count()
                    && $totals['umkm'] === Umkm::count()
                    && $totals['berita'] === Berita::count();
            });
    }

    public function test_pengelola_dashboard_displays_restricted_view_and_profile_works_without_role_escalation(): void
    {
        $pengelola = User::where('role', User::ROLE_PENGELOLA)->firstOrFail();

        $response = $this->actingAs($pengelola)->get('/admin/dashboard');

        $response->assertStatus(200)
            ->assertSee('Dashboard Pengelola Wisata')
            ->assertSee('Lokasi Dikelola')
            ->assertSee('Ringkasan Kondisi Fasilitas')
            ->assertSee('pengelolaMiniMap')
            ->assertDontSee('Manajemen Pengguna')
            ->assertDontSee('Kategori Lokasi');

        $this->actingAs($pengelola)
            ->get('/admin/profil')
            ->assertStatus(200)
            ->assertSee($pengelola->username);

        $this->actingAs($pengelola)
            ->put('/admin/profil', [
                'name' => 'Pengelola Diperbarui',
                'username' => $pengelola->username,
                'email' => $pengelola->email,
                'role' => User::ROLE_ADMIN, // Must be ignored
            ])
            ->assertRedirect('/admin/profil');

        $pengelola->refresh();
        $this->assertSame('Pengelola Diperbarui', $pengelola->name);
        $this->assertSame(User::ROLE_PENGELOLA, $pengelola->role);
    }

    public function test_admin_lokasi_detail_page_and_filters_work(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $lokasi = Lokasi::with('kategori')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin/lokasi?q='.urlencode('Gardu'))
            ->assertStatus(200)
            ->assertSee('Gardu Pandang');

        $this->actingAs($admin)
            ->get('/admin/lokasi?kategori='.$lokasi->kategori_id.'&status=published')
            ->assertStatus(200)
            ->assertSee($lokasi->nama_lokasi);

        $this->actingAs($admin)
            ->get('/admin/lokasi/'.$lokasi->id)
            ->assertStatus(200)
            ->assertSee($lokasi->nama_lokasi)
            ->assertSee('adminDetailMap')
            ->assertSee('SRID');
    }

    public function test_lokasi_validation_rejects_invalid_photo_and_out_of_range_coordinates(): void
    {
        Storage::fake('public');
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $kategori = Kategori::firstOrFail();

        $this->actingAs($admin)
            ->post('/admin/lokasi', [
                'nama_lokasi' => 'Uji Validasi Foto & Koordinat',
                'kategori_id' => $kategori->id,
                'deskripsi' => 'Deskripsi uji.',
                'alamat' => 'Pamekasan',
                'latitude' => 95,
                'longitude' => -200,
                'status_publikasi' => 'published',
                'foto' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors(['latitude', 'longitude', 'foto']);
    }

    public function test_wisatawan_only_sees_published_lokasi(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $kategori = Kategori::firstOrFail();

        $draftLokasi = Lokasi::create([
            'kategori_id' => $kategori->id,
            'user_id' => $admin->id,
            'nama_lokasi' => '[DEMO] Lokasi Draft Rahasia',
            'deskripsi' => 'Draft belum dipublikasikan.',
            'alamat' => 'Desa Tanjung',
            'latitude' => -7.2305,
            'longitude' => 113.5391,
            'status_publikasi' => 'draft',
        ]);

        $this->get('/lokasi')->assertStatus(200)->assertDontSee($draftLokasi->nama_lokasi);
        $this->get('/lokasi/'.$draftLokasi->id)->assertStatus(404);

        $geo = $this->getJson('/api/lokasi/geojson')->assertStatus(200);
        $names = collect($geo->json('features'))->pluck('properties.nama_lokasi');
        $this->assertFalse($names->contains($draftLokasi->nama_lokasi));

        if (DB::getDriverName() === 'pgsql') {
            $srid = DB::selectOne('SELECT ST_SRID(koordinat) AS srid FROM lokasi WHERE id = ?', [$draftLokasi->id])->srid;
            $this->assertSame(4326, (int) $srid);
        }
    }
}
