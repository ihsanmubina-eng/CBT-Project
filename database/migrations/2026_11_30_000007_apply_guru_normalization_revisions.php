<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Terapkan normalisasi database sesuai arahan pembimbing (Pak Atjep Rahmat):
     * 1. Hapus nama_regu dari jadwal_piket (relasi regu diambil via regu_id -> master_regu.id).
     * 2. Hapus toilet_id dari histori_pengerjaan (lokasi toilet transitif via jadwal_id -> toilet_id).
     * 3. Hapus status_kehadiran dari histori_pengerjaan (evaluasi toilet murni kebersihan fisik).
     * 4. Hubungkan kehadiran_siswa ke detail_jadwal_id (bukan siswa_id global).
     */
    public function up(): void
    {
        // 1. Backfill regu_id pada baris lama jadwal_piket jika masih null
        DB::statement("UPDATE jadwal_piket SET regu_id = 1 WHERE regu_id IS NULL AND (nama_regu = 1 OR nama_regu IS NULL)");
        DB::statement("UPDATE jadwal_piket SET regu_id = 2 WHERE regu_id IS NULL AND nama_regu = 2");

        // 2. Revisi 1: Hapus kolom nama_regu dari jadwal_piket
        Schema::table('jadwal_piket', function (Blueprint $table): void {
            $table->dropIndex('jadwal_piket_status_jadwal_hari_minggu_ke_nama_regu_index');
            $table->dropColumn('nama_regu');
            $table->index(['status_jadwal', 'hari', 'minggu_ke', 'regu_id']);
        });

        // 3. Revisi 2: Hapus toilet_id & status_kehadiran dari histori_pengerjaan
        Schema::table('histori_pengerjaan', function (Blueprint $table): void {
            $table->dropForeign(['toilet_id']);
            $table->dropColumn(['toilet_id', 'status_kehadiran']);
        });

        // 4. Revisi 3: Hubungkan kehadiran_siswa ke detail_jadwal_id
        Schema::table('kehadiran_siswa', function (Blueprint $table): void {
            $table->dropForeign(['siswa_id']);
            $table->dropUnique('kehadiran_siswa_tanggal_siswa_id_unique');
            $table->dropColumn('siswa_id');
            $table->foreignId('detail_jadwal_id')->after('tanggal')->constrained('detail_jadwal')->cascadeOnDelete();
            $table->unique(['tanggal', 'detail_jadwal_id']);
        });
    }

    public function down(): void
    {
        Schema::table('kehadiran_siswa', function (Blueprint $table): void {
            $table->dropForeign(['detail_jadwal_id']);
            $table->dropUnique(['tanggal', 'detail_jadwal_id']);
            $table->dropColumn('detail_jadwal_id');
            $table->foreignId('siswa_id')->after('tanggal')->constrained('siswa')->restrictOnDelete();
            $table->unique(['tanggal', 'siswa_id']);
        });

        Schema::table('histori_pengerjaan', function (Blueprint $table): void {
            $table->foreignId('toilet_id')->after('token_id')->constrained('master_toilet')->restrictOnDelete();
            $table->string('status_kehadiran', 20)->default('Hadir')->after('status_kebersihan');
        });

        Schema::table('jadwal_piket', function (Blueprint $table): void {
            $table->dropIndex(['status_jadwal', 'hari', 'minggu_ke', 'regu_id']);
            $table->unsignedTinyInteger('nama_regu')->default(1)->after('regu_id');
            $table->index(['status_jadwal', 'hari', 'minggu_ke', 'nama_regu']);
        });
    }
};
