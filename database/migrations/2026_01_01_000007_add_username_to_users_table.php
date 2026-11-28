<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 60)->nullable()->unique()->after('name');
        });

        $users = DB::table('users')->whereNull('username')->get(['id', 'email']);
        foreach ($users as $user) {
            $base = preg_replace('/[^a-z0-9_]/i', '_', strstr($user->email, '@', true) ?: 'user_'.$user->id);
            $candidate = strtolower($base);
            if (DB::table('users')->where('username', $candidate)->exists()) {
                $candidate .= '_'.$user->id;
            }
            DB::table('users')->where('id', $user->id)->update(['username' => $candidate]);
        }

        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 60)->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn('username');
        });
    }
};
