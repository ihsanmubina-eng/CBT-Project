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

### 1.1 Latar Belakang & Deskripsi Proyek
Pengelolaan jadwal piket toilet dan pencatatan kebersihan di SMK Wikrama Bogor sebelumnya masih dilakukan secara manual menggunakan kertas (BKP), sehingga menyulitkan rekapitulasi kehadiran petugas serta pemantauan kondisi toilet secara cepat.

**ResikKita** hadir sebagai aplikasi web berbasis Laravel untuk mendigitalisasi pengelolaan jadwal piket (Senin–Jumat), presensi petugas perorangan melalui token harian, pelaporan kondisi kebersihan toilet, serta pemantauan publik secara langsung. Logika bisnis dipisahkan ke dalam Service Layer (`ResikKitaService`, `SpreadsheetService`) dengan pembagian controller per modul.

### 1.2 Diagram Entitas Basis Data (ERD)
Skema database terdiri dari 10 tabel yang telah disesuaikan ke bentuk normal **3NF** sesuai arahan guru pembimbing:

![ERD ResikKita](erd_resikkita.png)

### 1.3 Alur Kerja Sistem (Flowchart)
Alur kerja operasional aplikasi untuk Staf (`Admin`, `Guru`, `Kesiswaan`), Siswa Petugas, dan Publik digambarkan pada bagan alir berikut:

![Flowchart Sistem ResikKita](assets/alur_program_flowchart.png)

#### Penjabaran Hak Akses Sistem (Role-Based Access Control / RBAC)
Sistem membagi hak akses menjadi **5 tingkat aktor** yang dikontrol melalui middleware `auth` dan `role:...` pada `routes/web.php`:

| Aktor / Role | Metode Masuk | Hak Akses & Wewenang Utama | Batasan |
| :--- | :--- | :--- | :--- |
| **Admin** | Login Akun (`users`) | Akses penuh seluruh modul: Manajemen User (+ jadwal hari `Senin–Jumat` & `rombel` Guru), CRUD + Import Master Gedung, Toilet, Siswa (termasuk `rayon`), Regu, Jadwal Piket, Generate Token (Semua/Per-Rombel), Rekap & PDF, History Piket, serta Koreksi Absen Lampau (`histori_pengerjaan` & `kehadiran_siswa`). | — |
| **Kesiswaan** | Login Akun (`users`) | Menu fokus monitoring & laporan: Dashboard Token/Monitoring, Profil Saya, **Rekap & Laporan PS** (filter Bulan, Minggu 1–4, Rayon, Rombel, Gedung + cetak PDF PS & PDF Jadwal Rombel), dan **History Piket** (lihat riwayat). | Tidak mengakses menu manajemen master/siswa/jadwal/regu/user dan tidak mengoreksi absen lampau (khusus Admin). |
| **Guru** | Login Akun (`users`) — wajib di `hari_piket` | Login dibatasi pada 1 jadwal `hari_piket` (`Senin–Jumat`); generate Token yang otomatis terkunci ke `users.rombel`; memantau Dashboard, **Rekap & Laporan PS**, **History Piket**, dan Profil Saya. | Diblokir di luar hari piketnya, tidak dapat membuat token lintas rombel, tidak mengakses menu Master/Koreksi. |
| **Siswa Petugas** | Portal Token Harian (`/portal`) | Memasukkan kode token aktif, memilih regu/jadwal hari ini, mengisi presensi anggota (`kehadiran_siswa`), dan mengirim laporan kebersihan (`histori_pengerjaan`). | Tidak memiliki akun login; laporan otomatis terkunci (`Terkunci`) setelah dikirim. |
| **Publik (Tamu)** | Akses Langsung (`/`) | Melihat halaman Monitor Publik status kebersihan toilet secara *real-time* (*read-only*). | Tidak dapat mengubah data, mengisi laporan, maupun mengakses halaman internal. |

---

## 2. DOKUMENTASI RINCIAN FITUR

### FITUR 1: Autentikasi Pengguna & Pembagian Hak Akses
* **Modul:** `Authentication & Security` | **Tingkat Kesulitan:** Medium | **Status:** Selesai
* **User Story:** Sebagai Guru/Staf, saya ingin masuk menggunakan akun terenkripsi agar dapat mengelola jadwal dan data kebersihan sekolah sesuai hak akses peran masing-masing.
* **Keamanan:**
  - Enkripsi kata sandi menggunakan `Bcrypt`.
  - Regenerasi session ID saat login (`$request->session()->regenerate()`) untuk mencegah *Session Fixation*.
  - Perlindungan CSRF Token pada form (`@csrf`).
  - Proteksi middleware `StaffAuth` dan pembatasan peran (`role:Admin`) melalui `EnsureRole` (khusus manajemen akun, master data, siswa, regu, jadwal, arsip mutasi, & koreksi absen lampau).
  - Pembatasan jadwal login khusus `Guru` berdasarkan kolom `users.hari_piket` (`Senin–Jumat`), serta penyaringan dropdown regu login siswa hanya untuk regu dengan jadwal `'Aktif'` hari berjalan.
* **Endpoint:**
  - `GET /login` -> `AuthController@login`
  - `POST /login` -> `AuthController@authenticate`
  - `POST /logout` -> `AuthController@logout`

---

### FITUR 2: CRUD Master Data Gedung
* **Modul:** `Master Location` | **Tingkat Kesulitan:** Low | **Status:** Selesai
* **User Story:** Sebagai Admin, saya ingin mengelola data gedung sekolah agar lokasi toilet terdata per gedung.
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
* **User Story:** Sebagai Admin, saya ingin mendata setiap toilet beserta jenis dan lantainya agar dapat dijadwalkan piket.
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
* **Skema Tabel:** `siswa` (`id`, `nis`, `nama_lengkap`, `rombel`, `rayon`, `status_siswa`, `tanggal_mutasi`, `jenis_mutasi`, `catatan_mutasi`).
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
* **User Story:** Sebagai Admin, saya ingin memilih rombel dari daftar siswa aktif untuk membuat regu otomatis ke 6 gedung sekolah (1 regu 1 gedung, 6 regu per rombel) serta menunjuk ketua regu yang tersaring sesuai rombelnya.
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
* **User Story:** Sebagai Admin, saya ingin jadwal piket menampilkan status per siswa agar kehadiran dapat dinilai secara perorangan.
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
* **User Story:** Sebagai Admin, saya ingin mengunggah file Excel/CSV untuk mengimpor data gedung, toilet, siswa (beserta kolom `rayon`), dan jadwal sekaligus.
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

### FITUR 11: Rayon Pembimbing Siswa (PS), Rekap Laporan & Ekspor PDF
* **User Story:** Sebagai Admin/Guru/Kesiswaan, saya ingin memfilter laporan berdasarkan Bulan, Minggu Ke (1–4), Rayon (40 Rayon SMK Wikrama: `Cia 1–6`, `Cib 1–4`, `Cic 1–10`, `Cis 1–7`, `Suk 1–2`, `Taj 1–6`, `Wik 1–5`), Rombel, dan Gedung, serta mencetak PDF Laporan Pembimbing Siswa (PS) per Rayon dan PDF Jadwal Piket per Rombel.
* **Implementasi Teknis:**
  - Migration `2026_12_04_000008_add_revisions_columns.php` menambahkan `siswa.rayon`, `users.hari_piket`, `users.rombel`, dan `token_akses.rombel`.
  - Konstanta `Siswa::RAYONS` mendefinisikan 40 Rayon resmi SMK Wikrama Bogor pada CRUD, Impor Siswa, serta filter laporan.
  - `GET /rekap-laporan` -> `ReportController@index` (filter dropdown `bulan`, `minggu_ke`, `rayon`, `rombel`, `gedung_id` + kartu ringkasan).
  - `GET /rekap-laporan/ps-pdf` -> `ReportController@exportPsPdf` menggunakan `barryvdh/laravel-dompdf` (`resources/views/pdf/laporan-ps.blade.php`) ukuran A4 Landscape.
  - `GET /rekap-laporan/rombel-pdf` -> `ReportController@exportRombelPdf` (`resources/views/pdf/jadwal-rombel.blade.php`) ukuran A4 Portrait.

### FITUR 12: History Piket, Koreksi Absen Lampau & Peningkatan UX Portal
* **User Story:** Sebagai Staf, saya ingin meninjau riwayat piket & absensi lampau per Bulan dan Minggu, dan sebagai Admin saya dapat mengoreksi absen/kebersihan lampau disertai alasan wajib yang tercatat di audit trail.
* **Implementasi Teknis:**
  - `GET /histori-piket` -> `HistoryController@piket` (filter dropdown `bulan` & `minggu_ke`, terbuka untuk `Admin`, `Guru`, `Kesiswaan`).
  - `PATCH /histori-piket/{id}` -> `HistoryController@updatePiket` (dikunci middleware `role:Admin`), memperbarui `histori_pengerjaan` (`status_kebersihan`, `catatan`, `dikoreksi_oleh`, `alasan_koreksi`, `waktu_koreksi`), `detail_jadwal`, dan `kehadiran_siswa` dalam `DB::transaction`.
  - Token Harian di Dashboard Admin/Guru mendukung pengikatan per `rombel` (`token_akses.rombel`, otomatis terkunci bagi `Guru`), tombol **Salin Kode Token** & **Salin Pesan WA**, filter dropdown regu siswa hanya untuk regu jadwal aktif hari ini, tampilan daftar petugas siswa dalam format tabel (`petugas/dashboard.blade.php`), serta dukungan responsif mobile `@media (max-width: 768px)` (`public/css/app.css`).

## 3. KESESUAIAN DENGAN RUBRIK PENILAIAN PSAS

| Aspek Penilaian Rubrik | Skor Maks | Implementasi di Sistem ResikKita | Status |
| :--- | :---: | :--- | :---: |
| **Engineering Docs** | 7 | Dokumen fitur lengkap di Notion dan berkas PDF. | Selesai |
| **User Manual** | 5 | Panduan pengguna PDF dilengkapi tangkapan layar aplikasi. | Selesai |
| **Migration, Model, Controller** | 5 | Migrasi tabel terstruktur, Eloquent Models, dan Controller per modul. | Selesai |
| **Blade** | 5 | Pewarisan layout (`layouts/app.blade.php`) dan view per halaman. | Selesai |
| **Authentication** | 5 | Login staf dengan Bcrypt dan login petugas dengan token harian. | Selesai |
| **Authorization** | 7 | Middleware `StaffAuth` dan `EnsureRole` (`role:Admin` untuk manajemen penuh & koreksi), plus pembatasan `hari_piket` & `rombel` Guru dan filter 4-menu untuk `Guru`/`Kesiswaan`. | Selesai |
| **Seeder** | 5 | `DatabaseSeeder` mengisi data gedung, toilet, siswa, regu, dan jadwal. | Selesai |
| **CRUD Master** | 10 | CRUD Master Gedung, Master Toilet, Master Regu, dan Data Siswa. | Selesai |
| **ORM** | 10 | Operasi Eloquent CRUD, pencarian, filter `whereDate`, dan pengurutan. | Selesai |
| **Relasi** | 8 | Relasi `belongsTo`, `hasMany`, `belongsToMany` dengan eager loading `with()`. | Selesai |
| **Transaksi dan Trigger** | 10 | `DB::transaction()` pada penyimpanan laporan dan presensi siswa. | Selesai |
| **Export Data** | 5 | Ekspor spreadsheet laporan dan template melalui `SpreadsheetService`. | Selesai |
| **Package / Library Tambahan** | 8 | `openspout/openspout` (Import/Export XLSX & CSV), `barryvdh/laravel-dompdf` (Cetak PDF Laporan PS per Rayon & Jadwal per Rombel), DataTables, dan Lucide Icons. | Selesai |
| **ORM to Query SQL** | 10 | Dokumen konversi 7 proses ORM ke Raw SQL dengan parameter binding. | Selesai |

---

## 4. RIWAYAT COMMIT GITHUB

Repository publik: [https://github.com/ihsanmubina-eng/CBT-Project](https://github.com/ihsanmubina-eng/CBT-Project)
Seluruh perubahan aplikasi, migrasi normalisasi database, hak akses peran, seeder lapangan, dan berkas dokumentasi tercatat pada riwayat commit branch `main`.
