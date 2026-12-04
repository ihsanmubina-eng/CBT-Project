# TUGAS KONVERSI ORM KE QUERY SQL MENTAH
**Proyek:** ResikKita — Sistem Monitoring Kebersihan Toilet & Jadwal Piket Sekolah  
**Nama:** Ihsan Mubina | **NIS:** 12510985 | **Rombel:** PPLG XI-3  

---

### Proses 1: ORM tanpa relasi
Menampilkan seluruh data gedung yang diurutkan berdasarkan nama gedung (`MasterGedung`).

**Kode ORM (`BuildingController.php`, method `index`)**
```php
$buildings = MasterGedung::orderBy('nama_gedung', 'asc')->get();
```

**Query SQL mentah**
```sql
SELECT id, nama_gedung, deskripsi, created_at, updated_at FROM master_gedung ORDER BY nama_gedung ASC;
```

**Implementasi di Laravel**
```php
$buildings = DB::select(
    'SELECT id, nama_gedung, deskripsi, created_at, updated_at
     FROM master_gedung
     ORDER BY nama_gedung ASC'
);
```

**Penjelasan:** `orderBy()` pada model mengambil satu tabel langsung tanpa `JOIN`, sama dengan `SELECT ... ORDER BY` pada SQL mentah.

---

### Proses 2: ORM relasi tunggal
Menampilkan toilet aktif beserta nama gedungnya (`MasterToilet` `belongsTo` `MasterGedung`).

**Kode ORM (`ToiletController.php`, method `index`)**
```php
$toilets = MasterToilet::with('building')->where('status_toilet', 'Aktif')->get();
```

**Query SQL mentah**
```sql
SELECT t.id, t.nama_toilet, t.lantai, g.nama_gedung FROM master_toilet t INNER JOIN master_gedung g ON g.id = t.gedung_id WHERE t.status_toilet = ? ORDER BY t.gedung_id ASC;
```

**Implementasi di Laravel**
```php
$toilets = DB::select(
    'SELECT t.id, t.nama_toilet, t.lantai, g.nama_gedung
     FROM master_toilet t
     INNER JOIN master_gedung g ON g.id = t.gedung_id
     WHERE t.status_toilet = ?
     ORDER BY t.gedung_id ASC',
    ['Aktif']
);
```

**Penjelasan:** `with('building')` menjalankan dua query terpisah; versi mentahnya menggabungkannya dengan `INNER JOIN` pada `gedung_id`.

---

### Proses 3: ORM relasi multi-tabel
Menampilkan jadwal piket aktif hari ini beserta regu, toilet, gedung, dan siswanya.

**Kode ORM (`PublicMonitoringController.php`, method `dashboard`)**
```php
$schedules = JadwalPiket::with(['toilet.building', 'team', 'details.student'])
    ->where('status_jadwal', 'Aktif')->where('hari', $hariIni)->where('minggu_ke', $mingguIni)->get();
```

**Query SQL mentah**
```sql
SELECT j.id, j.hari, j.minggu_ke, r.nama_regu, t.nama_toilet, g.nama_gedung, s.nama_lengkap, s.rombel FROM jadwal_piket j INNER JOIN master_toilet t ON t.id = j.toilet_id INNER JOIN master_gedung g ON g.id = t.gedung_id LEFT JOIN master_regu r ON r.id = j.regu_id LEFT JOIN detail_jadwal dj ON dj.jadwal_id = j.id LEFT JOIN siswa s ON s.id = dj.siswa_id WHERE j.status_jadwal = ? AND j.hari = ? AND j.minggu_ke = ?;
```

**Implementasi di Laravel**
```php
$schedules = DB::select(
    'SELECT j.id, j.hari, j.minggu_ke, r.nama_regu, t.nama_toilet, g.nama_gedung, s.nama_lengkap, s.rombel
     FROM jadwal_piket j
     INNER JOIN master_toilet t ON t.id = j.toilet_id
     INNER JOIN master_gedung g ON g.id = t.gedung_id
     LEFT JOIN master_regu r ON r.id = j.regu_id
     LEFT JOIN detail_jadwal dj ON dj.jadwal_id = j.id
     LEFT JOIN siswa s ON s.id = dj.siswa_id
     WHERE j.status_jadwal = ? AND j.hari = ? AND j.minggu_ke = ?',
    ['Aktif', $hariIni, $mingguIni]
);
```

**Penjelasan:** Eager loading bertingkat diganti dengan `INNER JOIN` untuk tabel wajib (`master_toilet`, `master_gedung`) dan `LEFT JOIN` untuk `master_regu`, `detail_jadwal`, dan `siswa`.

---

### Proses 4: ORM dalam database transaction
Menyimpan laporan kebersihan WC ke `histori_pengerjaan` dan presensi ke `kehadiran_siswa` secara serentak.

**Kode ORM (`PetugasController.php`, method `submitReport`)**
```php
DB::transaction(function () use ($schedule, $token, $studentId, $detail, $input) {
    HistoriPengerjaan::create(['tanggal' => today(), 'jadwal_id' => $schedule->id, 'token_id' => $token->id, 'pelapor_id' => $studentId, 'status_kebersihan' => $input['status_kebersihan'], 'catatan' => $input['catatan'], 'status_kunci' => 'Terkunci']);
    KehadiranSiswa::updateOrCreate(['tanggal' => today(), 'detail_jadwal_id' => $detail->id], ['status_kehadiran' => $input['status_kehadiran']]);
});
```

**Query SQL mentah**
```sql
START TRANSACTION;
INSERT INTO histori_pengerjaan (tanggal, jadwal_id, token_id, pelapor_id, status_kebersihan, catatan, status_kunci, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW());
INSERT INTO kehadiran_siswa (tanggal, detail_jadwal_id, status_kehadiran, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW()) ON DUPLICATE KEY UPDATE status_kehadiran = VALUES(status_kehadiran), updated_at = NOW();
COMMIT;
```

**Implementasi di Laravel**
```php
DB::beginTransaction();
try {
    DB::insert('INSERT INTO histori_pengerjaan (tanggal, jadwal_id, token_id, pelapor_id, status_kebersihan, catatan, status_kunci, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())', [now()->toDateString(), $schedule->id, $token->id, $studentId, $input['status_kebersihan'], $input['catatan'], 'Terkunci']);
    DB::statement('INSERT INTO kehadiran_siswa (tanggal, detail_jadwal_id, status_kehadiran, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW()) ON DUPLICATE KEY UPDATE status_kehadiran = VALUES(status_kehadiran), updated_at = NOW()', [now()->toDateString(), $detail->id, $input['status_kehadiran']]);
    DB::commit();
} catch (\Throwable $e) {
    DB::rollBack();
    throw $e;
}
```

**Penjelasan:** `DB::transaction()` membungkus dua operasi `INSERT` dengan `START TRANSACTION` dan `COMMIT` (atau `ROLLBACK` jika gagal) agar laporan dan presensi tetap sinkron.

---

### Proses 5: ORM agregasi (`GROUP BY` dan `HAVING`)
Menghitung jumlah laporan kebersihan per status pada tanggal tertentu.

**Kode ORM (`DashboardController.php`, method `index`)**
```php
$summary = HistoriPengerjaan::select('status_kebersihan', DB::raw('COUNT(id) as total_laporan'))
    ->whereDate('tanggal', $tanggalDipilih)->groupBy('status_kebersihan')->having('total_laporan', '>=', 1)->get();
```

**Query SQL mentah**
```sql
SELECT status_kebersihan, COUNT(id) AS total_laporan FROM histori_pengerjaan WHERE tanggal = ? GROUP BY status_kebersihan HAVING total_laporan >= ? ORDER BY total_laporan DESC;
```

**Implementasi di Laravel**
```php
$summary = DB::select(
    'SELECT status_kebersihan, COUNT(id) AS total_laporan
     FROM histori_pengerjaan
     WHERE tanggal = ?
     GROUP BY status_kebersihan
     HAVING total_laporan >= ?
     ORDER BY total_laporan DESC',
    [$tanggalDipilih, 1]
);
```

**Penjelasan:** `COUNT(id)` menghitung total laporan per kategori `status_kebersihan` yang dikelompokkan oleh `GROUP BY`, lalu disaring dengan `HAVING`.

---

### Proses 6: ORM filter relasi bertingkat untuk Laporan Pembimbing Siswa (PS) berbasis Rayon (`ReportController::index()` & `exportPsPdf()`)
* **Controller:** `App\Http\Controllers\ReportController` (`index` / `exportPsPdf`)
* **ORM (Eloquent + `whereMonth` + `whereHas`):**
```php
$query = HistoriPengerjaan::with(['schedule.toilet.building', 'schedule.team', 'reporter'])
    ->whereYear('tanggal', today()->year)
    ->whereMonth('tanggal', (int) $selectedMonth)
    ->whereHas('reporter', function ($q) use ($selectedRayon) {
        $q->where('rayon', $selectedRayon);
    })
    ->whereHas('schedule', function ($q) use ($selectedWeek) {
        $q->where('minggu_ke', (int) $selectedWeek);
    })
    ->orderBy('tanggal')
    ->orderBy('id')
    ->get();
```
* **Raw SQL (Setara Multi-Join + Filter Rayon, Bulan & Minggu):**
```sql
SELECT
    hp.id,
    hp.tanggal,
    hp.status_kebersihan,
    hp.catatan,
    jp.hari,
    jp.minggu_ke,
    mt.nama_toilet,
    mg.nama_gedung,
    mr.nama_regu,
    s.nis,
    s.nama_lengkap AS nama_pelapor,
    s.rombel,
    s.rayon,
    ks.status_kehadiran
FROM histori_pengerjaan hp
INNER JOIN jadwal_piket jp ON jp.id = hp.jadwal_id
INNER JOIN master_toilet mt ON mt.id = jp.toilet_id
INNER JOIN master_gedung mg ON mg.id = mt.gedung_id
LEFT JOIN master_regu mr ON mr.id = jp.regu_id
INNER JOIN siswa s ON s.id = hp.pelapor_id
LEFT JOIN detail_jadwal dj ON dj.jadwal_id = jp.id AND dj.siswa_id = s.id
LEFT JOIN kehadiran_siswa ks ON ks.detail_jadwal_id = dj.id AND ks.tanggal = hp.tanggal
WHERE YEAR(hp.tanggal) = YEAR(CURDATE())
  AND MONTH(hp.tanggal) = ?
  AND s.rayon = ?
  AND jp.minggu_ke = ?
ORDER BY hp.tanggal ASC, hp.id ASC;
```

---

### Proses 7: ORM transaksi koreksi absen lampau & audit trail Admin (`HistoryController::updatePiket()`)
* **Controller:** `App\Http\Controllers\HistoryController` (`updatePiket`)
* **ORM (Database Transaction + Update + `updateOrCreate`):**
```php
DB::transaction(function () use ($report, $input): void {
    $report->update([
        'status_kebersihan' => $input['status_kebersihan'],
        'catatan'           => $input['catatan'] ?? $report->catatan,
        'dikoreksi_oleh'    => Auth::id(),
        'alasan_koreksi'    => $input['alasan_koreksi'],
        'waktu_koreksi'     => now(),
    ]);

    if ($report->jadwal_id && $report->pelapor_id) {
        $detail = DetailJadwal::where('jadwal_id', $report->jadwal_id)
            ->where('siswa_id', $report->pelapor_id)
            ->first();

        if ($detail) {
            $detail->update([
                'status_penugasan' => $input['status_kehadiran'] === 'Hadir' ? 'Selesai' : $input['status_kehadiran'],
            ]);

            KehadiranSiswa::updateOrCreate(
                ['tanggal' => $report->tanggal, 'detail_jadwal_id' => $detail->id],
                ['status_kehadiran' => $input['status_kehadiran']],
            );
        }
    }
});
```
* **Raw SQL (Transaksi Atomic Audit & Upsert Presensi):**
```sql
START TRANSACTION;

UPDATE histori_pengerjaan
SET status_kebersihan = ?,
    catatan           = ?,
    dikoreksi_oleh    = ?,
    alasan_koreksi    = ?,
    waktu_koreksi     = NOW(),
    updated_at        = NOW()
WHERE id = ?;

SELECT id
FROM detail_jadwal
WHERE jadwal_id = ?
  AND siswa_id = ?
LIMIT 1;

UPDATE detail_jadwal
SET status_penugasan = ?,
    updated_at       = NOW()
WHERE id = ?;

INSERT INTO kehadiran_siswa (tanggal, detail_jadwal_id, status_kehadiran, created_at, updated_at)
VALUES (?, ?, ?, NOW(), NOW())
ON DUPLICATE KEY UPDATE
    status_kehadiran = VALUES(status_kehadiran),
    updated_at       = NOW();

COMMIT;
```
