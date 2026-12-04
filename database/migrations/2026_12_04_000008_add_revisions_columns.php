<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('hari_piket', 20)->nullable()->after('role');
            $table->string('rombel', 40)->nullable()->after('hari_piket');
        });

        Schema::table('token_akses', function (Blueprint $table): void {
            $table->string('rombel', 40)->nullable()->after('minggu_ke');
        });

        Schema::table('siswa', function (Blueprint $table): void {
            $table->string('rayon', 30)->nullable()->after('rombel');
        });
    }

    public function down(): void
    {
        Schema::table('siswa', function (Blueprint $table): void {
            $table->dropColumn('rayon');
        });

        Schema::table('token_akses', function (Blueprint $table): void {
            $table->dropColumn('rombel');
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['hari_piket', 'rombel']);
        });
    }
};
