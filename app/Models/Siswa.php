<?php

namespace App\Models;

use App\Models\DetailJadwal;
use App\Models\HistoriPengerjaan;
use App\Models\JadwalPiket;
use App\Models\KehadiranSiswa;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Siswa extends Model
{
    public const RAYONS = [
        'Cia 1', 'Cia 2', 'Cia 3', 'Cia 4', 'Cia 5', 'Cia 6',
        'Cib 1', 'Cib 2', 'Cib 3', 'Cib 4',
        'Cic 1', 'Cic 2', 'Cic 3', 'Cic 4', 'Cic 5', 'Cic 6', 'Cic 7', 'Cic 8', 'Cic 9', 'Cic 10',
        'Cis 1', 'Cis 2', 'Cis 3', 'Cis 4', 'Cis 5', 'Cis 6', 'Cis 7',
        'Suk 1', 'Suk 2',
        'Taj 1', 'Taj 2', 'Taj 3', 'Taj 4', 'Taj 5', 'Taj 6',
        'Wik 1', 'Wik 2', 'Wik 3', 'Wik 4', 'Wik 5',
    ];

    protected $table = 'siswa';

    protected $fillable = ['nis', 'nama_lengkap', 'rombel', 'rayon', 'status_siswa', 'tanggal_mutasi', 'jenis_mutasi', 'catatan_mutasi'];

    protected function casts(): array
    {
        return ['tanggal_mutasi' => 'date'];
    }

    public function jadwal(): BelongsToMany
    {
        return $this->belongsToMany(JadwalPiket::class, 'detail_jadwal', 'siswa_id', 'jadwal_id')
            ->withPivot('status_penugasan')
            ->withTimestamps();
    }

    public function details(): HasMany
    {
        return $this->hasMany(DetailJadwal::class, 'siswa_id');
    }

    public function attendances(): HasManyThrough
    {
        return $this->hasManyThrough(KehadiranSiswa::class, DetailJadwal::class, 'siswa_id', 'detail_jadwal_id');
    }

    public function attendance(): HasManyThrough
    {
        return $this->attendances();
    }

    public function reports(): HasMany
    {
        return $this->hasMany(HistoriPengerjaan::class, 'pelapor_id');
    }

    public function ledTeams(): HasMany
    {
        return $this->hasMany(MasterRegu::class, 'ketua_siswa_id');
    }
}