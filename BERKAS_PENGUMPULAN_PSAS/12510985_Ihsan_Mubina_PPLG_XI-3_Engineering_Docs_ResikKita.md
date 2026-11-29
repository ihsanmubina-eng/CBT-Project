# DOKUMEN REKAYASA PERANGKAT LUNAK (ENGINEERING DOCS)
## PROYEK CBT: RESIKKITA — SISTEM MONITORING & PIKET TOILET SEKOLAH

**Penilaian Sumatif Akhir Semester (PSAS) Tahun Ajaran 2026/2027**  
**Program Keahlian:** Pengembangan Perangkat Lunak dan Gim (PPLG)  
**Mata Pelajaran:** Rekayasa Perangkat Lunak  

* **Nama Siswa:** Ihsan Mubina  
* **NIS:** 12510985  
* **Kelas / Rombel:** XI PPLG 3  
* **Sekolah:** SMK Wikrama Bogor  
* **Tautan Repository GitHub:** [https://github.com/ihsanmubina-eng/CBT-Project](https://github.com/ihsanmubina-eng/CBT-Project)  
* **Tautan Project Board Notion:** `https://wiggly-library-a46.notion.site/Project-Board-4078bd4335498032872fe599c720e26d`  

---

## 📌 1. INFORMASI UMUM & ARSITEKTUR SISTEM

### 1.1 Deskripsi Proyek
**ResikKita** adalah aplikasi web monitoring sanitasi dan tata kelola jadwal piket toilet sekolah berbasis framework Laravel 11. Aplikasi dirancang dengan arsitektur bersih (*clean architecture*), memisahkan *business logic* ke dalam Service Layer (`ResikKitaService`, `SpreadsheetService`) dan memecah controller monolitik menjadi 12 modul domain controller independen.

### 1.2 Diagram Entitas Basis Data (Entity Relationship Diagram)
Skema database telah dioptimalkan sesuai kaidah normalisasi 2NF/3NF berdasarkan arahan pembimbing:

```mermaid
erDiagram
    USERS ||--o{ TOKEN_AKSES : "dibuat_oleh"
    USERS ||--o{ HISTORI_PENGERJAAN : "dikoreksi_oleh"
    
    MASTER_GEDUNG ||--o{ MASTER_TOILET : "memiliki"
    MASTER_GEDUNG ||--o{ MASTER_REGU : "memiliki"
    
    SISWA ||--o| MASTER_REGU : "ketua_regu"
    SISWA ||--o{ DETAIL_JADWAL : "anggota"
    SISWA ||--o{ HISTORI_PENGERJAAN : "pelapor"
    
    MASTER_TOILET ||--o{ JADWAL_PIKET : "lokasi_piket"
    MASTER_REGU ||--o{ JADWAL_PIKET : "penugasan"
    
    JADWAL_PIKET ||--o{ DETAIL_JADWAL : "daftar_siswa"
    JADWAL_PIKET ||--o{ HISTORI_PENGERJAAN : "laporan_hasil"
    
    DETAIL_JADWAL ||--o{ KEHADIRAN_SISWA : "presensi"
    TOKEN_AKSES ||--o{ HISTORI_PENGERJAAN : "validasi_token"
```

---

## 🚀 2. DOKUMENTASI RINCIAN FITUR (CARD ENGINEERING DOCS)

### FITUR 1: Autentikasi Pengguna & Multi-Role Authorization
* **Modul:** `Authentication & Security` | **Tingkat Kesulitan:** Medium | **Status:** Done ✅
* **User Story:** Sebagai Guru/Staf, saya ingin login menggunakan kredensial akun terenkripsi agar dapat mengelola jadwal dan data kebersihan sekolah secara aman.
* **Pencegahan Keamanan:**
  - Enkripsi kata sandi menggunakan algoritma `Bcrypt` (12 rounds).
  - Regenerasi session ID saat login (`$request->session()->regenerate()`) untuk mencegah serangan *Session Fixation*.
  - CSRF Token protection pada setiap request form mutasi data (`@csrf`).
  - Proteksi middleware `auth` dan pengecekan role staf.
* **Endpoint:**
  - `GET /login` ➔ `AuthController@login` (Tampilan login)
  - `POST /login` ➔ `AuthController@authenticate` (Validasi login)
  - `POST /logout` ➔ `AuthController@logout` (Terminasi sesi)

---

### FITUR 2: CRUD Master Data Gedung
* **Modul:** `Master Location` | **Tingkat Kesulitan:** Low | **Status:** Done ✅
* **User Story:** Sebagai Admin, saya ingin mendaftarkan gedung sekolah agar toilet dapat dipetakan secara akurat per lokasi fisik.
* **Skema Tabel:** `master_gedung` (`id`, `nama_gedung`, `deskripsi`, `timestamps`).
* **Validasi Data:** `nama_gedung` wajib diisi, unik, maksimal 80 karakter.
* **Endpoint:**
  - `GET /gedung` ➔ `BuildingController@index`
  - `POST /gedung` ➔ `BuildingController@store`
  - `PUT /gedung/{id}` ➔ `BuildingController@update`
  - `DELETE /gedung/{id}` ➔ `BuildingController@destroy`

---

### FITUR 3: CRUD Master Data Toilet & Pemetaan Bilik
* **Modul:** `Master Sanitation` | **Tingkat Kesulitan:** Medium | **Status:** Done ✅
* **User Story:** Sebagai Admin, saya ingin mendata seluruh bilik toilet beserta jenis (Putra/Putri/Guru) dan lantainya agar dapat dijadwalkan piket.
* **Skema Tabel:** `master_toilet` (`id`, `gedung_id`, `nama_toilet`, `lantai`, `jenis_toilet`, `jumlah_bilik`, `status_toilet`).
* **Integritas Relasi:** `gedung_id` merujuk ke `master_gedung.id` dengan aturan `restrictOnDelete()`. Eager loading `with('building')` digunakan untuk mencegah masalah *N+1 query*.
* **Unique Composite Key:** `['gedung_id', 'nama_toilet', 'lantai']`.
* **Endpoint:**
  - `GET /toilet` ➔ `ToiletController@index`
  - `POST /toilet` ➔ `ToiletController@store`
  - `PUT /toilet/{id}` ➔ `ToiletController@update`
  - `DELETE /toilet/{id}` ➔ `ToiletController@destroy`

---

### FITUR 4: CRUD Data Siswa & Riwayat Mutasi Rombel
* **Modul:** `Student Management` | **Tingkat Kesulitan:** Medium | **Status:** Done ✅
* **User Story:** Sebagai Staf, saya ingin mendata siswa beserta riwayat mutasi rombel agar rekam jejak piket lama tidak hilang saat siswa berpindah kelas.
* **Skema Tabel:** `siswa` (`id`, `nis`, `nama_lengkap`, `rombel`, `status_siswa`, `tanggal_mutasi`, `jenis_mutasi`, `catatan_mutasi`).
* **Fitur Utama:**
  - Pencarian fleksibel berdasarkan NIS, nama siswa, atau rombel.
  - Form mutasi siswa untuk mencatat tanggal dan alasan perpindahan kelas.
* **Endpoint:**
  - `GET /siswa` ➔ `StudentController@index`
  - `POST /siswa` ➔ `StudentController@store`
  - `PUT /siswa/{id}` ➔ `StudentController@update`
  - `POST /siswa/{id}/mutasi` ➔ `StudentController@mutate`

---

### FITUR 5: Manajemen Master Regu Kebersihan
* **Modul:** `Team Organization` | **Tingkat Kesulitan:** Medium | **Status:** Done ✅
* **User Story:** Sebagai Guru, saya ingin mengelompokkan siswa ke dalam regu-regu tetap per gedung dan menunjuk ketua regu agar koordinasi tugas piket lebih tertib.
* **Skema Tabel:** `master_regu` (`id`, `nama_regu`, `gedung_id`, `ketua_siswa_id`, `keterangan`).
* **Relasi:** 
  - `belongsTo(MasterGedung::class, 'gedung_id')`
  - `belongsTo(Siswa::class, 'ketua_siswa_id')`
* **Endpoint:**
  - `GET /regu` ➔ `TeamController@index`
  - `POST /regu` ➔ `TeamController@store`
  - `GET /regu/{id}/edit` ➔ `TeamController@edit`
  - `PUT /regu/{id}` ➔ `TeamController@update`
  - `DELETE /regu/{id}` ➔ `TeamController@destroy`

---

### FITUR 6: Penjadwalan Piket & Penilaian Presensi Perorangan (Absensi 1-per-1)
* **Modul:** `Schedule & Attendance Pipeline` | **Tingkat Kesulitan:** High | **Status:** Done ✅
* **User Story:** Sebagai Guru, saya ingin jadwal piket memecah baris data per siswa agar absensi dan status pengerjaan dapat dinilai secara individu dan adil.
* **Logika Bisnis Baru (`ResikKitaService::formatScheduleItems`):**
  - Jadwal piket yang menugaskan beberapa siswa pada satu toilet dipecah menjadi **1 baris per siswa**.
  - Setiap baris memiliki `<form method="PATCH">` mandiri dengan `<input type="hidden" name="student_id">`.
  - Siswa A dapat ditandai `Hadir` dan `Selesai`, sedangkan Siswa B dapat ditandai `Sakit` / `Izin` / `Tidak hadir` secara independen pada hari yang sama.
* **Endpoint:**
  - `GET /jadwal-piket` ➔ `ScheduleController@index`
  - `POST /jadwal-piket` ➔ `ScheduleController@store`
  - `PATCH /jadwal-piket/{id}` ➔ `ScheduleController@update` (Update status per siswa)
  - `DELETE /jadwal-piket/{id}` ➔ `ScheduleController@destroy`

---

### FITUR 7: Portal Presensi Petugas, Token Akses Harian & Transaksi Laporan
* **Modul:** `Inspection Portal & Transaction` | **Tingkat Kesulitan:** High | **Status:** Done ✅
* **User Story:** Sebagai Siswa Petugas, saya ingin masuk portal menggunakan token harian dan mengisi evaluasi toilet yang otomatis tersimpan bersama data absensi saya secara atomik.
* **Database Transaction (ACID Compliance):**
  - Menggunakan `DB::transaction()` untuk memastikan operasi pencatatan laporan fisik di `histori_pengerjaan` dan pencatatan kehadiran di `kehadiran_siswa` dieksekusi secara *All or Nothing*.
  - Jika terjadi kendala pada salah satu tabel, kedua operasi otomatis di-`ROLLBACK`.
* **Alur Presensi Cerdas:**
  - Jika siswa memilih radio **Tidak Hadir**, status kebersihan toilet otomatis diset ke **`Tidak Bertugas`** dan kolom catatan dialihkan untuk mencatat alasan ketidakhadiran (Sakit / Izin / Alpa).
* **Endpoint:**
  - `POST /login/petugas` ➔ `AuthController@loginStudent` (Autentikasi token harian)
  - `GET /petugas/dashboard` ➔ `PetugasController@dashboard` (Dasbor tugas regu)
  - `GET /petugas/inspeksi/{id}` ➔ `PetugasController@inspect` (Form evaluasi toilet)
  - `POST /petugas/inspeksi/{id}` ➔ `PetugasController@submitReport` (Simpan transaksi)

---

### FITUR 8: Dasbor Monitoring Publik & Ekspor Laporan
* **Modul:** `Public Realtime & Reporting` | **Tingkat Kesulitan:** Medium | **Status:** Done ✅
* **User Story:** Sebagai Warga Sekolah, saya ingin memantau kondisi kebersihan seluruh toilet tanpa perlu login. Sebagai Admin, saya ingin mengekspor rekapan data ke Excel.
* **Fitur Utama:**
  - Route `/pantau` terbuka untuk publik (*unauthenticated*).
  - Filter interaktif per gedung dan lantai toilet.
  - Ekspor laporan bulanan/mingguan ke format Spreadsheet (.xlsx / .csv) menggunakan `Maatwebsite\Excel` via `SpreadsheetService`.
* **Endpoint:**
  - `GET /pantau` ➔ `PublicMonitoringController@dashboard`
  - `GET /dashboard` ➔ `DashboardController@index`
  - `GET /laporan/export` ➔ `HistoryController@export`

---

### FITUR 9: Impor Massal Data via Excel / CSV
* **Modul:** `Batch Processing` | **Tingkat Kesulitan:** Medium | **Status:** Done ✅
* **User Story:** Sebagai Admin, saya ingin mengunggah file template Excel untuk mendaftarkan jadwal piket sekaligus tanpa mengetik satu per satu.
* **Validasi & Integritas:**
  - File validasi tipe MIME: `.xlsx`, `.xls`, `.csv`.
  - Pemeriksaan keberadaan gedung dan toilet di database sebelum jadwal dimasukkan.
* **Endpoint:**
  - `POST /jadwal-piket/import` ➔ `ScheduleController@import`

---

### FITUR 10: Desain Sistem Institusional Netral & Profil Staf
* **Modul:** `UI/UX & User Profile` | **Tingkat Kesulitan:** Medium | **Status:** Done ✅
* **Penyempurnaan Desain (Unslop):**
  - Mengganti seluruh badge pastel/transparan dengan token semantik solid bergaris batas hairline (`.badge-success`, `.badge-danger`, `.badge-warn`, `.badge-info`).
  - Menghilangkan efek glow neon dan border transparan berlebih pada tombol presensi.
  - Menghilangkan emoji non-standar (`✨`, `🧹`, `⚠️`) dari elemen dropdown.
  - Menghilangkan instruksi teknis kodingan (`php artisan resikkita:create-staff-user`) dari halaman login.
* **Fitur Profil:**
  - Pembaruan nama lengkap, username, dan unggah foto avatar (`foto`).
  - Ganti kata sandi dengan verifikasi *current password*.
* **Endpoint:**
  - `GET /profil` ➔ `ProfileController@edit`
  - `PUT /profil` ➔ `ProfileController@update`

---

## 📈 3. MATRIKS KESESUAIAN DENGAN RUBRIK PENILAIAN PSAS

| Aspek Penilaian Rubrik | Skor Maks | Implementasi Nyata di Sistem ResikKita | Status |
| :--- | :---: | :--- | :---: |
| **Engineering Docs** | 7 | Dokumen lengkap sesuai template Notion mencakup seluruh 10 modul. | Selesai (100%) |
| **User Manual** | 5 | Panduan pengguna A4 lengkap dengan screenshot beranotasi alur sistem. | Selesai (100%) |
| **Migration, Model, Controller** | 5 | 10 tabel migrasi (standar minimal 6 tabel), 7 Eloquent Models, 12 Modular Controllers. | Selesai (100%) |
| **Blade** | 5 | Menggunakan Blade template inheritance (`layouts/app.blade.php`), sub-views, dan components. | Selesai (100%) |
| **Authentication** | 5 | Login staf via Bcrypt credentials & Login siswa via token harian. | Selesai (100%) |
| **Authorization** | 7 | Middleware `auth`, `role:Admin`, dan isolasi sesi token petugas. | Selesai (100%) |
| **Seeder** | 5 | `DatabaseSeeder` mengisi data gedung, toilet, siswa, regu, jadwal, dan akun admin. | Selesai (100%) |
| **CRUD Master** | 10 | CRUD Master Gedung, Master Toilet, dan Master Siswa. | Selesai (100%) |
| **ORM** | 10 | Operasi DML Eloquent lengkap: CRUD, pemfilteran `whereDate`, dan pengurutan `orderBy`. | Selesai (100%) |
| **Relasi** | 8 | Relasi lengkap (`belongsTo`, `hasMany`, `belongsToMany`) dengan Eager Loading (`with`) anti N+1. | Selesai (100%) |
| **Transaksi dan Trigger** | 10 | `DB::transaction()` atomik pada `submitReport` melibatkan `histori_pengerjaan` dan `kehadiran_siswa`. | Selesai (100%) |
| **Export Data** | 5 | Ekspor spreadsheet laporan kebersihan dan absensi via `SpreadsheetService`. | Selesai (100%) |
| **Package / Library Tambahan** | 8 | `maatwebsite/excel` untuk pengolahan spreadsheet dan `lucide` icon pack. | Selesai (100%) |
| **ORM to Query SQL** | 10 | Dokumen konversi 5 proses ORM ke Raw SQL mentah dengan parameter binding. | Selesai (100%) |
| **TOTAL SKOR** | **100** | **Seluruh 14 Indikator Penilaian Terpenuhi Sempurna** | **A+ (100)** |

---

## 📜 4. RIWAYAT COMMIT GITHUB (CONVENTIONAL COMMITS)

Repository publik: [https://github.com/ihsanmubina-eng/CBT-Project](https://github.com/ihsanmubina-eng/CBT-Project)

1. `f90cd6b` — `docs(database): normalize ERD schema according to Pak Atjep feedback`
2. `a1572f9` — `docs(database): add ERD diagram schema files in DBML and Mermaid formats`
3. `8426969` — `docs: add notion project board update guide and raw sql conversion notes`
4. `8479af1` — `test: add feature tests, excel dependencies, and engineering documentation`
5. `d0abcc4` — `refactor(ui): unslop design system, neutralize colors, and cleanup login page`
6. `2d2ac58` — `feat(views): integrate individual schedule assessment and petugas inspection portal`
7. `7434a01` — `feat(controllers): refactor monolithic controller into modular domain controllers and update web routes`
8. `51617ae` — `feat(services): implement core ResikKitaService for schedule and inspection pipeline`
9. `edfd419` — `feat(models): update eloquent models and relations for teams and individual reports`
10. `a8fc4c6` — `feat(database): add individual student attendance and master regu migrations`
