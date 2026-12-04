<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            if (! Schema::hasColumn('users', 'hari_piket')) {
                $table->string('hari_piket', 20)->nullable()->after('role');
            }
            if (! Schema::hasColumn('users', 'rombel')) {
                $table->string('rombel', 40)->nullable()->after('hari_piket');
            }
        });

        Schema::table('token_akses', function (Blueprint $table): void {
            if (! Schema::hasColumn('token_akses', 'rombel')) {
                $table->string('rombel', 40)->nullable()->after('minggu_ke');
            }
        });

        Schema::table('siswa', function (Blueprint $table): void {
            if (! Schema::hasColumn('siswa', 'rayon')) {
                $table->string('rayon', 30)->nullable()->after('rombel');
            }
        });
    }

    public function down(): void
    {
        Schema::table('siswa', function (Blueprint $table): void {
            if (Schema::hasColumn('siswa', 'rayon')) {
                $table->dropColumn('rayon');
            }
        });

        Schema::table('token_akses', function (Blueprint $table): void {
            if (Schema::hasColumn('token_akses', 'rombel')) {
                $table->dropColumn('rombel');
            }
        });

        Schema::table('users', function (Blueprint $table): void {
            $cols = array_filter(['hari_piket', 'rombel'], function ($col) {
                return Schema::hasColumn('users', $col);
            });
            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });
    }
};
