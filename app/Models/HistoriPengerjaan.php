<?php

namespace App\Models;

use App\Models\DetailJadwal;
use App\Models\JadwalPiket;
use App\Models\KehadiranSiswa;
use App\Models\MasterToilet;
use App\Models\Siswa;
use App\Models\TokenAkses;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistoriPengerjaan extends Model
{
    protected $table = 'histori_pengerjaan';

    protected $fillable = [
        'tanggal', 'jadwal_id', 'token_id', 'pelapor_id', 'status_kebersihan',
        'catatan', 'status_kunci', 'dikoreksi_oleh', 'alasan_koreksi', 'waktu_koreksi',
    ];

    protected function casts(): array
    {
        return ['tanggal' => 'date', 'waktu_koreksi' => 'datetime'];
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(JadwalPiket::class, 'jadwal_id');
    }

    public function token(): BelongsTo
    {
        return $this->belongsTo(TokenAkses::class, 'token_id');
    }

    /**
     * Akses lokasi toilet melalui relasi transitif jadwal_piket (Saran Pak Atjep: toilet_id di histori dihapus)
     */
    public function getToiletAttribute(): ?MasterToilet
    {
        return $this->schedule?->toilet;
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'pelapor_id');
    }

    public function correctedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dikoreksi_oleh');
    }

    /**
     * Ambil status kehadiran dari tabel kehadiran_siswa via detail_jadwal
     */
    public function getAttendanceAttribute(): ?KehadiranSiswa
    {
        if (! $this->jadwal_id || ! $this->pelapor_id) {
            return null;
        }

        $detail = DetailJadwal::where('jadwal_id', $this->jadwal_id)
            ->where('siswa_id', $this->pelapor_id)
            ->first();

        return $detail ? KehadiranSiswa::where('detail_jadwal_id', $detail->id)->whereDate('tanggal', $this->tanggal)->first() : null;
    }

    public function getStatusKehadiranAttribute(): string
    {
        return $this->attendance?->status_kehadiran ?? 'Hadir';
    }
}
