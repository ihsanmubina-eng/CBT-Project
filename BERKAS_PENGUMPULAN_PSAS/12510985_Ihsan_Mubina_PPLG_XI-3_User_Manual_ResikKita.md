# MANUAL BOOK (BUKU PANDUAN PENGGUNA)
## APLIKASI RESIKKITA - MONITORING KEBERSIHAN TOILET & JADWAL PIKET

**Penilaian Sumatif Akhir Semester (PSAS) Tahun Ajaran 2026/2027**  
**Program Keahlian:** Pengembangan Perangkat Lunak dan Gim (PPLG)  
**Mata Pelajaran:** Rekayasa Perangkat Lunak  

* **Nama:** Ihsan Mubina  
* **NIS:** 12510985  
* **Rombel:** PPLG XI-3  
* **Sekolah:** SMK Wikrama Bogor  
* **Tahun:** 2026  

---

## KATA PENGANTAR

Puji syukur ke hadirat Allah SWT atas rahmat dan karunia-Nya sehingga Buku Panduan Pengguna (*User Manual*) aplikasi **ResikKita** ini dapat diselesaikan dengan baik.

ResikKita adalah aplikasi web yang dibuat untuk mempermudah pengelolaan piket toilet di lingkungan SMK Wikrama Bogor. Dengan sistem ini, pembagian jadwal piket, presensi siswa petugas, hingga pemantauan kondisi kebersihan toilet dapat dilakukan secara transparan dan terdata rapi tanpa lembaran kertas manual.

Buku panduan ini disusun sebagai pedoman praktis bagi seluruh pengguna sistem, mulai dari Administrator, Guru Pembina, Siswa Petugas Piket, hingga Warga Sekolah. Semoga panduan ini bermanfaat untuk mendukung terciptanya lingkungan sekolah yang bersih, sehat, dan nyaman.

*Bogor, 30 November 2026*  
**Ihsan Mubina**

---

## DAFTAR ISI

* **KATA PENGANTAR** ..................................................................................... 2
* **DAFTAR ISI** .......................................................................................... 3
* **DESKRIPSI SISTEM & HAK AKSES PENGGUNA** ..................................................... 4
* **BAGAN ALUR KERJA APLIKASI (FLOWCHART)** ................................................... 5
* **PANDUAN ANTARMUKA APLIKASI**
  * 1. Halaman Login User
    * a. Login Staf / Guru ....................................................................... 6
    * b. Login Petugas (Siswa Piket) & Logout ................................................. 7
  * 2. Panel Admin & Guru
    * a. Dashboard Utama Admin & Token Harian .................................................. 8
    * b. Data Master Gedung ..................................................................... 9
    * c. Data Master Toilet .................................................................... 10
    * d. Data Master Regu Kebersihan ........................................................... 11
    * e. Data Siswa & Manajemen Mutasi ........................................................ 12
    * f. Pengaturan Jadwal Piket & Siklus ...................................................... 13
    * g. Histori Data & Mutasi Kesiswaan ....................................................... 14
    * h. Profil Pengguna & Keamanan Akun ....................................................... 15
  * 3. Portal Petugas Siswa
    * a. Dashboard Tugas Regu Hari Ini ......................................................... 16
    * b. Formulir Inspeksi Toilet & Presensi ................................................... 17
  * 4. Halaman Monitoring Publik
    * Monitoring Toilet Publik & Ekspor Data ................................................... 18
* **TANYA JAWAB KENDALA (TROUBLESHOOTING) & PENUTUP** .......................................... 19

---

## DESKRIPSI SISTEM & HAK AKSES PENGGUNA

### 1. Deskripsi Aplikasi
**ResikKita** adalah sistem informasi berbasis web yang mengelola operasional piket toilet sekolah secara otomatis. Sistem ini mencakup pembagian jadwal rotasi harian, absensi kehadiran siswa perorangan, pelaporan kondisi fasilitas toilet, hingga pemantauan status kebersihan oleh publik sekolah secara realtime.

### 2. Hak Akses Pengguna (User Roles)
Sistem memiliki 3 tingkat hak akses pengguna:
1. **Administrator & Guru**:
   * Masuk melalui akun staf (Username & Password).
   * Berwenang mengelola data master gedung, master toilet, data regu, roster siswa, pengaturan siklus jadwal piket, generator token harian, dan arsip mutasi.
2. **Siswa Petugas Piket**:
   * Masuk tanpa password, cukup menggunakan **Kode Token Harian** dari guru dan memilih **Nomor Regu**.
   * Berwenang mengisi presensi kehadiran dan mengirim laporan kebersihan toilet yang ditugaskan hari ini.
3. **Publik (Warga Sekolah)**:
   * Mengakses halaman `/pantau` secara langsung tanpa perlu login.
   * Dapat melihat status penugasan piket dan kondisi kebersihan toilet hari ini.

---

## BAGAN ALUR KERJA APLIKASI (FLOWCHART)

Alur kerja operasional sistem ResikKita digambarkan pada bagan alir berikut:

![Bagan Alur Program](assets/alur_program_flowchart.png)

---

## PANDUAN ANTARMUKA APLIKASI

### 1. Login User

#### a. Login Staf / Guru
Halaman login digunakan oleh Admin dan Guru untuk masuk ke panel utama aplikasi:

![Login Staf](assets/annotated_01_halaman_login_staf.png)

* Buka web browser (disarankan Google Chrome) lalu akses alamat `http://localhost:8000/login`.
* Klik tab **Admin / Guru** (1) untuk memilih mode login staf.
* Masukkan **Username** akun Anda (2) (contoh: `admin`).
* Masukkan **Password** akun Anda (3) (contoh: `admin123`).
* Klik tombol **Masuk ke Panel** (4) untuk masuk ke Dasbor Utama.

---

#### b. Login Petugas (Siswa Piket)
Digunakan oleh siswa yang bertugas piket hari ini menggunakan kode token yang dibagikan guru:

![Login Siswa](assets/annotated_02_halaman_login_petugas.png)

* Klik tab **Piket siswa** (1) pada halaman login.
* Masukkan **Kode dari guru** (2) yang masih aktif hari ini (contoh: `PKT-SENIN`).
* Pilih nomor **Regu piket** (3) tempat Anda bertugas (contoh: `Regu 1`).
* Klik tombol **Lihat tugas regu** (4) untuk membuka daftar tugas kebersihan.

**Logout Sistem:**  
Untuk keluar dari akun, klik tombol **Keluar** di pojok kanan atas layar.

---

### 2. Panel Admin & Guru

#### a. Dashboard Utama Admin & Token Harian
Menampilkan ringkasan data operasional harian dan pembuatan token akses siswa:

![Dashboard Admin](assets/annotated_03_dashboard_utama_admin.png)

* **Kode Akses Piket Siswa (1)**: Menampilkan kode token aktif hari ini untuk dibagikan ke siswa piket.
* **Tombol Ganti Token (2)**: Digunakan untuk membuat kode token baru jika jadwal token berganti.
* **Statistik Piket (3)**: Menampilkan jumlah tugas piket hari ini, toilet selesai, dan total lokasi toilet.
* **Tabel Jadwal Piket (4)**: Daftar tugas piket yang sedang berjalan hari ini beserta lokasi dan statusnya.

---

#### b. Data Master Gedung
Digunakan untuk mengelola gedung sekolah sebagai induk lokasi toilet:

![Master Gedung](assets/annotated_04_manajemen_master_gedung.png)

* **Form Tambah Gedung (1)**: Masukkan nama gedung dan deskripsi, lalu klik tombol **+ Simpan Gedung**.
* **Impor Gedung (2)**: Area untuk mengunggah file Excel / CSV data gedung secara massal.
* **Tabel Gedung (3)**: Menampilkan seluruh data gedung terdaftar dan jumlah toilet di dalamnya.
* **Tombol Edit & Hapus (4)**: Mengubah informasi gedung atau menghapus data gedung sekolah.

---

#### c. Data Master Toilet
Digunakan untuk mendata toilet di setiap gedung dan lantai:

![Master Toilet](assets/annotated_05_manajemen_master_toilet.png)

* **Statistik Toilet (1)**: Ringkasan total toilet sekolah, toilet aktif, toilet rusak, dan total bilik.
* **Form Tambah Toilet (2)**: Pilih gedung, lantai, jenis toilet, jumlah bilik, lalu klik **+ Tambah Toilet**.
* **Impor Toilet (3)**: Area untuk mengunggah data toilet banyak sekaligus via spreadsheet.
* **Tabel Toilet (4)**: Daftar seluruh toilet beserta rincian bilik dan status operasionalnya.

---

#### d. Data Master Regu Kebersihan
Digunakan untuk membagi kelompok regu piket per gedung binaan:

![Master Regu](assets/annotated_06_manajemen_master_regu.png)

* **Form Tambah Regu (1)**: Masukkan nama regu, pilih gedung binaan, ketua regu, lalu klik **+ Simpan Master Regu**.
* **Informasi Relasi Regu (2)**: Penjelasan prinsip 1 regu bertanggung jawab pada 1 wilayah gedung sekolah.
* **Tabel Daftar Regu (3)**: Menampilkan seluruh kelompok regu piket, gedung, dan nama ketua siswa.
* **Tombol Edit & Hapus (4)**: Mengubah nama/ketua regu atau menghapus regu piket.

---

#### e. Data Siswa & Manajemen Mutasi
Digunakan untuk mengelola roster siswa yang bertugas piket:

![Data Siswa](assets/annotated_07_manajemen_data_siswa.png)

* **Form Tambah Siswa (1)**: Masukkan NIS, nama lengkap siswa, rombel, lalu klik **Simpan Data Siswa**.
* **Impor Siswa (2)**: Tombol untuk mengunggah roster siswa dari file Excel / CSV sekolah.
* **Tabel Roster Siswa (3)**: Menampilkan daftar seluruh siswa, status keaktifan, dan total riwayat piket.
* **Tombol Mutasi (4)**: Mengarsipkan siswa yang pindah atau lulus tanpa menghapus riwayat piket lamanya.

---

#### f. Pengaturan Jadwal Piket & Siklus
Digunakan untuk mengatur rotasi jadwal piket 4 mingguan dan pembagian toilet:

![Jadwal Piket](assets/annotated_08_jadwal_piket_dan_absensi.png)

* **Pilihan Jadwal (1)**: Pilih hari piket (Senin-Minggu), minggu rotasi (1-4), nomor regu, gedung, dan toilet.
* **Tombol Simpan (2)**: Klik tombol **Simpan Jadwal** untuk mengesahkan penugasan baru.
* **Upload Jadwal Semester (3)**: Area untuk mengaktifkan jadwal 1 semester langsung via file Excel.
* **Tabel Siklus Aktif (4)**: Daftar jadwal penugasan perorangan lengkap dengan status kehadiran masing-masing siswa.

---

#### g. Histori Data & Mutasi Kesiswaan
Digunakan untuk memantau arsip siswa mutasi dan lulus dengan integritas database tetap terjaga:

![Histori Data](assets/annotated_09_rekap_riwayat_dan_koreksi.png)

* **Tombol Ekspor Arsip (1)**: Mengunduh data siswa mutasi dan riwayat penugasan ke format Excel (.xlsx).
* **Statistik Arsip (2)**: Ringkasan total siswa yang diarsipkan dan total riwayat tugas yang tetap tersimpan.
* **Tabel Arsip Siswa (3)**: Menampilkan data mutasi siswa dilengkapi tombol untuk memulihkan (*restore*) kembali ke aktif.

---

#### h. Profil Pengguna & Keamanan Akun
Digunakan untuk mengelola informasi akun staf dan kata sandi login:

![Profil Staf](assets/annotated_10_profil_dan_keamanan_akun.png)

* **Foto Avatar & Identitas (1)**: Menampilkan foto profil, username, peran (*role*), dan ringkasan aktivitas akun.
* **Form Informasi Profil (2)**: Mengubah nama lengkap dan username akun, lalu klik **Simpan Perubahan Profil**.
* **Form Keamanan Akun (3)**: Mengganti kata sandi login dengan mengisi password saat ini dan password baru.

---

### 3. Portal Petugas Siswa

#### a. Dashboard Tugas Regu Hari Ini
Setelah login dengan token, siswa melihat wilayah gedung dan toilet yang harus dibersihkan:

![Dashboard Petugas](assets/annotated_11_portal_petugas_hari_ini.png)

* **Wilayah Tugas & Status (1)**: Informasi gedung penugasan regu dan jumlah toilet yang sudah selesai dibersihkan.
* **Pilih Lokasi Toilet (2)**: Menu *dropdown* untuk memilih ruangan toilet yang sedang diperiksa.
* **Nama Siswa Bertugas (3)**: Kartu penugasan perorangan bagi anggota regu yang bertugas di toilet tersebut.
* **Tombol Isi Presensi (4)**: Klik tombol pada kartu nama Anda untuk membuka formulir pemeriksaan kebersihan.

---

#### b. Formulir Inspeksi Toilet & Presensi
Digunakan siswa untuk mengisi bukti kehadiran dan kondisi toilet sekolah:

![Formulir Inspeksi](assets/annotated_12_formulir_inspeksi_toilet.png)

1. Periksa **Identitas Siswa & Lokasi (1)** untuk memastikan Anda mengisi formulir atas nama yang benar.
2. Tentukan status kehadiran pada **Status Kehadiran Siswa (2)** (*Hadir* atau *Tidak Hadir*).
3. Pilih status kebersihan pada **Kondisi Kebersihan Toilet (3)** (*Bersih*, *Perlu dibersihkan*, atau *Rusak*).
4. Tulis catatan pada **Catatan Pemeriksaan (4)** apabila ada fasilitas atau keran air yang rusak.
5. Klik tombol **Kirim & Kunci Laporan (5)**. Laporan kebersihan dan presensi otomatis terkunci.

---

### 4. Halaman Monitoring Publik

#### Monitoring Toilet Publik & Ekspor Data
Halaman ini dapat diakses secara bebas oleh seluruh warga sekolah melalui alamat `http://localhost:8000/pantau`:

![Monitoring Publik](assets/annotated_13_monitoring_toilet_publik.png)

* **Tombol Masuk Staf (1)**: Pintasan cepat bagi guru atau admin untuk berpindah ke halaman login.
* **Judul Monitoring (2)**: Menampilkan tanggal hari ini dan total penugasan piket yang sedang berjalan.
* **Tabel Monitoring (3)**: Daftar realtime seluruh penugasan piket per siswa, rombel, gedung, dan toilet.
* **Status Piket & Kehadiran (4)**: Indikator langsung apakah siswa hadir dan apakah toilet sudah selesai dibersihkan.

---

## TANYA JAWAB KENDALA (TROUBLESHOOTING) & PENUTUP

### Tanya Jawab Kendala (Troubleshooting)
| Kendala | Penyebab | Solusi Praktis |
| :--- | :--- | :--- |
| **Token Tidak Dikenali** | Salah ketik huruf atau jam berlaku token telah berakhir. | Pastikan huruf kapital sesuai (contoh: `PKT-SENIN`) atau minta token baru ke guru piket. |
| **Gagal Menyimpan Laporan** | Pilihan kehadiran belum dicentang atau koneksi internet terputus. | Pastikan radio *Hadir/Tidak Hadir* terpilih, periksa jaringan Wi-Fi, lalu klik kirim ulang. |
| **Gedung Tidak Bisa Dihapus** | Masih terdapat data toilet aktif yang terhubung pada gedung tersebut. | Hapus atau pindahkan data toilet di gedung tersebut terlebih dahulu, baru hapus gedung. |
| **File Excel Gagal Diimpor** | Urutan atau nama kolom tidak sesuai dengan template sistem. | Unduh file contoh melalui tombol *Template Excel*, isi data sesuai format, lalu unggah kembali. |
| **Lupa Password Staf** | Lupa kata sandi akun login panel admin/guru. | Hubungi Super Administrator sekolah untuk melakukan reset password akun Anda. |

### Penutup
Buku Panduan Pengguna (*User Manual*) aplikasi **ResikKita** ini disusun sebagai panduan operasional resmi dalam pelaksanaan Penilaian Sumatif Akhir Semester (PSAS) Tahun Ajaran 2026/2027 di SMK Wikrama Bogor.

Semoga aplikasi ini dapat terus dikembangkan dan bermanfaat secara berkelanjutan dalam menjaga kebersihan lingkungan sekolah, melatih kedisiplinan siswa, dan mewujudkan fasilitas sekolah yang bersih dan berbudaya lingkungan.

*SMK Wikrama Bogor — Dibuat untuk Indonesia.*
