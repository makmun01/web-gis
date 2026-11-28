<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class DeploymentReadinessTest extends TestCase
{
    use DatabaseTransactions;

    public function test_production_env_example_and_deployment_assets_exist(): void
    {
        $this->assertFileExists(base_path('.env.production.example'));
        $this->assertFileExists(base_path('scripts/deploy-production.sh'));
        $this->assertFileExists(base_path('deploy/nginx-jumiang-gis.conf'));
        $this->assertFileExists(base_path('DEPLOYMENT_GUIDE.md'));
        $this->assertFileExists(base_path('DEPLOYMENT_REPORT.md'));

        $prodExample = File::get(base_path('.env.production.example'));
        $this->assertStringContainsString('APP_ENV=production', $prodExample);
        $this->assertStringContainsString('APP_DEBUG=false', $prodExample);
        $this->assertStringContainsString('SESSION_SECURE_COOKIE=true', $prodExample);
        $this->assertStringContainsString('DB_CONNECTION=pgsql', $prodExample);
    }

    public function test_jumiang_backup_command_exports_spatial_and_domain_data(): void
    {
        $tempDir = storage_path('app/test-backups');
        File::deleteDirectory($tempDir);

        $exitCode = Artisan::call('jumiang:backup', ['--path' => $tempDir]);
        $this->assertSame(0, $exitCode);

        $files = File::files($tempDir);
        $this->assertCount(1, $files);

        $data = json_decode(File::get($files[0]->getPathname()), true);
        $this->assertArrayHasKey('tables', $data);
        $this->assertArrayHasKey('lokasi', $data['tables']);
        $this->assertArrayHasKey('kategori', $data['tables']);
        $this->assertArrayHasKey('fasilitas', $data['tables']);
        $this->assertArrayHasKey('umkm', $data['tables']);
        $this->assertArrayHasKey('berita', $data['tables']);
        $this->assertArrayHasKey('profil_wisata', $data['tables']);

        File::deleteDirectory($tempDir);
    }
}
