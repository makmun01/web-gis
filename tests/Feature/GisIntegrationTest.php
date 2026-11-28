<?php

namespace Tests\Feature;

use App\Models\Fasilitas;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class GisIntegrationTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        if (User::count() === 0) {
            $this->seed();
        }
    }

    public function test_peta_page_loads_with_leaflet_markercluster_filters_and_attribution(): void
    {
        $this->get('/peta')
            ->assertStatus(200)
            ->assertSee('Peta GIS Wisata Bahari Pantai Jumiang')
            ->assertSee('leaflet.markercluster')
            ->assertSee('OpenStreetMap')
            ->assertSee('selectedLocationPanel')
            ->assertSee('toggleLayerFasilitas')
            ->assertSee('toggleLayerUmkm')
            ->assertSee('btnClearFilter')
            ->assertSee('btnFitAll');
    }

    public function test_structured_geojson_endpoints_return_valid_coordinates_in_lon_lat_order(): void
    {
        $lokasi = Lokasi::published()->hasValidCoordinates()->firstOrFail();

        $lokasiRes = $this->getJson('/api/peta/lokasi')
            ->assertStatus(200)
            ->assertJsonPath('type', 'FeatureCollection');

        $feature = collect($lokasiRes->json('features'))->firstWhere('properties.id', $lokasi->id);
        $this->assertNotNull($feature);
        $this->assertSame('Point', $feature['geometry']['type']);
        // RFC 7946 GeoJSON coordinate order: [longitude, latitude]
        $this->assertEqualsWithDelta((float) $lokasi->longitude, (float) $feature['geometry']['coordinates'][0], 0.00001);
        $this->assertEqualsWithDelta((float) $lokasi->latitude, (float) $feature['geometry']['coordinates'][1], 0.00001);

        $fasilitasRes = $this->getJson('/api/peta/fasilitas')
            ->assertStatus(200)
            ->assertJsonPath('type', 'FeatureCollection');
        $this->assertNotEmpty($fasilitasRes->json('features'));

        $umkmRes = $this->getJson('/api/peta/umkm')
            ->assertStatus(200)
            ->assertJsonPath('type', 'FeatureCollection');
        $this->assertNotEmpty($umkmRes->json('features'));

        $combinedRes = $this->getJson('/api/peta/geojson?layers=lokasi,fasilitas,umkm')
            ->assertStatus(200)
            ->assertJsonPath('type', 'FeatureCollection')
            ->assertJsonPath('meta.srid', 4326);
        $this->assertGreaterThan(0, $combinedRes->json('meta.total_features'));
    }

    public function test_multi_category_combination_filter_and_search_work(): void
    {
        $katWisata = Kategori::where('slug', 'wisata')->firstOrFail();
        $katParkir = Kategori::where('slug', 'parkir')->firstOrFail();

        $res = $this->getJson('/api/peta/lokasi?kategori='.$katWisata->id.','.$katParkir->id)
            ->assertStatus(200);

        $returnedKategoriIds = collect($res->json('features'))
            ->pluck('properties.kategori_id')
            ->unique()
            ->values()
            ->all();

        $this->assertContains($katWisata->id, $returnedKategoriIds);
        $this->assertContains($katParkir->id, $returnedKategoriIds);
        foreach ($returnedKategoriIds as $kid) {
            $this->assertContains($kid, [$katWisata->id, $katParkir->id]);
        }

        $searchRes = $this->getJson('/api/peta/lokasi?q=Parkir')->assertStatus(200);
        $this->assertNotEmpty($searchRes->json('features'));
        $this->assertStringContainsString('Parkir', $searchRes->json('features.0.properties.nama_lokasi'));
    }

    public function test_locations_without_valid_coordinates_and_draft_items_are_excluded_from_public_map_and_flagged_in_dashboard(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $kategori = Kategori::firstOrFail();

        // Create a published location and nullify its PostGIS geometry / set 0,0 to simulate missing survey coordinates
        $invalidLokasi = Lokasi::create([
            'kategori_id' => $kategori->id,
            'user_id' => $admin->id,
            'nama_lokasi' => '[DEMO] Lokasi Belum Survei Koordinat',
            'deskripsi' => 'Belum diukur koordinatnya.',
            'alamat' => 'Desa Tanjung',
            'latitude' => 0,
            'longitude' => 0,
            'status_publikasi' => 'published',
        ]);

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('UPDATE lokasi SET koordinat = NULL WHERE id = ?', [$invalidLokasi->id]);
        }

        // Draft fasilitas and UMKM on a valid location
        $validLokasi = Lokasi::published()->hasValidCoordinates()->firstOrFail();
        $draftFasilitas = Fasilitas::create([
            'lokasi_id' => $validLokasi->id,
            'nama_fasilitas' => '[DEMO] Fasilitas Draft Tersembunyi',
            'jenis_fasilitas' => 'Gazebo',
            'kondisi' => 'baik',
            'status_publikasi' => 'draft',
        ]);
        $draftUmkm = Umkm::create([
            'lokasi_id' => $validLokasi->id,
            'nama_usaha' => '[DEMO] UMKM Draft Tersembunyi',
            'jenis_usaha' => 'Kuliner',
            'nama_pemilik' => 'Pemilik Draft',
            'status_publikasi' => 'draft',
        ]);

        $lokasiNames = collect($this->getJson('/api/peta/lokasi')->json('features'))->pluck('properties.nama_lokasi');
        $this->assertFalse($lokasiNames->contains($invalidLokasi->nama_lokasi));

        $fasilitasNames = collect($this->getJson('/api/peta/fasilitas')->json('features'))->pluck('properties.nama_lokasi');
        $this->assertFalse($fasilitasNames->contains($draftFasilitas->nama_fasilitas));

        $umkmNames = collect($this->getJson('/api/peta/umkm')->json('features'))->pluck('properties.nama_lokasi');
        $this->assertFalse($umkmNames->contains($draftUmkm->nama_usaha));

        // Admin dashboard flags invalid-coordinate location for review
        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertStatus(200)
            ->assertSee('Belum Valid')
            ->assertSee($invalidLokasi->nama_lokasi);
    }
}
