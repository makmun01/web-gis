<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\Fasilitas;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseFoundationTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        if (User::count() === 0) {
            $this->seed();
        }
    }

    public function test_postgresql_connection_and_postgis_extension_are_active(): void
    {
        $this->assertSame('pgsql', DB::getDriverName());
        $this->assertSame('jumiang_gis', DB::getDatabaseName());

        $postgisVersion = DB::selectOne('SELECT PostGIS_Version() AS version');
        $this->assertNotEmpty($postgisVersion->version ?? null);

        $geomCol = DB::selectOne(
            "SELECT type, srid FROM geometry_columns WHERE f_table_name = 'lokasi' AND f_geometry_column = 'koordinat'"
        );
        $this->assertNotNull($geomCol);
        $this->assertSame('POINT', strtoupper($geomCol->type));
        $this->assertSame(4326, (int) $geomCol->srid);
    }

    public function test_all_required_tables_and_indexes_exist(): void
    {
        foreach (['users', 'kategori', 'lokasi', 'fasilitas', 'umkm', 'berita'] as $table) {
            $this->assertTrue(Schema::hasTable($table), "Tabel {$table} harus tersedia.");
        }

        $gistIndex = DB::selectOne(
            "SELECT indexname FROM pg_indexes WHERE tablename = 'lokasi' AND indexname = 'lokasi_koordinat_gist_idx'"
        );
        $this->assertNotNull($gistIndex, 'Indeks spasial GIST pada lokasi.koordinat harus tersedia.');
    }

    public function test_seeder_populated_demo_accounts_categories_and_demo_locations(): void
    {
        $this->assertDatabaseHas('users', ['email' => 'admin@jumianggis.demo', 'role' => User::ROLE_ADMIN]);
        $this->assertDatabaseHas('users', ['email' => 'pengelola@jumianggis.demo', 'role' => User::ROLE_PENGELOLA]);

        $this->assertGreaterThanOrEqual(6, Kategori::count());
        $this->assertGreaterThanOrEqual(1, Lokasi::count());
        $this->assertGreaterThanOrEqual(1, Fasilitas::count());
        $this->assertGreaterThanOrEqual(1, Umkm::count());
        $this->assertGreaterThanOrEqual(1, Berita::count());

        $lokasiList = Lokasi::all();
        foreach ($lokasiList as $lokasi) {
            $this->assertStringContainsString('DEMO', $lokasi->nama_lokasi);
        }
    }

    public function test_all_eloquent_model_relationships_work_correctly(): void
    {
        $admin = User::where('email', 'admin@jumianggis.demo')->firstOrFail();
        $this->assertTrue($admin->lokasi()->exists());
        $this->assertTrue($admin->berita()->exists());

        $kategoriWisata = Kategori::where('slug', 'wisata')->firstOrFail();
        $this->assertTrue($kategoriWisata->lokasi()->exists());

        $lokasi = Lokasi::with(['kategori', 'user', 'fasilitas', 'umkm'])->firstOrFail();
        $this->assertInstanceOf(Kategori::class, $lokasi->kategori);
        $this->assertInstanceOf(User::class, $lokasi->user);

        $fasilitas = Fasilitas::with('lokasi')->firstOrFail();
        $this->assertInstanceOf(Lokasi::class, $fasilitas->lokasi);
        $this->assertTrue($fasilitas->lokasi->fasilitas->contains('id', $fasilitas->id));

        $umkm = Umkm::with('lokasi')->firstOrFail();
        $this->assertInstanceOf(Lokasi::class, $umkm->lokasi);
        $this->assertTrue($umkm->lokasi->umkm->contains('id', $umkm->id));

        $berita = Berita::with('penulis')->firstOrFail();
        $this->assertInstanceOf(User::class, $berita->penulis);
    }
}
