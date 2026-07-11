<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // NOTE: users table itself is created by Laravel's default
    // 0001_01_01_000000_create_users_table migration.
    // This migration adds the 'role' column needed for PSB (Admin PSB,
    // Calon Siswa, Panitia Verifikator).
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'calon_siswa', 'panitia'])
                ->default('calon_siswa')
                ->after('email');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
