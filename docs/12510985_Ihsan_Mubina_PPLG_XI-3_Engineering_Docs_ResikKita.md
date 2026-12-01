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

## 1. INFORMASI UMUM & ARSITEKTUR SISTEM

### 1.1 Deskripsi Proyek
**ResikKita** adalah aplikasi web untuk memantau kebersihan toilet dan mengelola jadwal piket sekolah menggunakan framework Laravel. Logika bisnis dipisahkan ke dalam Service Layer (`ResikKitaService`, `SpreadsheetService`) dengan pembagian controller per modul.

### 1.2 Diagram Entitas Basis Data (Entity Relationship Diagram)
Skema database telah disesuaikan dengan aturan normalisasi (3NF) sesuai arahan guru pembimbing:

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

## 2. DOKUMENTASI RINCIAN FITUR

### FITUR 1: Autentikasi Pengguna & Pembagian Hak Akses
* **Modul:** `Authentication & Security` | **Tingkat Kesulitan:** Medium | **Status:** Selesai
* **User Story:** Sebagai Guru/Staf, saya ingin masuk menggunakan akun terenkripsi agar dapat mengelola jadwal dan data kebersihan sekolah sesuai hak akses peran masing-masing.
* **Keamanan:**
  - Enkripsi kata sandi menggunakan `Bcrypt`.
  - Regenerasi session ID saat login (`$request->session()->regenerate()`) untuk mencegah *Session Fixation*.
  - Perlindungan CSRF Token pada form (`@csrf`).
  - Proteksi middleware `auth` dan pembatasan peran (`Admin`, `Guru`, `Kesiswaan`) melalui `EnsureRole`.
* **Endpoint:**
  - `GET /login` -> `AuthController@login`
  - `POST /login` -> `AuthController@authenticate`
  - `POST /logout` -> `AuthController@logout`

---

### FITUR 2: CRUD Master Data Gedung
* **Modul:** `Master Location` | **Tingkat Kesulitan:** Low | **Status:** Selesai
* **User Story:** Sebagai Admin/Kesiswaan, saya ingin mengelola data gedung sekolah agar lokasi toilet terdata per gedung.
* **Skema Tabel:** `master_gedung` (`id`, `nama_gedung`, `deskripsi`, `timestamps`).
* **Validasi Data:** `nama_gedung` wajib diisi, unik, maksimal 80 karakter.
* **Endpoint:**
  - `GET /gedung` -> `BuildingController@index`
  - `POST /gedung` -> `BuildingController@store`
  - `PUT /gedung/{id}` -> `BuildingController@update`
  - `DELETE /gedung/{id}` -> `BuildingController@destroy`

---

### FITUR 3: CRUD Master Data Toilet
* **Modul:** `Master Sanitation` | **Tingkat Kesulitan:** Medium | **Status:** Selesai
* **User Story:** Sebagai Admin/Kesiswaan, saya ingin mendata setiap toilet beserta jenis dan lantainya agar dapat dijadwalkan piket.
* **Skema Tabel:** `master_toilet` (`id`, `gedung_id`, `nama_toilet`, `lantai`, `jenis_toilet`, `jumlah_bilik`, `status_toilet`).
* **Relasi & Integritas:** `gedung_id` merujuk ke `master_gedung.id` dengan aturan `restrictOnDelete()`. Eager loading `with('building')` dipakai untuk menghindari N+1 query.
* **Unique Composite Key:** `['gedung_id', 'nama_toilet', 'lantai']`.
* **Endpoint:**
  - `GET /toilet` -> `ToiletController@index`
  - `POST /toilet` -> `ToiletController@store`
  - `PUT /toilet/{id}` -> `ToiletController@update`
  - `DELETE /toilet/{id}` -> `ToiletController@destroy`

---

### FITUR 4: CRUD Data Siswa & Riwayat Mutasi
* **Modul:** `Student Management` | **Tingkat Kesulitan:** Medium | **Status:** Selesai
* **User Story:** Sebagai Staf, saya ingin mendata siswa beserta riwayat mutasi agar rekam jejak piket sebelumnya tetap tersimpan.
* **Skema Tabel:** `siswa` (`id`, `nis`, `nama_lengkap`, `rombel`, `status_siswa`, `tanggal_mutasi`, `jenis_mutasi`, `catatan_mutasi`).
* **Fitur Utama:**
  - Pencarian berdasarkan NIS, nama siswa, atau rombel.
  - Form mutasi siswa untuk mencatat tanggal dan alasan pindah/lulus.
* **Endpoint:**
  - `GET /siswa` -> `StudentController@index`
  - `POST /siswa` -> `StudentController@store`
  - `PATCH /siswa/{id}/mutasi` -> `StudentController@archive`
  - `DELETE /siswa/{id}` -> `StudentController@destroy`

---

### FITUR 5: Manajemen Regu Rombel Kebersihan
* **Modul:** `Team Organization` | **Tingkat Kesulitan:** Medium | **Status:** Selesai
* **User Story:** Sebagai Admin/Guru, saya ingin memilih rombel dari daftar siswa aktif untuk membuat regu otomatis ke 6 gedung sekolah (1 regu 1 gedung, 6 regu per rombel) serta menunjuk ketua regu yang tersaring sesuai rombelnya.
* **Skema Tabel:** `master_regu` (`id`, `nama_regu`, `gedung_id`, `ketua_siswa_id`, `keterangan`).
* **Relasi:**
  - `belongsTo(MasterGedung::class, 'gedung_id')`
  - `belongsTo(Siswa::class, 'ketua_siswa_id')`
* **Endpoint:**
  - `GET /regu` -> `TeamController@index`
  - `POST /regu` -> `TeamController@store`
  - `GET /regu/{id}/edit` -> `TeamController@edit`
  - `PUT /regu/{id}` -> `TeamController@update`
  - `DELETE /regu/{id}` -> `TeamController@destroy`

---

### FITUR 6: Penjadwalan Piket & Presensi Perorangan
* **Modul:** `Schedule & Attendance` | **Tingkat Kesulitan:** High | **Status:** Selesai
* **User Story:** Sebagai Admin/Kesiswaan, saya ingin jadwal piket menampilkan status per siswa agar kehadiran dapat dinilai secara perorangan.
* **Logika Utama (`ResikKitaService::formatScheduleItems`):**
  - Jadwal aktif (Senin sampai Jumat) yang menugaskan beberapa siswa pada satu toilet ditampilkan per baris siswa.
  - Setiap baris memiliki form `PATCH` dengan `student_id` agar guru/kesiswaan dapat memperbarui status hadir/izin/sakit tiap siswa secara terpisah.
* **Endpoint:**
  - `GET /jadwal-piket` -> `ScheduleController@index`
  - `POST /jadwal-piket` -> `ScheduleController@store`
  - `PATCH /jadwal-piket/{id}` -> `ScheduleController@update`
  - `POST /jadwal-piket/import` -> `ScheduleController@import`

---

### FITUR 7: Portal Petugas, Token Harian & Transaksi Laporan
* **Modul:** `Inspection Portal & Transaction` | **Tingkat Kesulitan:** High | **Status:** Selesai
* **User Story:** Sebagai Siswa Petugas, saya ingin masuk menggunakan token harian dan memilih regu (beserta rombel dan gedungnya) lalu mengirim laporan kebersihan beserta presensi dalam satu transaksi database.
* **Transaksi Database:**
  - Menggunakan `DB::transaction()` agar penyimpanan evaluasi kebersihan di `histori_pengerjaan` dan kehadiran di `kehadiran_siswa` (melalui `detail_jadwal_id`) berjalan bersamaan.
  - Jika salah satu operasi gagal, transaksi otomatis di-`ROLLBACK`.
* **Alur Ketidakhadiran:**
  - Jika siswa memilih **Tidak Hadir**, status kebersihan otomatis diset menjadi `Tidak Bertugas` dan kolom catatan digunakan untuk alasan ketidakhadiran.
* **Endpoint:**
  - `POST /login/siswa` -> `AuthController@loginStudent`
  - `GET /petugas` -> `PetugasController@dashboard`
  - `GET /petugas/periksa/{schedule_id}/{student_id}` -> `PetugasController@inspectStudent`
  - `POST /petugas/laporan` -> `PetugasController@submitReport`

---

### FITUR 8: Dashboard Monitoring Publik & Ekspor Laporan
* **Modul:** `Public Monitoring & Export` | **Tingkat Kesulitan:** Medium | **Status:** Selesai
* **User Story:** Sebagai Warga Sekolah, saya ingin melihat status kebersihan toilet tanpa login. Sebagai Staf, saya ingin mengekspor data riwayat ke Excel.
* **Fitur Utama:**
  - Route `/pantau` terbuka untuk publik tanpa login.
  - Ekspor arsip dan laporan ke spreadsheet (`.xlsx`) melalui `SpreadsheetService`.
* **Endpoint:**
  - `GET /pantau` -> `PublicMonitoringController@dashboard`
  - `GET /pantau/ekspor` -> `PublicMonitoringController@exportHistory`
  - `GET /dashboard` -> `DashboardController@index`

---

### FITUR 9: Impor Massal Data via Excel / CSV
* **Modul:** `Batch Import` | **Tingkat Kesulitan:** Medium | **Status:** Selesai
* **User Story:** Sebagai Admin/Kesiswaan, saya ingin mengunggah file Excel untuk mengimpor data gedung, toilet, siswa, dan jadwal sekaligus.
* **Validasi:** Pemeriksaan tipe file (`.xlsx`, `.xls`, `.csv`) dan validasi data relasi gedung/toilet/siswa sebelum disimpan.
* **Endpoint:**
  - `POST /jadwal-piket/import` -> `ScheduleController@import`

---

### FITUR 10: Profil Staf & Tampilan Antarmuka
* **Modul:** `UI & User Profile` | **Tingkat Kesulitan:** Medium | **Status:** Selesai
* **Tampilan Antarmuka:**
  - Menggunakan warna netral dan aksen hijau institusional yang konsisten (`#1e5a44`) dengan badge semantik sederhana.
* **Fitur Profil:**
  - Pembaruan nama lengkap, username, foto profil (`foto`), dan ganti kata sandi.
* **Endpoint:**
  - `GET /profil` -> `ProfileController@show`
  - `PUT /profil` -> `ProfileController@update`
  - `PUT /profil/password` -> `ProfileController@updatePassword`

---

## 3. KESESUAIAN DENGAN RUBRIK PENILAIAN PSAS

| Aspek Penilaian Rubrik | Skor Maks | Implementasi di Sistem ResikKita | Status |
| :--- | :---: | :--- | :---: |
| **Engineering Docs** | 7 | Dokumen fitur lengkap di Notion dan berkas PDF. | Selesai |
| **User Manual** | 5 | Panduan pengguna PDF dilengkapi tangkapan layar aplikasi. | Selesai |
| **Migration, Model, Controller** | 5 | Migrasi tabel terstruktur, Eloquent Models, dan Controller per modul. | Selesai |
| **Blade** | 5 | Pewarisan layout (`layouts/app.blade.php`) dan view per halaman. | Selesai |
| **Authentication** | 5 | Login staf dengan Bcrypt dan login petugas dengan token harian. | Selesai |
| **Authorization** | 7 | Middleware `StaffAuth` dan `EnsureRole` (`Admin`, `Guru`, `Kesiswaan`). | Selesai |
| **Seeder** | 5 | `DatabaseSeeder` mengisi data gedung, toilet, siswa, regu, dan jadwal. | Selesai |
| **CRUD Master** | 10 | CRUD Master Gedung, Master Toilet, Master Regu, dan Data Siswa. | Selesai |
| **ORM** | 10 | Operasi Eloquent CRUD, pencarian, filter `whereDate`, dan pengurutan. | Selesai |
| **Relasi** | 8 | Relasi `belongsTo`, `hasMany`, `belongsToMany` dengan eager loading `with()`. | Selesai |
| **Transaksi dan Trigger** | 10 | `DB::transaction()` pada penyimpanan laporan dan presensi siswa. | Selesai |
| **Export Data** | 5 | Ekspor spreadsheet laporan dan template melalui `SpreadsheetService`. | Selesai |
| **Package / Library Tambahan** | 8 | `maatwebsite/excel` dan `lucide` icon. | Selesai |
| **ORM to Query SQL** | 10 | Dokumen konversi 5 proses ORM ke Raw SQL dengan parameter binding. | Selesai |

---

## 4. RIWAYAT COMMIT GITHUB

Repository publik: [https://github.com/ihsanmubina-eng/CBT-Project](https://github.com/ihsanmubina-eng/CBT-Project)
Seluruh perubahan aplikasi, migrasi normalisasi database, hak akses peran, seeder lapangan, dan berkas dokumentasi tercatat pada riwayat commit branch `main`.
