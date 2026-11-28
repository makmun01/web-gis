<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lokasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')
                ->constrained('kategori')
                ->restrictOnDelete();
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->string('nama_lokasi', 180)->index();
            $table->string('slug', 200)->unique();
            $table->text('deskripsi');
            $table->string('alamat', 255);
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->string('foto')->nullable();
            $table->string('status_publikasi', 20)->default('published')->index();
            $table->boolean('is_unggulan')->default(false)->index();
            $table->timestamps();

            $table->index(['kategori_id', 'status_publikasi']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE lokasi ADD COLUMN koordinat geometry(Point, 4326)');
            DB::statement('CREATE INDEX lokasi_koordinat_gist_idx ON lokasi USING GIST (koordinat)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('lokasi');
    }
};
