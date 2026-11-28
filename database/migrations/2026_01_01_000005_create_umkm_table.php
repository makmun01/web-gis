<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('umkm', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lokasi_id')
                ->constrained('lokasi')
                ->cascadeOnDelete();
            $table->string('nama_usaha', 180)->index();
            $table->string('jenis_usaha', 100)->index();
            $table->string('nama_pemilik', 140);
            $table->text('deskripsi')->nullable();
            $table->string('nomor_telepon', 30)->nullable();
            $table->string('foto_produk')->nullable();
            $table->boolean('is_rekomendasi')->default(false)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('umkm');
    }
};
