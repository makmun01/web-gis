<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class BackupDatabaseCommand extends Command
{
    protected $signature = 'jumiang:backup {--path= : Direktori tujuan penyimpanan backup}';

    protected $description = 'Membuat backup data spasial dan tabel utama JUMIANG GIS dalam format JSON';

    public function handle(): int
    {
        $backupDir = $this->option('path') ?: storage_path('app/backups');
        File::ensureDirectoryExists($backupDir);

        $timestamp = now()->format('Ymd_His');
        $filename = "jumiang_gis_backup_{$timestamp}.json";
        $fullPath = rtrim($backupDir, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR.$filename;

        $lokasiRows = DB::getDriverName() === 'pgsql'
            ? DB::select('SELECT *, ST_AsText(koordinat) AS koordinat_wkt, ST_SRID(koordinat) AS koordinat_srid FROM lokasi ORDER BY id')
            : DB::table('lokasi')->orderBy('id')->get()->all();

        $payload = [
            'app' => config('app.name'),
            'exported_at' => now()->toIso8601String(),
            'driver' => DB::getDriverName(),
            'database' => DB::getDatabaseName(),
            'tables' => [
                'users' => DB::table('users')->select('id', 'name', 'username', 'email', 'role', 'is_active', 'created_at', 'updated_at')->orderBy('id')->get()->all(),
                'kategori' => DB::table('kategori')->orderBy('id')->get()->all(),
                'lokasi' => $lokasiRows,
                'fasilitas' => DB::table('fasilitas')->orderBy('id')->get()->all(),
                'umkm' => DB::table('umkm')->orderBy('id')->get()->all(),
                'berita' => DB::table('berita')->orderBy('id')->get()->all(),
                'profil_wisata' => DB::table('profil_wisata')->orderBy('id')->get()->all(),
            ],
        ];

        File::put($fullPath, json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        $this->info("Backup berhasil disimpan ke: {$fullPath}");

        return self::SUCCESS;
    }
}
