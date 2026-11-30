<?php

namespace App\Models;

use App\Models\DetailJadwal;
use App\Models\Siswa;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KehadiranSiswa extends Model
{
    protected $table = 'kehadiran_siswa';

    protected $fillable = ['tanggal', 'detail_jadwal_id', 'status_kehadiran'];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public function detailJadwal(): BelongsTo
    {
        return $this->belongsTo(DetailJadwal::class, 'detail_jadwal_id');
    }

    /**
     * Akses data siswa langsung melalui relasi detail_jadwal
     */
    public function getStudentAttribute(): ?Siswa
    {
        return $this->detailJadwal?->student;
    }
}
