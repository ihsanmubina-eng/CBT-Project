# MANUAL BOOK (BUKU PANDUAN PENGGUNA)
## SISTEM MONITORING KEBERSIHAN TOILET & MANAJEMEN JADWAL PIKET (RESIKKITA)

**Penilaian Sumatif Akhir Semester (PSAS) Tahun Ajaran 2026/2027**  
**Program Keahlian:** Pengembangan Perangkat Lunak dan Gim (PPLG)  
**Mata Pelajaran:** Rekayasa Perangkat Lunak  

* **Nama Pengembang:** Ihsan Mubina  
* **NIS:** 12510985  
* **Kelas / Rombel:** PPLG XI-3  
* **Instansi:** SMK Wikrama Bogor  
* **Tahun:** 2026  

---

## KATA PENGANTAR

Puji dan syukur senantiasa kita panjatkan kehadirat Allah SWT atas limpahan rahmat, taufik, serta hidayah-Nya sehingga **Buku Panduan Pengguna (User Manual) Aplikasi ResikKita - Sistem Monitoring Kebersihan Toilet & Manajemen Jadwal Piket Sekolah** ini dapat diselesaikan dengan baik dan tepat waktu.

ResikKita merupakan sistem informasi berbasis web yang dikembangkan khusus untuk mendukung tata kelola lingkungan higienis di SMK Wikrama Bogor melalui digitalisasi pencatatan jadwal piket siswa, verifikasi presensi perorangan, dan pemantauan kondisi fasilitas sanitasi secara transparan. Sebelum kehadiran sistem ini, proses penjadwalan dan evaluasi kebersihan dilakukan secara konvensional menggunakan lembaran kertas atau papan pengumuman yang rentan rusak, sulit diaudit, dan tidak memberikan visualisasi status kebersihan secara realtime kepada warga sekolah.

Melalui aplikasi ResikKita, siswa petugas piket dapat memasukkan laporan kondisi toilet secara cepat menggunakan token akses harian terenkripsi, guru pembimbing dapat melakukan verifikasi dan koreksi data kebersihan dengan akuntabel, serta warga sekolah dapat melihat papan pemantauan kebersihan publik kapan saja.

Buku panduan ini disusun secara runtut dan sistematis sebagai panduan teknis operasional bagi seluruh tingkatan pengguna dalam memanfaatkan fitur-fitur aplikasi ResikKita. Setiap tahapan dilengkapi dengan deskripsi fungsi, instruksi terstruktur, dan dokumentasi tangkapan layar antarmuka beranotasi penomoran untuk memudahkan pemahaman.

Semoga Buku Panduan Pengguna ini dapat memberikan manfaat optimal dalam mendukung budaya bersih dan tertib di lingkungan SMK Wikrama Bogor.

*Bogor, 30 November 2026*  
**Ihsan Mubina (12510985)**

---

## DAFTAR ISI

* **KATA PENGANTAR**
* **DAFTAR ISI**
* **Aplikasi ResikKita**
* **User / Pengguna Aplikasi**
* **Alur Program (Flowchart)**
* **Interface Aplikasi:**
  * 1. Register & Autentikasi Pengguna
  * 2. Login User (Login Staf & Login Siswa Petugas)
  * 3. Logout Sistem
  * 4. User Admin & Guru
    * a. Dashboard Utama Admin & Generator Token
    * b. Data Master Gedung
    * c. Data Master Toilet
    * d. Data Master Regu Kebersihan
    * e. Data Siswa & Manajemen Mutasi
    * f. Jadwal Piket & Absensi Perorangan (1 per 1 Siswa)
    * g. Rekap Riwayat Laporan & Fitur Koreksi
    * h. Profil Pengguna & Keamanan Akun
  * 5. User Siswa Petugas (Piket)
    * a. Dashboard Tugas Regu Hari Ini
    * b. Formulir Inspeksi Toilet & Presensi Siswa
  * 6. User Publik (Warga Sekolah)
    * a. Halaman Monitoring Toilet Publik (/pantau)
    * b. Ekspor Laporan Excel & CSV
* **Troubleshooting (Penyelesaian Masalah)**
* **Penutup**

---

## Aplikasi ResikKita

**ResikKita** adalah aplikasi berbasis web yang dirancang untuk mendukung manajemen kebersihan lingkungan sekolah secara terstruktur, transparan, dan terintegrasi di SMK Wikrama Bogor. Aplikasi ini hadir untuk menjawab tantangan tata kelola fasilitas sanitasi sekolah melalui pemantauan jadwal piket siswa, perekaman presensi kehadiran mandiri, dan pelaporan kondisi toilet secara langsung di lapangan.

Aplikasi ini mencatat seluruh alur kebersihan sekolah: mulai dari penugasan regu piket per toilet, penerbitan token harian guru, input kondisi kebersihan oleh siswa bertugas, verifikasi dan koreksi oleh guru pembimbing, hingga penyajian grafik statistik transparansi publik melalui dashboard pemantauan live.

Dengan adanya ResikKita, pengelolaan kebersihan di sekolah menjadi lebih tertib, adil (bebas dari pembebanan tugas sepihak), serta terdokumentasi rapi dalam basis data yang dapat diekspor kapan saja ke format spreadsheet Excel/CSV.

---

## User / Pengguna Aplikasi

Aplikasi ResikKita mempunyai 4 tingkatan level pengguna (*user roles*):

1. **User Administrator (Admin):**  
   Memiliki hak akses penuh untuk mengelola master data (gedung, toilet, regu, siswa), mengatur rotasi jadwal piket, menerbitkan token akses, mengoreksi laporan, mengelola akun staf, dan mengekspor seluruh data transaksi.
2. **User Guru Piket:**  
   Memiliki wewenang untuk menerbitkan token harian, memantau pengerjaan kebersihan seluruh toilet secara berkala, memverifikasi presensi kehadiran siswa, dan melakukan koreksi catatan kebersihan jika ditemukan ketidaksesuaian kondisi fisik di lapangan.
3. **User Siswa Petugas (Piket):**  
   Mengakses portal pengerjaan tugas menggunakan kode token harian aktif dan nomor regu tanpa memerlukan akun permanen, untuk melaporkan kondisi toilet yang menjadi tanggung jawabnya serta mencatat kehadiran anggota regu.
4. **User Publik (Warga Sekolah & Tamu):**  
   Dapat mengakses papan informasi monitoring kebersihan `/pantau` secara bebas tanpa perlu login (*read-only*) untuk mengetahui kondisi toilet terkini.

---

## Alur Program (Flowchart)

Alur program kerja pada aplikasi ResikKita digambarkan melalui diagram alur (*flowchart*) berikut:

![Diagram Alur Program ResikKita](assets/alur_program_flowchart.png)

### Penjelasan Tahapan Alur Program:
1. **Titik Mulai (Start):** Pengguna mengakses web browser dan membuka sistem ResikKita.
2. **Pemilihan Jalur Akses:**
   * **Jalur Staf / Guru:** Pengguna membuka tab *Admin / Guru*, memasukkan username dan password. Sistem memverifikasi hash kata sandi (Bcrypt). Jika valid, staf masuk ke *Dashboard Utama Admin*.
   * **Jalur Siswa Petugas:** Pengguna membuka tab *Piket Siswa*, menginputkan kode token harian dan memilih nomor regu. Sistem memvalidasi tanggal aktif dan jam berlaku token. Jika sah, siswa masuk ke *Portal Petugas Piket*.
   * **Jalur Warga Publik:** Pengguna langsung membuka rute `/pantau` tanpa proses autentikasi untuk memantau status toilet sekolah.
3. **Penyimpanan Transaksi Database:**
   Seluruh input evaluasi toilet dan presensi kehadiran dikunci menggunakan transaksi database atomik (`DB::transaction()`) agar integritas data tetap konsisten tanpa risiko rekaman ganda atau data korup.
4. **Selesai (End):** Sesi tersimpan aman dan laporan siap diakses publik serta diekspor ke format Excel/CSV.

---

## Interface Aplikasi

### 1. Register & Autentikasi Pengguna
Pada sistem ResikKita, pendaftaran akun staf (*Register*) dikelola secara terpusat oleh Super Administrator melalui menu Manajemen Pengguna untuk menjamin keamanan dan mencegah pembuatan akun liar tanpa otorisasi sekolah. Siswa piket tidak memerlukan registrasi akun, melainkan menggunakan mekanisme *Token Akses Harian*.

---

### 2. Login User
Halaman login digunakan untuk memverifikasi hak akses pengguna ke dalam sistem. Terdapat dua antarmuka login yang terintegrasi dalam satu tampilan:

#### a. Halaman Login Staf / Guru
Digunakan oleh Admin dan Guru untuk mengelola data operasional sistem.

![Halaman Login Staf](assets/annotated_01_halaman_login_staf.png)

**Langkah-langkah Login Staf:**
* Buka web browser (disarankan Google Chrome) dan akses alamat: `http://localhost:8000/login`.
* Klik tab **Admin / Guru** (1) untuk memastikan form staf aktif.
* Masukkan **Username** akun Anda (2) (contoh: `admin`).
* Masukkan **Kata Sandi** akun Anda (3) (contoh: `admin123`).
* Klik tombol **Masuk ke Panel** (4). Sistem akan memverifikasi kredensial dan mengarahkan Anda ke Dasbor Utama Admin.

#### b. Halaman Login Petugas (Siswa Piket)
Digunakan oleh siswa yang bertugas piket hari ini menggunakan kode token harian.

![Halaman Login Petugas Siswa](assets/annotated_02_halaman_login_petugas.png)

**Langkah-langkah Login Siswa:**
* Klik tab **Piket Siswa** (1).
* Masukkan **Kode Token Harian** (2) yang diberikan guru pembimbing (contoh: `PKT-SENIN`).
* Pilih **Nomor Regu** (3) yang sesuai dengan regu piket Anda (contoh: `Regu 1`).
* Klik tombol **Buka Tugas Regu** (4). Sistem memvalidasi status token dan membuka portal tugas hari ini.

---

### 3. Logout Sistem
Untuk keluar dari sesi sistem secara aman dan meregenerasi token CSRF:
* Klik tombol profil di pojok kanan atas layar navigasi.
* Pilih opsi **Keluar (Logout)**. Sesi akan dihancurkan seketika dan browser diarahkan kembali ke halaman login.

---

### 4. User Admin & Guru

Halaman Admin dan Guru digunakan untuk mengelola seluruh data master dan operasional kebersihan sekolah:

#### a. Dashboard Utama Admin & Generator Token
Menyajikan ikhtisar kondisi sanitasi sekolah secara komprehensif pada hari ini.

![Dashboard Utama Admin](assets/annotated_03_dashboard_utama_admin.png)

* **Kartu Ringkasan Metrik (1):** Menampilkan total toilet terdaftar, jumlah toilet berstatus bersih, perlu tindakan pembersihan, toilet rusak, dan persentase kepatuhan piket.
* **Generator Token Harian (2):** Tombol dan form cepat untuk menerbitkan kode token akses harian baru bagi siswa piket.
* **Tabel Riwayat Laporan Terkini (3):** Memantau laporan kebersihan yang baru saja dikirimkan oleh siswa secara langsung.

---

#### b. Data Master Gedung
Digunakan untuk mendata nama-nama gedung fisik sekolah di SMK Wikrama Bogor.

![Manajemen Master Gedung](assets/annotated_04_manajemen_master_gedung.png)

* **Tombol Tambah Gedung (1):** Klik untuk membuka modal input nama gedung baru beserta deskripsinya.
* **Tombol Unduh Template & Import Massal (2):** Digunakan untuk mengunduh format berkas CSV dan mengunggah puluhan data gedung sekaligus.
* **Tabel Daftar Gedung (3):** Menampilkan seluruh gedung yang terdaftar beserta relasi jumlah toilet di dalamnya.
* **Tombol Aksi Edit & Hapus (4):** Digunakan untuk mengubah informasi gedung atau menghapus gedung yang belum memiliki data toilet terkait.

---

#### c. Data Master Toilet
Digunakan untuk mengelola unit toilet di setiap gedung dan lantai.

![Manajemen Master Toilet](assets/annotated_05_manajemen_master_toilet.png)

* **Tombol Tambah Toilet (1):** Klik untuk menambahkan toilet baru (menentukan nama toilet, lantai, jenis toilet, dan kapasitas bilik).
* **Filter Gedung (2):** Mempermudah penyaringan data toilet berdasarkan lokasi gedung tertentu.
* **Tabel Rincian Toilet (3):** Menampilkan detail unit toilet, lantai, peruntukan (Laki-laki/Perempuan/Guru), dan status operasional.
* **Aksi Edit & Hapus (4):** Memperbarui parameter toilet atau menonaktifkan status toilet yang sedang dalam renovasi.

---

#### d. Data Master Regu Kebersihan
Digunakan untuk mengelompokkan siswa ke dalam tim piket per gedung.

![Manajemen Master Regu](assets/annotated_06_manajemen_master_regu.png)

* **Tombol Tambah Regu (1):** Klik untuk membuat regu baru, menetapkan gedung penugasan, dan memilih Ketua Regu dari siswa.
* **Tabel Data Regu (2):** Menampilkan nomor regu, lokasi gedung binaan, dan nama ketua siswa penanggung jawab.
* **Aksi Kelola Regu (3):** Mengubah pembagian gedung regu atau memperbarui ketua regu.

---

#### e. Data Siswa & Manajemen Mutasi
Digunakan untuk mengelola direktori siswa dan mencatat mutasi/kelulusan secara aman.

![Manajemen Data Siswa](assets/annotated_07_manajemen_data_siswa.png)

* **Tombol Tambah & Import Siswa (1):** Menambahkan data siswa satu per satu atau import massal via file spreadsheet CSV/Excel.
* **Pencarian Cepat (2):** Mencari data siswa berdasarkan NIS atau Nama Lengkap secara realtime.
* **Filter Rombel (3):** Menyaring siswa berdasarkan kelas/rombel (contoh: `PPLG XI-3`).
* **Tombol Mutasi Siswa (4):** Mengarsipkan siswa yang pindah atau lulus tanpa menghapus riwayat piket masa lalu (*soft-mutation*).

---

#### f. Jadwal Piket & Absensi Perorangan (1 per 1 Siswa)
Fitur unggulan untuk mengatur penugasan piket dan absensi siswa secara adil dan terpisah.

![Jadwal Piket dan Absensi Perorangan](assets/annotated_08_jadwal_piket_dan_absensi.png)

* **Filter Hari & Minggu (1):** Memilih hari penugasan (Senin–Minggu) dan rotasi minggu (Minggu 1–4).
* **Tombol Tambah Jadwal (2):** Menetapkan penugasan toilet baru untuk regu dan anggota siswa tertentu.
* **Baris Siswa Terpisah (3):** Setiap siswa ditampilkan pada baris tersendiri agar penilaian kebersihan dan kehadiran bersifat objektif.
* **Selector Presensi & Tombol Simpan (4):** Dropdown untuk mencatat status presensi (*Hadir*, *Izin*, *Sakit*, *Alpa*) perorangan dengan tombol simpan langsung.

---

#### g. Rekap Riwayat Laporan & Fitur Koreksi
Memfasilitasi audit dan verifikasi silang terhadap laporan pengerjaan siswa.

![Rekap Riwayat Laporan dan Koreksi](assets/annotated_09_rekap_riwayat_dan_koreksi.png)

* **Filter Tanggal (1):** Menentukan rentang tanggal laporan yang ingin ditinjau.
* **Tabel Evaluasi Toilet (2):** Memuat tanggal pengerjaan, nama toilet, pelapor, dan status kebersihan yang dilaporkan siswa.
* **Tombol Koreksi Guru (3):** Digunakan guru untuk mengoreksi laporan siswa yang tidak sesuai dengan kondisi lapangan nyata disertai catatan alasan koreksi.

---

#### h. Profil Pengguna & Keamanan Akun
Memungkinkan pengguna staf memperbarui informasi profil dan sandi akun.

![Profil Pengguna dan Keamanan Akun](assets/annotated_10_profil_dan_keamanan_akun.png)

* **Unggah Foto Profil (1):** Mengunggah foto formal staf sebagai avatar akun sistem.
* **Ubah Identitas Akun (2):** Mengubah nama lengkap dan username staf.
* **Ganti Kata Sandi (3):** Memperbarui password akun dengan verifikasi sandi lama terlebih dahulu demi keamanan data.

---

### 5. User Siswa Petugas (Piket)

#### a. Dashboard Tugas Regu Hari Ini
Setelah login menggunakan token, petugas melihat tugas kebersihan toilet yang menjadi tanggung jawabnya.

![Dashboard Tugas Petugas Hari Ini](assets/annotated_11_portal_petugas_hari_ini.png)

* **Status Token & Regu (1):** Menampilkan konfirmasi keaktifan token harian dan nomor regu yang sedang bertugas.
* **Kartu Toilet Ditugaskan (2):** Rincian toilet yang harus diperiksa dan dibersihkan pada hari ini.
* **Daftar Petugas Bertugas (3):** Menampilkan nama-nama anggota regu yang dijadwalkan hadir.
* **Tombol Periksa Toilet (4):** Klik untuk membuka formulir inspeksi kondisi toilet dan presensi kehadiran.

---

#### b. Formulir Inspeksi Toilet & Presensi Siswa
Digunakan untuk memasukkan laporan kebersihan dan verifikasi kehadiran secara serempak.

![Formulir Inspeksi Toilet](assets/annotated_12_formulir_inspeksi_toilet.png)

* **Pilihan Siswa Pemeriksa (1):** Memilih nama siswa yang sedang mengisi evaluasi dari dropdown anggota regu.
* **Status Presensi Siswa (2):** Memilih opsi kehadiran (*Hadir*, *Izin*, *Sakit*, *Alpa*).
* **Kondisi Kebersihan Toilet (3):** Menentukan kondisi toilet (*Bersih*, *Perlu Tindakan*, atau *Rusak*).
* **Catatan Lapangan (4):** Menuliskan keterangan tambahan kondisi fisik (contoh: *Kran bilik 2 bocor halus*).
* **Tombol Simpan Laporan (5):** Menyimpan evaluasi secara atomik ke database. Laporan otomatis terkunci untuk mencegah manipulasi lanjutan.

---

### 6. User Publik (Warga Sekolah)

#### a. Halaman Monitoring Toilet Publik (/pantau)
Dapat diakses oleh seluruh warga sekolah dan tamu tanpa memerlukan login di URL: `http://localhost:8000/pantau`.

![Monitoring Toilet Publik](assets/annotated_13_monitoring_toilet_publik.png)

* **Papan Judul Pemantauan (1):** Judul informasi resmi monitoring sanitasi sekolah SMK Wikrama Bogor.
* **Statistik Kebersihan Realtime (2):** Diagram persentase kondisi toilet bersih vs perlu tindakan.
* **Grid Status Toilet (3):** Kartu status seluruh unit toilet per gedung dan lantai secara transparan.
* **Tombol Ekspor Laporan (4):** Tombol untuk mengunduh seluruh rekap riwayat evaluasi ke format spreadsheet Excel/CSV.

---

## Troubleshooting (Penyelesaian Masalah)

| Kendala yang Terjadi | Kemungkinan Penyebab | Tindakan Solusi |
| :--- | :--- | :--- |
| **Kode Token Ditolak / Tidak Ditemukan** | Siswa salah mengetikkan karakter token atau jam berlaku token telah terlewat. | Pastikan format huruf kapital tepat (contoh: `PKT-SENIN`) dan tanyakan jam aktif token kepada guru pembimbing. |
| **Tidak Bisa Menyimpan Evaluasi Toilet** | Siswa belum memilih status kehadiran atau jaringan lokal terputus. | Pastikan opsi kehadiran dan kondisi toilet sudah dicentang, periksa sinyal Wi-Fi, lalu tekan simpan kembali. |
| **Gedung Tidak Bisa Dihapus** | Gedung masih memiliki unit toilet aktif yang terdaftar di dalamnya. | Hapus atau pindahkan unit-unit toilet pada gedung terkait terlebih dahulu (*foreign key restriction*). |
| **Gagal Mengimpor Berkas CSV** | Format header CSV tidak sesuai template atau terdapat karakter koma yang salah. | Gunakan fitur "Unduh Template Resmi" pada menu terkait dan pastikan pengisian sesuai contoh kolom. |
| **Lupa Password Akun Staf** | Staf lupa kata sandi akun login. | Hubungi Super Administrator sekolah untuk melakukan reset password melalui menu Manajemen Pengguna. |

---

## Penutup

Buku Panduan Pengguna (**Manual Book**) aplikasi **ResikKita** ini disusun sebagai standarisasi operasional dalam pemanfaatan teknologi informasi untuk pemantauan fasilitas kebersihan di lingkungan SMK Wikrama Bogor. Diharapkan seluruh pemangku kepentingan dapat mengoperasikan sistem dengan mudah, tertib, dan optimal demi mewujudkan lingkungan belajar yang sehat, higienis, dan nyaman bagi seluruh warga sekolah.

*Dibuat untuk SMK Wikrama Bogor — Penilaian Sumatif Akhir Semester (PSAS) RPL 2026/2027.*
