# PENJELASAN LENGKAP KODE SISTEM RESIKKITA (FILE PER FILE)

Dokumen ini menjelaskan secara menyeluruh **seluruh kode sumber utama** aplikasi **ResikKita (Monitoring Kebersihan & Jadwal Piket Toilet Sekolah)** satu per satu, meliputi **8 Migration**, **10 Model**, **Routes + Middleware + Services + Artisan Command**, **13 Controller**, dan **19 Blade Views**.

---

## BAGIAN 1: DATABASE MIGRATIONS (`database/migrations/`)

Urutan file migrasi berjalan kronologis sesuai timestamp nama file:

### 1. `0001_01_01_000000_create_users_table.php`
Membuat 3 tabel inti autentikasi staf Laravel:
- **`users`**: `id` (PK), `nama_lengkap`, `username` (`unique`), `password`, `role` (`varchar(30)`, default `'Guru'`), `remember_token`, dan `timestamps()`. (Berbeda dari bawaan Laravel yang memakai `email`, ResikKita memakai `username` dan `role` untuk `Admin`/`Guru`/`Kesiswaan`).
- **`password_reset_tokens`**: `email` (PK), `token`, `created_at`.
- **`sessions`**: `id` (PK), `user_id` (indexed), `ip_address`, `user_agent`, `payload`, `last_activity` (indexed) untuk menyimpan session driver database.

### 2. `0001_01_01_000001_create_cache_table.php`
Membuat tabel infrastruktur cache Laravel (`cache` dan `cache_locks`) dengan `key` sebagai Primary Key, `value`/`owner`, serta `expiration` (indexed).

### 3. `0001_01_01_000002_create_jobs_table.php`
Membuat tabel antrean latar belakang Laravel (`jobs`, `job_batches`, `failed_jobs`).

### 4. `2026_09_29_000003_create_resikkita_tables.php`
Migrasi utama pembentukan 8 tabel domain awal ResikKita:
- **`master_gedung`**: `id`, `nama_gedung` (`varchar(80)`, `unique`), `deskripsi` (`varchar(180)`, nullable), `timestamps()`.
- **`master_toilet`**: `id`, `gedung_id` (`FK -> master_gedung.id`, `restrictOnDelete()`), `nama_toilet`, `lantai`, `jenis_toilet`, `jumlah_bilik` (`unsignedSmallInteger`, default `1`), `status_toilet` (`default 'Aktif'`). Memiliki indeks unik gabungan `unique(['gedung_id', 'nama_toilet', 'lantai'])`.
- **`siswa`**: `id`, `nis` (`varchar(30)`, `unique`), `nama_lengkap`, `rombel`, `status_siswa` (`default 'Aktif'`), `tanggal_mutasi`, `jenis_mutasi`, `catatan_mutasi`. Indeks `['nama_lengkap', 'rombel']`.
- **`token_akses`**: `id`, `kode_token` (`varchar(30)`, `unique`), `tanggal` (`date`), `minggu_ke` (`unsignedTinyInteger`), `berlaku_mulai` (`time`), `berlaku_sampai` (`time`), `dibuat_oleh` (`FK -> users.id`, `restrictOnDelete()`), `status` (`default 'Aktif'`). Indeks `['tanggal', 'status']`.
- **`jadwal_piket`**: `id`, `hari`, `minggu_ke`, `nama_regu` *(dihapus di migrasi #7)*, `toilet_id` (`FK -> master_toilet.id`), `status_jadwal` (`default 'Aktif'`).
- **`detail_jadwal`**: Tabel pivot antara jadwal dan siswa (`jadwal_id` dengan `cascadeOnDelete()`, `siswa_id` dengan `restrictOnDelete()`, `status_penugasan`). Unik pada `['jadwal_id', 'siswa_id']`.
- **`kehadiran_siswa`**: Awalnya terhubung ke `siswa_id` *(kemudian direvisi di migrasi #7 menjadi `detail_jadwal_id`)*.
- **`histori_pengerjaan`**: `id`, `tanggal`, `jadwal_id`, `token_id`, `toilet_id` *(dihapus di migrasi #7)*, `pelapor_id` (`FK -> siswa.id`, `nullOnDelete()`), `status_kebersihan`, `catatan`, `status_kunci` (`default 'Terkunci'`), `dikoreksi_oleh` (`FK -> users.id`, `nullOnDelete()`), `alasan_koreksi`, `waktu_koreksi`.

### 5. `2026_11_20_000004_update_histori_pengerjaan_for_individual_students.php`
Mengubah aturan pelaporan dari *1 jadwal = 1 laporan* menjadi *1 jadwal = banyak pelapor (per siswa petugas)*:
- Menghapus `unique(['jadwal_id'])` (melepas FK sementara, lalu pasang kembali `restrictOnDelete()`).
- Menambahkan `unique(['jadwal_id', 'pelapor_id'])`.
- Menambahkan kolom `status_kehadiran` *(kemudian dipindah penuh ke `kehadiran_siswa` di migrasi #7)*.

### 6. `2026_11_20_000005_create_master_regu_table.php`
Membuat tabel **`master_regu`** untuk mengorganisir regu per gedung dan ketua regunya:
- Kolom: `id`, `nama_regu` (`varchar(100)`), `gedung_id` (`FK -> master_gedung.id`, `restrictOnDelete()`), `ketua_siswa_id` (`FK -> siswa.id`, nullable, `nullOnDelete()`), `keterangan`, `timestamps()`.
- Menambahkan kolom `regu_id` (`FK -> master_regu.id`, nullable, `nullOnDelete()`) ke tabel `jadwal_piket` setelah `minggu_ke`.

### 7. `2026_11_20_000006_add_foto_to_users_table.php`
Menambahkan kolom `foto` (`string`, nullable, setelah `role`) pada tabel `users` untuk menyimpan path avatar staf di disk `public`.

### 8. `2026_11_30_000007_apply_guru_normalization_revisions.php`
Migrasi final penyempurnaan normalisasi **3NF (saran pembimbing Pak Atjep Rahmat)**:
1. **Backfill `regu_id`**: Mengisi `regu_id` lama yang masih `NULL` dari nilai `nama_regu`.
2. **Hapus `nama_regu` dari `jadwal_piket`**: Menghapus indeks lama, membuang kolom `nama_regu`, dan membuat indeks baru `['status_jadwal', 'hari', 'minggu_ke', 'regu_id']`. Data regu kini diambil lewat relasi `regu_id -> master_regu.id`.
3. **Bersihkan `histori_pengerjaan`**: Menghapus `toilet_id` (lokasi toilet bersifat transitif dari `jadwal_id -> master_toilet`) dan menghapus `status_kehadiran` (dipisahkan murni ke `kehadiran_siswa`).
4. **Revisi `kehadiran_siswa`**: Menghapus `siswa_id` dan menggantinya dengan `detail_jadwal_id` (`FK -> detail_jadwal.id`, `cascadeOnDelete()`) + `unique(['tanggal', 'detail_jadwal_id'])`, agar presensi terikat tepat pada jadwal penugasan hari itu.

---

## BAGIAN 2: ELOQUENT MODELS (`app/Models/`)

### 1. `User.php`
- **Pewarisan & Trait**: `Authenticatable`, `HasFactory`, `Notifiable`.
- **`$fillable`**: `['nama_lengkap', 'username', 'password', 'role', 'foto']`.
- **`$hidden`**: `['password', 'remember_token']`.
- **`casts()`**: `'password' => 'hashed'` (Laravel otomatis meng-hash password saat diset).
- **Accessor**:
  - `getAvatarUrlAttribute()`: Mengecek keberadaan file `$this->foto` di `Storage::disk('public')`; mengembalikan `asset('storage/' . $this->foto)` atau `null`.
  - `getInitialsAttribute()`: Memecah `nama_lengkap` berdasarkan spasi dan mengambil maksimal 2 huruf awal (untuk avatar inisial ketika tidak ada foto).
- **Relasi**:
  - `tokens()`: `HasMany` ke `TokenAkses` via `dibuat_oleh`.
  - `koreksiLaporan()`: `HasMany` ke `HistoriPengerjaan` via `dikoreksi_oleh`.

### 2. `MasterGedung.php`
- **Tabel**: `'master_gedung'`.
- **`$fillable`**: `['nama_gedung', 'deskripsi']`.
- **Relasi**:
  - `toilets()`: `HasMany` ke `MasterToilet` via `gedung_id`.
  - `teams()`: `HasMany` ke `MasterRegu` via `gedung_id`.

### 3. `MasterToilet.php`
- **Tabel**: `'master_toilet'`.
- **`$fillable`**: `['gedung_id', 'nama_toilet', 'lantai', 'jenis_toilet', 'jumlah_bilik', 'status_toilet']`.
- **`casts()`**: `['jumlah_bilik' => 'integer']`.
- **Relasi**:
  - `building()`: `BelongsTo` ke `MasterGedung` via `gedung_id`.
  - `schedules()`: `HasMany` ke `JadwalPiket` via `toilet_id`.
  - `reports()`: `HasMany` ke `HistoriPengerjaan` via `toilet_id` *(catatan: kolom `toilet_id` pada tabel `histori_pengerjaan` sudah dihapus di migrasi #7, sehingga `MasterToilet::destroy()` akan memicu query ke kolom lama jika relasi `reports()` dipanggil langsung di luar relasi `schedules()`)*.

### 4. `Siswa.php`
- **Tabel**: `'siswa'`.
- **`$fillable`**: `['nis', 'nama_lengkap', 'rombel', 'status_siswa', 'tanggal_mutasi', 'jenis_mutasi', 'catatan_mutasi']`.
- **`casts()`**: `['tanggal_mutasi' => 'date']`.
- **Relasi**:
  - `jadwal()`: `BelongsToMany` ke `JadwalPiket` lewat pivot `detail_jadwal` (`withPivot('status_penugasan')`, `withTimestamps()`).
  - `details()`: `HasMany` ke `DetailJadwal` via `siswa_id`.
  - `attendances()` & alias `attendance()`: `HasManyThrough` ke `KehadiranSiswa` melalui `DetailJadwal` (`siswa_id` → `detail_jadwal_id`).
  - `reports()`: `HasMany` ke `HistoriPengerjaan` via `pelapor_id`.
  - `ledTeams()`: `HasMany` ke `MasterRegu` via `ketua_siswa_id`.

### 5. `MasterRegu.php`
- **Tabel**: `'master_regu'`.
- **`$fillable`**: `['nama_regu', 'gedung_id', 'ketua_siswa_id', 'keterangan']`.
- **Relasi**:
  - `building()`: `BelongsTo` ke `MasterGedung` via `gedung_id`.
  - `leader()`: `BelongsTo` ke `Siswa` via `ketua_siswa_id`.
  - `schedules()`: `HasMany` ke `JadwalPiket` via `regu_id`.

### 6. `TokenAkses.php`
- **Tabel**: `'token_akses'`.
- **`$fillable`**: `['kode_token', 'tanggal', 'minggu_ke', 'berlaku_mulai', 'berlaku_sampai', 'dibuat_oleh', 'status']`.
- **`casts()`**: `['tanggal' => 'date', 'minggu_ke' => 'integer']`.
- **Relasi**:
  - `teacher()`: `BelongsTo` ke `User` via `dibuat_oleh`.
  - `reports()`: `HasMany` ke `HistoriPengerjaan` via `token_id`.

### 7. `JadwalPiket.php`
- **Tabel**: `'jadwal_piket'`.
- **`$fillable`**: `['hari', 'minggu_ke', 'regu_id', 'toilet_id', 'status_jadwal']`.
- **`casts()`**: `['minggu_ke' => 'integer', 'regu_id' => 'integer']`.
- **Relasi**:
  - `team()` & alias `regu()`: `BelongsTo` ke `MasterRegu` via `regu_id`.
  - `toilet()`: `BelongsTo` ke `MasterToilet` via `toilet_id`.
  - `students()`: `BelongsToMany` ke `Siswa` lewat `detail_jadwal` (`withPivot('id', 'status_penugasan')`).
  - `details()`: `HasMany` ke `DetailJadwal` via `jadwal_id`.
  - `attendances()`: `HasManyThrough` ke `KehadiranSiswa` lewat `DetailJadwal`.
  - `report()`: `HasOne` ke `HistoriPengerjaan` via `jadwal_id`.
  - `reports()`: `HasMany` ke `HistoriPengerjaan` via `jadwal_id`.
- **Accessor**:
  - `getNamaReguAttribute()`: Mengembalikan `$this->team->nama_regu` jika ada, atau `"Regu {$this->regu_id}"` untuk menjaga kompatibilitas tampilan lama setelah penghapusan kolom `nama_regu`.

### 8. `DetailJadwal.php`
- **Tabel**: `'detail_jadwal'`.
- **`$fillable`**: `['jadwal_id', 'siswa_id', 'status_penugasan']`.
- **Relasi**:
  - `schedule()`: `BelongsTo` ke `JadwalPiket` via `jadwal_id`.
  - `student()`: `BelongsTo` ke `Siswa` via `siswa_id`.
  - `attendance()`: `HasOne` ke `KehadiranSiswa` via `detail_jadwal_id`.
  - `attendances()`: `HasMany` ke `KehadiranSiswa` via `detail_jadwal_id`.

### 9. `KehadiranSiswa.php`
- **Tabel**: `'kehadiran_siswa'`.
- **`$fillable`**: `['tanggal', 'detail_jadwal_id', 'status_kehadiran']`.
- **`casts()`**: `['tanggal' => 'date']`.
- **Relasi**:
  - `detailJadwal()`: `BelongsTo` ke `DetailJadwal` via `detail_jadwal_id`.
- **Accessor**:
  - `getStudentAttribute()`: Mengembalikan `$this->detailJadwal?->student` agar data siswa mudah diakses langsung dari model kehadiran.

### 10. `HistoriPengerjaan.php`
- **Tabel**: `'histori_pengerjaan'`.
- **`$fillable`**: `['tanggal', 'jadwal_id', 'token_id', 'pelapor_id', 'status_kebersihan', 'catatan', 'status_kunci', 'dikoreksi_oleh', 'alasan_koreksi', 'waktu_koreksi']`.
- **`casts()`**: `['tanggal' => 'date', 'waktu_koreksi' => 'datetime']`.
- **Relasi**:
  - `schedule()`: `BelongsTo` ke `JadwalPiket` via `jadwal_id`.
  - `token()`: `BelongsTo` ke `TokenAkses` via `token_id`.
  - `reporter()`: `BelongsTo` ke `Siswa` via `pelapor_id`.
  - `correctedBy()`: `BelongsTo` ke `User` via `dikoreksi_oleh`.
- **Accessor (Hasil Normalisasi 3NF)**:
  - `getToiletAttribute()`: Mengambil `$this->schedule?->toilet` secara transitif (karena `toilet_id` sudah dihapus).
  - `getAttendanceAttribute()`: Mencari `DetailJadwal` berdasarkan `(jadwal_id, pelapor_id)`, lalu mengambil record `KehadiranSiswa` pada tanggal laporan (`tanggal`).
  - `getStatusKehadiranAttribute()`: Mengembalikan `$this->attendance?->status_kehadiran ?? 'Hadir'`.

---

## BAGIAN 3: ROUTES, MIDDLEWARE, SERVICES & ARTISAN COMMAND

### 1. `routes/web.php`
Mengatur seluruh peta URL aplikasi dalam 2 zona besar:
- **Zona Publik & Siswa**:
  - `GET /` (`home`), `GET /login` (`login`), `POST /login` (`login.authenticate`), `POST /login/siswa` (`login.student`).
  - `GET /petugas` (`petugas.dashboard`), `GET /petugas/periksa/{schedule_id}/{student_id}` (`petugas.inspect`), `POST /petugas/laporan` (`petugas.report`), `POST /petugas/keluar` (`petugas.logout`).
  - `GET /pantau` (`public.dashboard`), `GET /pantau/ekspor` (`public.export`).
- **Zona Staf (`middleware(StaffAuth::class)`)**:
  - Semua Staf (`Admin`, `Guru`, `Kesiswaan`): `POST /logout`, `GET /dashboard`, `POST /dashboard/token`, `GET/PUT /profil` & `PUT /profil/password`, semua CRUD/import `/siswa`, serta akses baca (`GET`) pada `/regu`, `/jadwal-piket`, `/gedung`, `/toilet`, `/histori`.
  - Khusus `role:Admin`: Manajemen `/pengguna` (`index`, `store`, `destroy`), hapus gedung (`DELETE /gedung/{id}`), hapus toilet (`DELETE /toilet/{id}`), serta edit/update/pulihkan arsip histori (`/histori/{id}/edit`, `PUT /histori/{id}`, `DELETE /histori/{id}`).
  - Khusus `role:Admin,Guru`: Kelola Master Regu (`POST /regu`, `GET /regu/{id}/edit`, `PUT /regu/{id}`, `DELETE /regu/{id}`).
  - Khusus `role:Admin,Kesiswaan`: Tambah/import/ubah Jadwal Piket, Master Gedung, dan Master Toilet.

### 2. `app/Http/Middleware/StaffAuth.php`
Mengecek `$request->user()`. Jika belum login sebagai staf (`users`), me-redirect ke route `login` dengan flash message error.

### 3. `app/Http/Middleware/EnsureRole.php`
Menerima daftar role variadik (`string ...$roles`). Jika `$request->user()?->role` tidak cocok:
- Jika request mengharapkan JSON (`expectsJson()`), langsung `abort(403)`.
- Jika request web biasa, redirect kembali ke halaman sebelumnya (atau `dashboard`) dengan pesan flash `error`.

### 4. `app/Services/ResikKitaService.php`
Service pusat logika bisnis dan formatting tampilan:
- `allowedDays()`: Mengembalikan hari aktif (`Senin..Minggu` atau `Senin..Jumat` bergantung pada `config('app.allow_weekend', true)`).
- `indonesianDay(int $day)`: Mengonversi ISO day (`1..7`) menjadi `'Senin'`–`'Minggu'`.
- `currentRotationWeek()`: Menghitung minggu siklus 4-mingguan dari `today()->isoWeek % 4` (hasil `1..4`).
- `todayToken()`: Mengambil `TokenAkses` terbaru yang `Aktif` pada hari ini.
- `tokenIsValid(TokenAkses $token)`: Memvalidasi status `'Aktif'`, tanggal hari ini (`isToday()`), dan jam sekarang berada di antara `berlaku_mulai` dan `berlaku_sampai`.
- `currentPetugasToken()`: Mengambil token siswa dari `session('petugas.token_id')` dan memastikan masih valid.
- `activeScheduleForTeam(TokenAkses $token, int $team)`: Mencari `JadwalPiket` aktif berdasarkan hari ini, `minggu_ke` token, dan `regu_id` (mendukung ID atau nama `"Regu {$team}"`) beserta eager loading `['toilet.building', 'students', 'details', 'report', 'team']`.
- `formatSchedule(JadwalPiket $schedule)`: Memformat 1 jadwal menjadi ringkasan untuk dashboard/publik (`id`, `day`, `week`, `team`, `building`, `room`, `students`, `class`, `status`, `attendance`).
- `formatScheduleItems(iterable $schedules)`: Memecah setiap jadwal menjadi baris **per siswa individu** untuk tabel penugasan & presensi di halaman `/jadwal-piket`.
- `formatToilet()`, `formatStudent()`, `formatHistory()`, `formatReport()`: Memformat masing-masing model menjadi array siap pakai Blade.
- `findToilet(string $buildingName, string $room)`: Pencocokan cerdas nama toilet (menormalisasi `lt.` → `lantai`, menghapus tanda kurung dan spasi berlebih).
- `resolveStudents(string $names, string $class)`: Memecah nama siswa dan rombel yang dipisahkan titik koma (`;`), lalu mencocokkan masing-masing ke tabel `siswa` berstatus `'Aktif'`.

### 5. `app/Services/SpreadsheetService.php`
Menggunakan library `OpenSpout`:
- `readRows(string $filePath, string $extension)`: Memilih `XlsxReader` (untuk `.xlsx`/`.xls`) atau `CsvReader`, membaca sheet pertama, men-trim setiap sel, dan melewati baris kosong.
- `downloadXlsx(string $filename, array $headers, array $rows)`: Mengalirkan (*stream download*) file `.xlsx` langsung ke browser dengan header `Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet`.

### 6. `app/Console/Commands/CreateStaffUser.php`
Artisan CLI `resikkita:create-staff-user {username?} {--name=} {--role=} {--generate-password}` untuk membuat akun `Admin`, `Guru`, atau `Kesiswaan` lewat terminal secara interaktif maupun non-interaktif (dengan opsi `--generate-password` 20 karakter acak).

---

## BAGIAN 4: CONTROLLERS (`app/Http/Controllers/`)

### 1. `Controller.php`
Base class abstrak Laravel (`abstract class Controller`) yang diwarisi oleh seluruh 12 controller lainnya.

### 2. `AuthController.php`
Mengelola autentikasi dua jalur (Staf dan Siswa Petugas):
- `index()`: Redirect ke `dashboard` jika staf sudah login, atau `petugas.dashboard` jika sesi token siswa aktif, atau ke `login`.
- `login()`: Menampilkan halaman login beserta daftar `$teams` (`MasterRegu::with(['leader', 'building'])`) untuk dropdown regu siswa.
- `authenticate(Request $request)`: Validasi `username` & `password`, menjalankan `Auth::attempt()`, regenerasi session, dan redirect ke `dashboard`.
- `logout(Request $request)`: `Auth::logout()`, invalidate session, regenerate CSRF token, redirect ke `login`.
- `loginStudent(Request $request)`: Validasi `token` (diubah ke uppercase) dan `team` (`integer|min:1`). Mengecek `TokenAkses` aktif hari ini dan validitas jam, serta mengecek jadwal aktif regu pada hari & minggu token via `activeScheduleForTeam()`. Jika valid, menyimpan `petugas.token_id` dan `petugas.regu` di session dan redirect ke `petugas.dashboard`.
- `logoutStudent(Request $request)`: Menghapus `petugas.token_id` & `petugas.regu` dari session dan redirect ke `login`.

### 3. `PublicMonitoringController.php`
- `dashboard()`: Mengambil jadwal piket aktif hari ini (sesuai `minggu_ke` token hari ini atau rotasi minggu berjalan) dengan eager loading `['toilet.building', 'students', 'details', 'report', 'team']`, lalu me-render `public.dashboard`.
- `exportHistory()`: Mengambil seluruh siswa berstatus `'Mutasi'` atau `'Lulus'` dan men-download file Excel `arsip-siswa-mutasi.xlsx` via `SpreadsheetService::downloadXlsx()`.

### 4. `PetugasController.php`
Alur operasional harian siswa petugas piket:
- `dashboard(Request $request)`: Memastikan token sesi masih valid, mengambil seluruh `JadwalPiket` aktif hari ini milik regu tersebut, menyusun `$toiletOptions` (status kelengkapan tiap toilet), menampilkan daftar siswa (`$studentList`) pada toilet terpilih beserta ringkasan laporan jika sudah mengirim, dan menghitung progres `$completedToilets / $totalToilets`.
- `inspectStudent(int $scheduleId, int $studentId)`: Validasi token aktif, memastikan jadwal benar milik regu (`403` jika bukan), memastikan siswa terdaftar di jadwal tersebut (`404` jika bukan), dan menolak jika laporan siswa sudah ada/terkunci. Menampilkan `petugas.inspect`.
- `submitReport(Request $request)`: Validasi `schedule_id`, `student_id`, `status_kehadiran` (`Hadir`/`Tidak Hadir`), `status_kebersihan` (`Bersih`/`Perlu dibersihkan`/`Rusak`/`Tidak Bertugas`), dan `catatan`. Jika `Tidak Hadir`, otomatis memaksa `status_kebersihan = 'Tidak Bertugas'`. Mencegah pengiriman ganda hari yang sama, lalu di dalam `DB::transaction()`:
  1. Membuat baris baru di `histori_pengerjaan` dengan `status_kunci = 'Terkunci'`.
  2. Memperbarui `detail_jadwal.status_penugasan` (`Selesai` atau `Tidak Hadir`).
  3. Memanggil `KehadiranSiswa::updateOrCreate()` pada `detail_jadwal_id` untuk tanggal hari ini.
- `logoutStudent()`: Menghapus sesi petugas, invalidate session, redirect ke `login`.

### 5. `DashboardController.php`
- `index()`: Mengumpulkan ringkasan hari ini untuk `admin.dashboard`: `$assignments`, `$buildings`, `$toilets`, `$reports` (laporan hari ini), `$token` aktif, `$tokenWeek`, jumlah `$finished`, dan `$activeToilets`.
- `generateToken(Request $request)`: Validasi `week` (`1..4`), memastikan ada jadwal piket aktif pada hari & minggu tersebut, mencabut (`Dicabut`) token aktif lama hari ini, lalu membuat `TokenAkses` baru berformat `'PKT-' . random_int(1000, 9999)` yang berlaku hingga `23:59:59` dengan `dibuat_oleh = Auth::id()`.

### 6. `BuildingController.php`
CRUD & Import `MasterGedung`:
- `index()`: List gedung (`withCount('toilets')`) + dukungan pencarian `?q=`, serta daftar toilet untuk menghitung jumlah toilet per gedung.
- `store()`: Validasi `nama_gedung` unik (maks 80) dan `deskripsi` (maks 180), lalu simpan.
- `import()`: Baca file XLSX/CSV (`building_file`, maks 5 MB), wajib kolom `nama_gedung`, jalankan `MasterGedung::firstOrCreate()`.
- `template()`: Stream download `template-master-gedung.xlsx`.
- `edit()` & `update()`: Ubah nama (unik kecuali ID ini) dan deskripsi gedung.
- `destroy()`: Melarang penghapusan jika `$building->toilets()->exists()` demi integritas foreign key.

### 7. `ToiletController.php`
CRUD & Import `MasterToilet`:
- `index()`: List toilet beserta pencarian `?q=` pada `nama_toilet` dan `lantai`, plus daftar gedung untuk form dropdown.
- `store()`: Validasi `name`, `building` (harus ada di `master_gedung`), `floor`, `type` (`Pria`/`Wanita`/`Bersama`), `cubicles` (`1..100`), `status` (`Aktif`/`Tidak aktif`).
- `import()`: Wajib kolom `nama_toilet`, `nama_gedung`, `lantai`; otomatis `firstOrCreate` gedung jika belum ada dan `updateOrCreate` toilet berdasarkan `(gedung_id, nama_toilet, lantai)`.
- `template()`: Stream download `template-master-toilet.xlsx`.
- `edit()` & `update()`: Memperbarui data toilet.
- `destroy()`: Melarang penghapusan jika masih memiliki `schedules()` atau `reports()`.

### 8. `TeamController.php`
Pengelolaan `MasterRegu`:
- `index()`: Menampilkan semua regu (`withCount('schedules')`) yang dikelompokkan berdasarkan rombel ketua (`$teamsByRombel`), daftar gedung, siswa aktif, dan daftar rombel unik.
- `store()`: Mendukung pilihan `gedung_id = 'all'` (otomatis membuat `MasterRegu` untuk seluruh gedung yang ada via `firstOrCreate`) maupun 1 gedung spesifik.
- `edit()`: Mengambil data regu, memfilter kandidat ketua siswa dari rombel yang relevan, dan menampilkan daftar `$buildingTeams` rombel tersebut di panel kanan.
- `update()`: Memperbarui `nama_regu`, `gedung_id`, `ketua_siswa_id`, dan `keterangan`.
- `destroy()`: Menolak penghapusan jika `schedules_count > 0`.

### 9. `StudentController.php`
Pengelolaan Roster `Siswa`:
- `index()`: Menampilkan seluruh siswa beserta hitungan tugas piket (`withCount('details')`).
- `store()`: Tambah manual siswa (`nis` unik, `nama_lengkap`, `rombel`).
- `import()`: Baca file Excel/CSV (`student_file`, maks 5.000 baris), wajib kolom `nis`, `nama_lengkap`, `rombel`, cek duplikasi NIS di dalam file, lalu jalankan `Siswa::updateOrCreate(['nis' => ...])` di dalam `DB::transaction` (juga mereset status mutasi menjadi `'Aktif'`).
- `template()`: Download `template-data-siswa.xlsx`.
- `archive(Request $request, int $id)`: Memindahkan siswa aktif ke status `'Lulus'` atau `'Mutasi'` beserta `tanggal_mutasi`, `jenis_mutasi`, dan `catatan_mutasi`.
- `destroy(int $id)`: Menolak penghapusan permanen jika siswa sudah memiliki `details()`, `attendance()`, atau `reports()`.

### 10. `ScheduleController.php`
Pengaturan Jadwal Siklus 4-Mingguan (`JadwalPiket`, `DetailJadwal`, `KehadiranSiswa`):
- `index()`: Mengambil jadwal `'Aktif'` dengan urutan hari Senin→Minggu (`CASE hari ...`), `minggu_ke`, dan `regu_id`, lalu memecahnya per siswa lewat `formatScheduleItems()`.
- `store()`: Validasi `day`, `week` (1–4), `team`, `building`, `room`, `students`, `class`. Mencocokkan toilet via `findToilet()`, mencocokkan siswa via `resolveStudents()`, otomatis membuat `MasterRegu` jika belum ada, mencegah bentrok slot `(hari, minggu_ke, regu_id)` aktif, lalu menyimpan `JadwalPiket` beserta `DetailJadwal` tiap siswa di dalam `DB::transaction`.
- `import()`: Import file jadwal (maks 500 baris), wajib kolom `hari, minggu, regu, gedung, ruangan, siswa, rombel`. Mengecek bentrok slot dalam file, validitas toilet, dan validitas semua siswa. Dalam `DB::transaction()`, seluruh jadwal `'Aktif'` lama diubah menjadi `'Arsip'`, lalu seluruh baris jadwal baru beserta `DetailJadwal`-nya dibuat.
- `update()`: Memperbarui `DetailJadwal.status_penugasan` (`Belum diperiksa`/`Selesai`) dan `KehadiranSiswa.status_kehadiran` (`Hadir`/`Izin`/`Sakit`/`Tidak hadir`) untuk 1 siswa atau seluruh anggota jadwal tersebut.
- `template()`: Download `template-jadwal-piket.xlsx`.

### 11. `HistoryController.php`
Arsip Siswa Mutasi & Lulus:
- `index()`: Mengambil siswa berstatus `'Mutasi'` atau `'Lulus'` diurutkan dari `tanggal_mutasi` terbaru.
- `edit()` & `update()`: Memperbarui data identitas & keterangan mutasi siswa yang diarsipkan.
- `destroy()`: Tidak menghapus data dari database, melainkan **memulihkan** status siswa kembali menjadi `'Aktif'` dan mengosongkan kolom mutasi.

### 12. `UserController.php`
Manajemen Akun Staf (Khusus `Admin`):
- `index()`: Menampilkan semua pengguna (`id`, `name`, `username`, `role`).
- `store()`: Membuat akun baru dengan validasi `username` unik, `password` min 8 karakter, `role` (`Admin`/`Guru`/`Kesiswaan`).
- `destroy()`: Melarang menghapus akun yang sedang dipakai login, maupun akun yang sudah punya riwayat `tokens()` atau `koreksiLaporan()`.

### 13. `ProfileController.php`
Profil & Keamanan Akun Pribadi Staf:
- `show()`: Mengambil user login dan statistik pribadi (`total_tokens`, `active_tokens`, `total_koreksi`, `joined_at`, `last_updated`).
- `update()`: Memperbarui `nama_lengkap`, `username` (unik kecuali ID sendiri), serta mengunggah foto profil ke folder `storage/app/public/avatars` (maks 2 MB, format JPG/PNG/WebP) atau menghapus foto lama jika `hapus_foto = 1`.
- `updatePassword()`: Memverifikasi `current_password`, lalu menyimpan password baru minimal 8 karakter (`confirmed`) menggunakan `Hash::make()`.

---

## BAGIAN 5: BLADE VIEWS (`resources/views/`)

### 1. `layouts/app.blade.php`
Kerangka utama panel staf:
- Memuat Google Fonts (`DM Sans` & `Manrope`), `DataTables 2.3.6`, `jQuery 3.7.1`, `Lucide Icons 0.468.0`, dan `public/css/app.css` dengan cache-busting `?v=filemtime(...)`.
- **Sidebar**: Logo sekolah, navigasi menu dinamis dengan penanda `active` (`request()->routeIs(...)`), menu `Create User` hanya tampil jika `auth()->user()?->role === 'Admin'`, serta link ke Dashboard Publik.
- **Topbar**: Tombol hamburger mobile (`[data-sidebar-toggle]`), `@yield('page-title')`, badge profil user (avatar foto atau inisial), dan form tombol `Keluar` (`route('logout')`).
- **Alert & Modal Engine (JS)**: Render otomatis icon Lucide, inisialisasi DataTables bahasa Indonesia untuk semua `.js-datatable`, konfirmasi submit (`[data-confirm]`), dan sistem modal `<dialog data-edit-dialog>` dengan sinkronisasi parameter URL `?edit=...` dan tombol `Escape`.

### 2. `auth/login.blade.php`
Halaman portal masuk ganda (Staf & Siswa):
- Menampilkan alert error/sukses, dan secara otomatis membuka tab `Piket siswa` jika terdapat error validasi `token`/`team` atau `?tab=siswa`.
- **Tab 1 (`Admin / Guru`)**: Form login `username` & `password` menuju `route('login.authenticate')`.
- **Tab 2 (`Piket siswa`)**: Form input `token` (kode dari guru) & dropdown `team` dari `$teams` (`MasterRegu`) menuju `route('login.student')`.
- Link langsung ke `route('public.dashboard')` dan script JS pergantian tab dengan atribut aksesibilitas ARIA.

### 3. `public/dashboard.blade.php`
Halaman monitoring publik (*read-only*, tanpa login):
- Header dengan logo & tombol `Masuk staf` (`route('login')`).
- Ringkasan jumlah penugasan hari ini (`count($assignments)`) dan tabel `.js-datatable` berisi kolom No, Nama siswa (hari & minggu), Rombel, Gedung/toilet, badge `Status piket` (`Selesai` / `Belum diperiksa`), dan badge `Kehadiran`.

### 4. `petugas/dashboard.blade.php`
Portal utama siswa setelah memasukkan token valid:
- Topbar menampilkan identitas regu (`Regu ...`), nama Ketua Regu, dan tombol `Keluar` (`route('petugas.logout')`).
- **Header Wilayah Tugas**: Hari, minggu ke-, nama gedung, koordinator regu, dan indikator progres `completedToilets / totalToilets Toilet Selesai`.
- **Langkah 1**: Dropdown pemilihan toilet (`#toilet-dropdown`) yang me-reload halaman dengan query `?schedule_id=...`.
- **Langkah 2**: Grid 2 kolom kartu siswa piket (`PETUGAS #1` & `#2`). Jika sudah melapor, tampil box ringkasan terkunci (`report-summary-box`) berisi jam kirim, kondisi WC / status tidak masuk, dan catatan; jika belum, tampil tombol menuju `route('petugas.inspect')`.

### 5. `petugas/inspect.blade.php`
Formulir pemeriksaan per siswa petugas:
- Kartu identitas siswa (`nama_lengkap`, `nis`, `rombel`) dan lokasi toilet (`buildingName`, `nama_toilet`, `lantai`).
- **Form (`route('petugas.report')`)**:
  1. Radio pilihan kehadiran (`Hadir` / `Tidak Hadir`).
  2. Dropdown kondisi kebersihan (`Bersih`, `Perlu dibersihkan`, `Rusak`).
  3. Textarea catatan opsional (`maxlength="500"`).
- **Script JS `syncAttendanceState()`**: Jika siswa dipilih `Tidak Hadir`, dropdown kebersihan disembunyikan, opsi nilai otomatis diset ke `'Tidak Bertugas'`, muncul kotak informasi merah, dan label catatan berubah menjadi alasan ketidakhadiran.

### 6. `admin/dashboard.blade.php`
Dashboard Monitoring Utama staf (`@extends('layouts.app')`):
- **Banner Token (`token-banner`)**: Menampilkan kode token aktif hari ini + form generator token (`Minggu 1..4`) ke `route('token.generate')`.
- **4 Kartu Metrik (`metric-grid`)**: Tugas piket hari ini, Sudah diperiksa, Lokasi toilet aktif, Gedung terdaftar.
- **Tabel Ringkasan Jadwal Terbaru**: Maksimal 5 baris pertama (`array_slice($assignments, 0, 5)`) + tombol `Kelola jadwal`.
- **Tabel Laporan Petugas**: Menampilkan laporan `HistoriPengerjaan` hari ini beserta status presensi (`Hadir`/`Tidak Hadir`), status kebersihan, catatan, badge `Terkunci`, dan jam kirim WIB.

### 7. `admin/buildings.blade.php` & `admin/building-edit.blade.php`
- **`buildings.blade.php`**: Tombol download `route('buildings.template')`, form `Tambah Gedung` (`route('buildings.store')`), form dropzone upload Excel/CSV (`route('buildings.import')`), tabel DataTable daftar gedung beserta jumlah toiletnya, tombol hapus (`route('buildings.delete')`), dan modal `<dialog>` edit inline untuk setiap gedung (`route('buildings.update')`).
- **`building-edit.blade.php`**: Halaman form edit terpisah (dipanggil oleh `BuildingController::edit()`) untuk memperbarui nama dan deskripsi gedung.

### 8. `admin/toilets.blade.php` & `admin/toilet-edit.blade.php`
- **`toilets.blade.php`**: 4 metrik statistik (Total Lokasi Toilet, Toilet Aktif, Nonaktif/Perbaikan, Jumlah Total Bilik), form `Tambah Toilet Manual` (`route('toilets.store')`), form impor (`route('toilets.import')`), tabel DataTable daftar toilet, aksi hapus (`route('toilets.delete')`), serta modal `<dialog>` edit untuk setiap toilet.
- **`toilet-edit.blade.php`**: Halaman edit terpisah untuk mengubah data toilet.

### 9. `admin/teams.blade.php` & `admin/team-edit.blade.php`
- **`teams.blade.php`**: Form `Tambah Regu Rombel` (`route('teams.store')`) dengan pilihan rombel, gedung (bisa pilih `Semua Gedung` atau gedung spesifik), ketua siswa, dan keterangan; panel informasi relasi regu; serta grid kartu regu yang dikelompokkan per rombel (`$teamsByRombel`). Dilengkapi JS filter dropdown ketua agar otomatis hanya menampilkan siswa dari rombel yang dipilih. Tombol hapus dinonaktifkan (`disabled`) jika regu masih terikat jadwal.
- **`team-edit.blade.php`**: Layout 2 kolom (`split-grid`): kiri untuk form update regu (`route('teams.update')`), kanan menampilkan daftar regu lain dalam rombel yang sama agar mudah berpindah edit per gedung.

### 10. `admin/students.blade.php`
Manajemen Roster Siswa:
- Tombol download template Excel, form `Tambah Siswa Manual` (`route('students.store')`), form impor massal (`route('students.import')`), dan tabel DataTable roster (`NIS`, `Nama Lengkap`, `Rombel`, `Status`, `Total Tugas`).
- Aksi per baris: tombol arsip/mutasi (`<dialog id="archive-student-...">` mengirim `PATCH` ke `route('students.archive')`), tombol pulihkan jika non-aktif (`DELETE` ke `route('history.delete')`), dan tombol hapus permanen (`route('students.delete')`).

### 11. `admin/schedule.blade.php`
Pengaturan Jadwal Piket 4-Mingguan:
- Form `Tambah Jadwal Manual` (`route('schedule.store')`) dengan dropdown hari aktif (`$allowedDays`), minggu `1–4`, regu `1–4`, gedung, input ruangan, dan daftar siswa dipisah titik koma (`;`).
- Form `Upload Jadwal Semester` (`route('schedule.import')`) dengan konfirmasi JS sebelum menimpa/mengarsipkan siklus aktif lama.
- Tabel DataTable penugasan perorangan dengan form inline per baris (`route('schedule.update')`, `@method('PATCH')`) untuk mengubah `status` (`Belum diperiksa`/`Selesai`) dan `attendance` (`Hadir`/`Izin`/`Sakit`/`Tidak hadir`) secara langsung.

### 12. `admin/history.blade.php` & `admin/history-edit.blade.php`
- **`history.blade.php`**: Halaman arsip siswa mutasi/lulus dengan tombol `Ekspor Arsip (.xlsx)` ke `route('public.export')`, 4 kartu metrik ringkasan, tabel DataTable arsip, modal `<dialog>` edit arsip (`route('history.update')`), serta tombol pulihkan ke roster aktif (`route('history.delete')`).
- **`history-edit.blade.php`**: Halaman edit terpisah untuk memperbarui identitas dan keterangan mutasi siswa.

### 13. `admin/users.blade.php`
Manajemen Akun Pengguna (khusus `Admin`):
- Form tambah pengguna (`route('users.store')`) dengan role `Guru`, `Kesiswaan`, atau `Admin`.
- Panel kanan berisi panduan visual tugas & wewenang masing-masing role (`Admin`, `Guru`, `Kesiswaan`) plus catatan akses token siswa.
- Tabel DataTable daftar akun terdaftar dengan aksi hapus (`route('users.delete')`).

### 14. `admin/profile.blade.php`
Profil & Keamanan Akun Pribadi Staf:
- Kartu hero profil (avatar/inisial, nama, badge role, status aktif, waktu terdaftar & update terakhir) dan 4 metrik statistik aktivitas pribadi (`Peran Sistem`, `Token Akses Dibuat`, `Token Aktif Hari Ini`, `Laporan Terkoreksi`).
- Form `Informasi Profil` (`route('profile.update')`) dengan editor foto + tombol `Hapus Foto`, dan form `Keamanan Akun` (`route('profile.password')`) untuk mengganti password.
- **Script JS Client-Side Resize**: Menggunakan `FileReader`, `<canvas>`, dan `DataTransfer` untuk mengompresi & me-resize otomatis gambar yang dipilih pengguna hingga maksimal dimensi `512px` (JPEG kualitas `0.88`) di sisi browser sebelum dikirim ke server.

### 15. `welcome.blade.php`
Halaman sambutan standar bawaan Laravel (saat ini tidak dipakai di rute aktif karena `/` diarahkan ke `AuthController::index`).
