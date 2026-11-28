<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fasilitas', function (Blueprint $table) {
            $table->string('jenis_fasilitas', 100)->default('Fasilitas Umum')->index()->after('nama_fasilitas');
            $table->string('status_publikasi', 20)->default('published')->index()->after('foto');
        });

        Schema::table('umkm', function (Blueprint $table) {
            $table->string('status_publikasi', 20)->default('published')->index()->after('foto_produk');
        });

        Schema::table('berita', function (Blueprint $table) {
            $table->string('nama_penulis', 140)->nullable()->after('user_id');
        });
    }

    public function down(): void
    {
        Schema::table('fasilitas', function (Blueprint $table) {
            $table->dropIndex(['jenis_fasilitas']);
            $table->dropIndex(['status_publikasi']);
            $table->dropColumn(['jenis_fasilitas', 'status_publikasi']);
        });

        Schema::table('umkm', function (Blueprint $table) {
            $table->dropIndex(['status_publikasi']);
            $table->dropColumn('status_publikasi');
        });

        Schema::table('berita', function (Blueprint $table) {
            $table->dropColumn('nama_penulis');
        });
    }
};
