<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profil_wisata', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 200);
            $table->string('subjudul', 255)->nullable();
            $table->text('sejarah');
            $table->text('gambaran_umum');
            $table->text('daya_tarik');
            $table->text('potensi_ekonomi');
            $table->text('potensi_umkm');
            $table->text('informasi_geografis');
            $table->string('foto_kawasan')->nullable();
            $table->string('kontak_pengelola', 100)->nullable();
            $table->string('email_pengelola', 120)->nullable();
            $table->string('alamat_sekretariat', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profil_wisata');
    }
};
