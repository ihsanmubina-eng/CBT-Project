# Konversi ORM Laravel ke Query SQL Mentah

Pilih 5 proses ORM dari proyek Laravel yang dibuat sesuai ketentuan di bawah, ubah menjadi query SQL mentah, lalu simpan hasilnya di bagian Tempat Pengisian.

## Instruksi

1. Pilih 5 proses dari proyekmu: 
    - 1 ORM tanpa relasi (satu tabel),
    - 2 ORM dengan relasi (dua tabel atau lebih, misalnya `with()`, `belongsTo`, `hasMany`),
    - 1 ORM yang berkaitan dengan proses database transaction dan atau operasi trigger,
    - 1 ORM Agregasi atau Operasi Kompleks: Operasi yang memanfaatkan fungsi agregat/pengelompokan SQL (misalnya `count()`, `sum()`, `groupBy()`, `having()`, atau `DB::raw()`).
2. Salin kode ORM-nya beserta nama file dan method.
3. Tulis ulang menjadi query SQL mentah.
4. Tempel semuanya di Tempat Pengisian, lengkap dengan satu atau dua kalimat penjelasan.

## Aturan

- Kelima proses harus berbeda satu sama lain.
- Wajib menggunakan parameter binding (`?` atau `:nama`); dilarang menyambung variabel langsung ke string SQL.
- Proses berelasi wajib memakai `JOIN`; sebutkan jenis `JOIN` dan kolom penghubungnya.
- Proses transaction wajib memakai `BEGIN` (`START TRANSACTION`), `COMMIT`, dan `ROLLBACK`; sebutkan operasi yang harus berhasil bersama-sama. Jika memakai trigger, tulis juga perintah `CREATE TRIGGER`-nya.
- Proses agregasi wajib memakai fungsi agregat (`COUNT`, `SUM`, `AVG`, dsb.) dan `GROUP BY`; jika ada filter hasil pengelompokan, gunakan `HAVING`.
- Query mentah harus dijalankan di proyekmu dan menghasilkan data yang sama dengan ORM.

## Contoh (proses dengan relasi)

Menampilkan siswa aktif beserta nama kelasnya (`Siswa belongsTo Kelas`).

**Kode ORM** (`SiswaController.php`, method `index`)

```php
$siswa = Siswa::with('kelas')->where('status', 'aktif')->get();
```

**Query SQL mentah**

```sql
SELECT siswa.id, siswa.nama, kelas.nama_kelas FROM siswa INNER JOIN kelas ON kelas.id = siswa.kelas_id WHERE siswa.status = ?;
```

**Implementasi di Laravel**

```php
$siswa = DB::select(
    'SELECT siswa.id, siswa.nama, kelas.nama_kelas 
     FROM siswa 
     INNER JOIN kelas ON kelas.id = siswa.kelas_id 
     WHERE siswa.status = ?',
    ['aktif']
);
```

**Penjelasan:** `with()` menjalankan dua query terpisah; versi mentah menggabungkannya dengan `INNER JOIN` pada `kelas_id`.

---

## Tempat Pengisian

**Nama / Rombel:** Ihsan Mubina / PPLG XI-3 (NIS: 12510985)  
**Sekolah:** SMK Wikrama Bogor  
**Nama Proyek:** ResikKita — Sistem Monitoring Kebersihan Toilet & Jadwal Piket Sekolah  

---

### Proses 1: ORM tanpa relasi

**Lokasi file dan method:** `app/Http/Controllers/BuildingController.php`, method `index`

**Kode ORM**

```php
$buildings = MasterGedung::orderBy('nama_gedung', 'asc')->get();
```

**Query SQL mentah**

```sql
SELECT id, nama_gedung, deskripsi, created_at, updated_at 
FROM master_gedung 
ORDER BY nama_gedung ASC;
```

**Implementasi di Laravel**

```php
$buildings = DB::select(
    'SELECT id, nama_gedung, deskripsi, created_at, updated_at 
     FROM master_gedung 
     ORDER BY nama_gedung ASC'
);
```

**Penjelasan:**  
Query ini melakukan operasi pembacaan (*Select*) seluruh kolom pada tabel tunggal `master_gedung` tanpa melibatkan relasi antartabel. Data diurutkan secara alfabetis menaik (*ascending*) berdasarkan kolom `nama_gedung` untuk ditampilkan pada tabel manajemen gedung dan pilihan dropdown formulir pendaftaran lokasi toilet.

---

### Proses 2: ORM dengan relasi

**Lokasi file dan method:** `app/Http/Controllers/ToiletController.php`, method `index`

**Kode ORM**

```php
$toilets = MasterToilet::with('building')
    ->where('status_toilet', '=', 'Aktif')
    ->orderBy('gedung_id', 'asc')
    ->orderBy('nama_toilet', 'asc')
    ->get();
```

**Query SQL mentah**

```sql
SELECT 
    t.id AS toilet_id,
    t.nama_toilet,
    t.lantai,
    t.jenis_toilet,
    t.jumlah_bilik,
    t.status_toilet,
    g.id AS gedung_id,
    g.nama_gedung,
    g.deskripsi AS deskripsi_gedung
FROM master_toilet t
INNER JOIN master_gedung g ON t.gedung_id = g.id
WHERE t.status_toilet = ?
ORDER BY t.gedung_id ASC, t.nama_toilet ASC;
```

**Implementasi di Laravel**

```php
$toilets = DB::select(
    'SELECT 
        t.id AS toilet_id,
        t.nama_toilet,
        t.lantai,
        t.jenis_toilet,
        t.jumlah_bilik,
        t.status_toilet,
        g.id AS gedung_id,
        g.nama_gedung,
        g.deskripsi AS deskripsi_gedung
     FROM master_toilet t
     INNER JOIN master_gedung g ON t.gedung_id = g.id
     WHERE t.status_toilet = ?
     ORDER BY t.gedung_id ASC, t.nama_toilet ASC',
    ['Aktif']
);
```

**Penjelasan (jenis JOIN dan kolom penghubung):**  
Query menggabungkan tabel `master_toilet` (alias `t`) dan `master_gedung` (alias `g`) menggunakan `INNER JOIN`. Kolom penghubungnya adalah foreign key `t.gedung_id` yang mereferensikan primary key `g.id`. Parameter binding `?` digunakan secara aman untuk menyaring toilet dengan status aktif, lalu diurutkan berdasarkan `gedung_id` dan `nama_toilet`.

---

### Proses 3: ORM dengan relasi

**Lokasi file dan method:** `app/Http/Controllers/PublicMonitoringController.php`, method `dashboard`

**Kode ORM**

```php
$schedules = JadwalPiket::with(['toilet.building', 'team', 'details.student'])
    ->where('status_jadwal', '=', 'Aktif')
    ->where('hari', '=', $hariIni)
    ->where('minggu_ke', '=', $mingguIni)
    ->get();
```

**Query SQL mentah**

```sql
SELECT 
    j.id AS jadwal_id,
    j.hari,
    j.minggu_ke,
    j.status_jadwal,
    t.nama_toilet,
    t.lantai,
    t.jenis_toilet,
    g.nama_gedung,
    r.nama_regu,
    s.nis,
    s.nama_lengkap AS nama_siswa,
    s.rombel
FROM jadwal_piket j
INNER JOIN master_toilet t ON j.toilet_id = t.id
INNER JOIN master_gedung g ON t.gedung_id = g.id
LEFT JOIN master_regu r ON j.regu_id = r.id
LEFT JOIN detail_jadwal dj ON j.id = dj.jadwal_id AND dj.status_penugasan = ?
LEFT JOIN siswa s ON dj.siswa_id = s.id
WHERE j.status_jadwal = ? 
  AND j.hari = ? 
  AND j.minggu_ke = ?
ORDER BY g.nama_gedung ASC, t.lantai ASC, t.nama_toilet ASC;
```

**Implementasi di Laravel**

```php
$schedules = DB::select(
    'SELECT 
        j.id AS jadwal_id,
        j.hari,
        j.minggu_ke,
        j.status_jadwal,
        t.nama_toilet,
        t.lantai,
        t.jenis_toilet,
        g.nama_gedung,
        r.nama_regu,
        s.nis,
        s.nama_lengkap AS nama_siswa,
        s.rombel
     FROM jadwal_piket j
     INNER JOIN master_toilet t ON j.toilet_id = t.id
     INNER JOIN master_gedung g ON t.gedung_id = g.id
     LEFT JOIN master_regu r ON j.regu_id = r.id
     LEFT JOIN detail_jadwal dj ON j.id = dj.jadwal_id AND dj.status_penugasan = ?
     LEFT JOIN siswa s ON dj.siswa_id = s.id
     WHERE j.status_jadwal = ? 
       AND j.hari = ? 
       AND j.minggu_ke = ?
     ORDER BY g.nama_gedung ASC, t.lantai ASC, t.nama_toilet ASC',
    ['Aktif', 'Aktif', $hariIni, $mingguIni]
);
```

**Penjelasan (jenis JOIN dan kolom penghubung):**  
Proses eager loading bertingkat ini menggabungkan 5 tabel secara bersamaan:
1. `INNER JOIN` antara `jadwal_piket` dan `master_toilet` pada kolom `j.toilet_id = t.id`.
2. `INNER JOIN` antara `master_toilet` dan `master_gedung` pada kolom `t.gedung_id = g.id`.
3. `LEFT JOIN` antara `jadwal_piket` dan `master_regu` pada kolom `j.regu_id = r.id`.
4. `LEFT JOIN` antara `jadwal_piket` dan tabel pivot `detail_jadwal` pada kolom `j.id = dj.jadwal_id`.
5. `LEFT JOIN` antara `detail_jadwal` dan `siswa` pada kolom `dj.siswa_id = s.id`.  
Klausa `LEFT JOIN` memastikan jadwal piket toilet tetap tampil di layar monitoring publik meskipun regu atau anggota siswa belum terisi lengkap.

---

### Proses 4: ORM dengan database transaction dan/atau trigger

**Lokasi file dan method:** `app/Http/Controllers/PetugasController.php`, method `submitReport`

**Kode ORM**

```php
DB::transaction(function () use ($request, $schedule, $token) {
    HistoriPengerjaan::create([
        'tanggal' => now()->toDateString(),
        'jadwal_id' => $schedule->id,
        'token_id' => $token->id,
        'toilet_id' => $schedule->toilet_id,
        'pelapor_id' => $request->pelapor_id,
        'status_kebersihan' => $request->status_kebersihan,
        'catatan' => $request->catatan,
        'status_kunci' => 'Terkunci',
    ]);

    KehadiranSiswa::updateOrCreate(
        ['tanggal' => now()->toDateString(), 'siswa_id' => $request->pelapor_id],
        ['status_kehadiran' => $request->status_kehadiran]
    );
});
```

**Query SQL mentah**

```sql
START TRANSACTION;

-- 1. Menyimpan data laporan evaluasi kebersihan toilet oleh petugas piket
INSERT INTO histori_pengerjaan (
    tanggal, 
    jadwal_id, 
    token_id, 
    toilet_id, 
    pelapor_id, 
    status_kebersihan, 
    catatan, 
    status_kunci, 
    created_at, 
    updated_at
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW());

-- 2. Mencatat status presensi kehadiran siswa yang bertugas piket hari ini
INSERT INTO kehadiran_siswa (
    tanggal, 
    siswa_id, 
    status_kehadiran, 
    created_at, 
    updated_at
) VALUES (?, ?, ?, NOW(), NOW())
ON DUPLICATE KEY UPDATE 
    status_kehadiran = VALUES(status_kehadiran),
    updated_at = NOW();

COMMIT;
-- Jika terjadi error pada salah satu query di atas, jalankan:
-- ROLLBACK;
```

**Implementasi di Laravel**

```php
DB::beginTransaction();
try {
    DB::insert(
        'INSERT INTO histori_pengerjaan (
            tanggal, jadwal_id, token_id, toilet_id, pelapor_id,
            status_kebersihan, catatan, status_kunci, created_at, updated_at
         ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())',
        [
            now()->toDateString(),
            $schedule->id,
            $token->id,
            $schedule->toilet_id,
            $request->pelapor_id,
            $request->status_kebersihan,
            $request->catatan,
            'Terkunci'
        ]
    );

    DB::statement(
        'INSERT INTO kehadiran_siswa (
            tanggal, siswa_id, status_kehadiran, created_at, updated_at
         ) VALUES (?, ?, ?, NOW(), NOW())
         ON DUPLICATE KEY UPDATE 
            status_kehadiran = VALUES(status_kehadiran),
            updated_at = NOW()',
        [
            now()->toDateString(),
            $request->pelapor_id,
            $request->status_kehadiran
        ]
    );

    DB::commit();
} catch (\Throwable $e) {
    DB::rollBack();
    throw $e;
}
```

**Penjelasan (urutan operasi dalam transaction / trigger yang terlibat):**  
Operasi database transaction ini menerapkan prinsip integritas ACID (*Atomicity, Consistency, Isolation, Durability*) untuk menjalankan 2 aksi secara simultan (*All or Nothing*):
1. Perintah `START TRANSACTION` membuka sesi transaksi.
2. Query pertama memasukkan riwayat evaluasi kebersihan fisik toilet pada tabel `histori_pengerjaan`.
3. Query kedua mencatat log presensi kehadiran siswa (`Hadir` / `Tidak Hadir` / `Sakit` / `Izin`) pada tabel `kehadiran_siswa`.
4. Jika kedua operasi berhasil tanpa kendala constraint, perintah `COMMIT` menyimpan data permanen ke basis data. Jika salah satu query gagal, perintah `ROLLBACK` membatalkan seluruh perubahan agar tidak terjadi inkonsistensi data presensi siswa tanpa bukti laporan kebersihan.

---

### Proses 5: ORM agregasi atau operasi kompleks

**Lokasi file dan method:** `app/Http/Controllers/DashboardController.php`, method `index`

**Kode ORM**

```php
$summary = HistoriPengerjaan::select('status_kebersihan', DB::raw('COUNT(id) as total_laporan'))
    ->whereDate('tanggal', '=', $tanggalDipilih)
    ->groupBy('status_kebersihan')
    ->having('total_laporan', '>=', 1)
    ->orderByDesc('total_laporan')
    ->get();
```

**Query SQL mentah**

```sql
SELECT 
    h.status_kebersihan, 
    COUNT(h.id) AS total_laporan
FROM histori_pengerjaan h
WHERE h.tanggal = ?
GROUP BY h.status_kebersihan
HAVING total_laporan >= ?
ORDER BY total_laporan DESC;
```

**Implementasi di Laravel**

```php
$summary = DB::select(
    'SELECT 
        h.status_kebersihan, 
        COUNT(h.id) AS total_laporan
     FROM histori_pengerjaan h
     WHERE h.tanggal = ?
     GROUP BY h.status_kebersihan
     HAVING total_laporan >= ?
     ORDER BY total_laporan DESC',
    [$tanggalDipilih, 1]
);
```

**Penjelasan (fungsi agregat dan kolom GROUP BY / HAVING yang dipakai):**  
Query agregasi ini memanfaatkan fungsi `COUNT(h.id)` untuk menghitung total frekuensi laporan kebersihan per status. Klausa `GROUP BY h.status_kebersihan` mengelompokkan data ke dalam kategori (`Bersih`, `Perlu dibersihkan`, `Rusak`, atau `Tidak Bertugas`). Selanjutnya, klausa `HAVING total_laporan >= ?` dengan parameter binding menyaring kelompok agregat agar hanya kategori yang memiliki minimal `?` laporan yang ditampilkan pada grafik rekapitulasi dashboard guru.
