<?php

namespace App\Models;

use App\Models\JadwalPiket;
use App\Models\KehadiranSiswa;
use App\Models\Siswa;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DetailJadwal extends Model
{
    protected $table = 'detail_jadwal';

    protected $fillable = ['jadwal_id', 'siswa_id', 'status_penugasan'];

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(JadwalPiket::class, 'jadwal_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function attendance(): HasOne
    {
        return $this->hasOne(KehadiranSiswa::class, 'detail_jadwal_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(KehadiranSiswa::class, 'detail_jadwal_id');
    }
}
