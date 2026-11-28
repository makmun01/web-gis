<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityAndQaTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        if (User::count() === 0) {
            $this->seed();
        }
    }

    public function test_sql_injection_payloads_are_neutralized_across_search_and_login(): void
    {
        $sqli = "' OR '1'='1'; DROP TABLE lokasi; --";

        $this->post('/admin/login', [
            'login' => $sqli,
            'password' => $sqli,
        ])->assertSessionHas('error');

        $this->assertGuest();

        $this->get('/destinasi?q='.urlencode($sqli))->assertStatus(200);
        $this->get('/fasilitas?q='.urlencode($sqli))->assertStatus(200);
        $this->get('/umkm?q='.urlencode($sqli))->assertStatus(200);
        $this->get('/berita?q='.urlencode($sqli))->assertStatus(200);
        $this->getJson('/api/peta/lokasi?q='.urlencode($sqli))
            ->assertStatus(200)
            ->assertJsonCount(0, 'features');

        // Confirm table still exists and data is intact
        $this->assertGreaterThan(0, Lokasi::count());
    }

    public function test_xss_payloads_are_escaped_in_public_and_admin_views(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $kategori = Kategori::firstOrFail();
        $xss = '<script>window.__xss=1;</script>';

        $this->actingAs($admin)->post('/admin/lokasi', [
            'nama_lokasi' => 'Lokasi '.$xss,
            'kategori_id' => $kategori->id,
            'deskripsi' => 'Deskripsi '.$xss,
            'alamat' => 'Alamat '.$xss,
            'latitude' => -7.2305,
            'longitude' => 113.5392,
            'status_publikasi' => 'published',
        ])->assertRedirect('/admin/lokasi');

        $lokasi = Lokasi::where('nama_lokasi', 'Lokasi '.$xss)->firstOrFail();

        $publicRes = $this->get('/destinasi/'.$lokasi->id)->assertStatus(200);
        $publicRes->assertDontSee($xss, false);
        $publicRes->assertSee('&lt;script&gt;', false);

        $adminRes = $this->actingAs($admin)->get('/admin/lokasi/'.$lokasi->id)->assertStatus(200);
        $adminRes->assertDontSee($xss, false);
    }

    public function test_file_upload_security_rejects_disallowed_extensions_and_oversized_files(): void
    {
        Storage::fake('public');
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $kategori = Kategori::firstOrFail();

        // Reject PHP/executable/SVG masquerade
        $this->actingAs($admin)
            ->post('/admin/lokasi', [
                'nama_lokasi' => 'Upload Reject Test',
                'kategori_id' => $kategori->id,
                'deskripsi' => 'Test',
                'alamat' => 'Test',
                'latitude' => -7.2305,
                'longitude' => 113.5392,
                'status_publikasi' => 'published',
                'foto' => UploadedFile::fake()->create('shell.php', 10, 'application/x-php'),
            ])
            ->assertSessionHasErrors('foto');

        // Reject oversized > 2MB image
        $this->actingAs($admin)
            ->post('/admin/lokasi', [
                'nama_lokasi' => 'Upload Oversize Test',
                'kategori_id' => $kategori->id,
                'deskripsi' => 'Test',
                'alamat' => 'Test',
                'latitude' => -7.2305,
                'longitude' => 113.5392,
                'status_publikasi' => 'published',
                'foto' => UploadedFile::fake()->image('huge.jpg')->size(3000),
            ])
            ->assertSessionHasErrors('foto');
    }

    public function test_passwords_are_hashed_and_hidden_from_serialization_and_html(): void
    {
        $users = User::all();
        foreach ($users as $user) {
            $this->assertTrue(Hash::info($user->password)['algoName'] !== 'unknown');
            $array = $user->toArray();
            $this->assertArrayNotHasKey('password', $array);
            $this->assertArrayNotHasKey('remember_token', $array);
        }

        $loginHtml = $this->get('/admin/login')->assertStatus(200)->getContent();
        $this->assertStringNotContainsString('AdminJumiang123!', $loginHtml);
        $this->assertStringNotContainsString('PengelolaJumiang123!', $loginHtml);
    }

    public function test_postgis_geometry_consistency_with_latitude_longitude_and_geojson(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            $this->markTestSkipped('PostGIS consistency test requires pgsql connection.');
        }

        $lokasis = Lokasi::published()->hasValidCoordinates()->get();
        $this->assertNotEmpty($lokasis);

        $geo = $this->getJson('/api/peta/lokasi')->assertStatus(200);
        $features = collect($geo->json('features'))->keyBy('properties.id');

        foreach ($lokasis as $lokasi) {
            $row = DB::selectOne(
                'SELECT ST_SRID(koordinat) AS srid, ST_Y(koordinat) AS lat, ST_X(koordinat) AS lng FROM lokasi WHERE id = ?',
                [$lokasi->id]
            );
            $this->assertSame(4326, (int) $row->srid);
            $this->assertEqualsWithDelta((float) $lokasi->latitude, (float) $row->lat, 0.000001);
            $this->assertEqualsWithDelta((float) $lokasi->longitude, (float) $row->lng, 0.000001);

            $feature = $features->get($lokasi->id);
            $this->assertNotNull($feature);
            $this->assertEqualsWithDelta((float) $lokasi->longitude, (float) $feature['geometry']['coordinates'][0], 0.000001);
            $this->assertEqualsWithDelta((float) $lokasi->latitude, (float) $feature['geometry']['coordinates'][1], 0.000001);
        }
    }
}
