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

Puji syukur ke hadirat Allah SWT atas rahmat dan karunia-Nya sehingga Buku Panduan Pengguna (User Manual) aplikasi **ResikKita** ini dapat diselesaikan dengan baik.

ResikKita adalah aplikasi web yang dibuat untuk membantu pengelolaan piket toilet di SMK Wikrama Bogor. Dengan aplikasi ini, pencatatan jadwal dan kondisi kebersihan toilet tidak lagi memakai kertas manual, kehadiran siswa tercatat lebih jelas, dan kondisi toilet sekolah dapat dipantau langsung secara online.

Buku panduan ini dibuat sebagai petunjuk penggunaan aplikasi bagi admin, guru, siswa petugas piket, dan warga sekolah. Semoga panduan ini bermanfaat untuk mendukung kebersihan di lingkungan sekolah kita.

*Bogor, 30 November 2026*  
**Ihsan Mubina**

---

## DAFTAR ISI

* **KATA PENGANTAR** ..................................................................................... 2
* **DAFTAR ISI** ............................................................................................. 3
* **Aplikasi ResikKita** .................................................................................... 4
* **User / Pengguna Aplikasi** ............................................................................ 4
* **Alur Program (Flowchart)** ........................................................................... 5
* **Interface Aplikasi** ................................................................................... 6
  * 1. Login User ........................................................................................ 6
  * 2. Logout Sistem .................................................................................... 7
  * 3. User Admin & Guru ............................................................................... 8
    * a. Dashboard Admin & Token ....................................................................... 8
    * b. Data Master Gedung ............................................................................. 9
    * c. Data Master Toilet ............................................................................. 10
    * d. Data Master Regu ............................................................................... 11
    * e. Data Siswa & Mutasi ............................................................................ 12
    * f. Jadwal Piket & Absensi Perorangan .............................................................. 13
    * g. Rekap Riwayat Laporan & Koreksi ................................................................ 14
    * h. Profil Pengguna & Ganti Password ............................................................... 15
  * 4. User Siswa Petugas ............................................................................... 16
    * a. Dashboard Tugas Regu Hari Ini ................................................................. 16
    * b. Formulir Inspeksi Toilet & Presensi ............................................................ 17
  * 5. User Publik (Warga Sekolah) ..................................................................... 18
    * a. Monitoring Toilet Publik (/pantau) ............................................................. 18
    * b. Ekspor Laporan Excel / CSV ..................................................................... 18
* **Troubleshooting (Tanya Jawab Kendala)** .............................................................. 19
* **Penutup** ............................................................................................ 19

---

## Aplikasi ResikKita

**ResikKita** adalah aplikasi web untuk memantau kebersihan toilet dan mengatur jadwal piket siswa di SMK Wikrama Bogor.

Tujuan utama aplikasi ini:
* **Untuk Siswa:** Mempermudah lapor kebersihan dan absensi langsung lewat HP pakai token harian tanpa repot cari lembar kertas.
* **Untuk Guru:** Memantau jadwal piket, mengecek kehadiran siswa per orang secara adil, dan mengoreksi laporan jika kondisi toilet belum bersih.
* **Untuk Warga Sekolah:** Menyediakan halaman pantau publik agar semua orang tahu toilet mana yang bersih dan siap dipakai.

---

## User / Pengguna Aplikasi

Aplikasi ResikKita memiliki 4 level pengguna:
1. **Admin:** Mengelola semua master data (gedung, toilet, regu, siswa), mengatur jadwal piket, akun staf, dan ekspor laporan.
2. **Guru Piket:** Membuat token harian, memantau piket harian, absensi siswa, dan mengoreksi laporan jika diperlukan.
3. **Siswa Petugas (Piket):** Masuk menggunakan token harian untuk mengisi laporan kebersihan toilet dan kehadiran anggota regu.
4. **Publik (Warga Sekolah):** Melihat status kebersihan toilet di halaman `/pantau` tanpa perlu login.

---

## Alur Program (Flowchart)

Alur kerja aplikasi ResikKita dapat dilihat pada diagram berikut:

![Flowchart Alur Program](assets/alur_program_flowchart.png)

**Langkah Alur Program:**
1. Pengguna membuka web ResikKita di browser.
2. Pilih login sesuai peran:
   * **Staf / Guru:** Masukkan username dan password untuk masuk ke Dashboard Admin.
   * **Siswa Piket:** Masukkan kode token harian dan pilih regu untuk masuk ke Portal Petugas.
   * **Publik:** Langsung buka menu `/pantau` tanpa login.
3. Staf mengelola data dan jadwal, sedangkan siswa piket mengisi kondisi kebersihan toilet dan absensi.
4. Data otomatis tersimpan ke database dan status toilet langsung ter-update di halaman publik.

---

## Interface Aplikasi

### 1. Login User

Halaman login digunakan untuk masuk ke dalam sistem. Terdapat dua pilihan tab login:

#### a. Login Staf / Guru
Digunakan oleh admin dan guru untuk masuk ke panel utama:
* Klik tab **Admin / Guru** (1).
* Masukkan **Username** (2) (contoh: `admin`).
* Masukkan **Password** (3) (contoh: `admin123`).
* Klik tombol **Masuk ke Panel** (4).

![Login Staf](assets/annotated_01_halaman_login_staf.png)

#### b. Login Petugas (Siswa Piket)
Digunakan oleh siswa yang bertugas piket hari ini:
* Klik tab **Piket siswa** (1).
* Masukkan **Kode Token Harian** dari guru (2) (contoh: `PKT-SENIN`).
* Pilih **Nomor Regu** yang bertugas (3) (contoh: `Regu 1`).
* Klik tombol **Buka Tugas Regu** (4).

![Login Siswa](assets/annotated_02_halaman_login_petugas.png)

---

### 2. Logout Sistem
Untuk keluar dari akun, klik foto profil di pojok kanan atas, lalu pilih **Keluar (Logout)**.

---

### 3. User Admin & Guru

#### a. Dashboard Utama Admin & Generator Token
Halaman dashboard menampilkan ringkasan data hari ini:
* **Kartu Statistik (1):** Menampilkan total toilet, toilet bersih, toilet kotor, dan toilet rusak.
* **Generator Token (2):** Digunakan guru untuk membuat kode token harian siswa piket.
* **Tabel Laporan Terkini (3):** Daftar laporan kebersihan yang baru saja masuk dari siswa.

![Dashboard Admin](assets/annotated_03_dashboard_utama_admin.png)

#### b. Data Master Gedung
Digunakan untuk mengelola data gedung sekolah:
* Klik **Tambah Gedung** (1) untuk menambah data gedung baru.
* Klik **Import Massal** (2) untuk upload banyak gedung lewat file CSV/Excel.
* **Tabel Gedung (3)** menampilkan nama gedung dan jumlah toilet di dalamnya.
* Tombol **Edit dan Hapus** (4) untuk mengubah atau menghapus data gedung.

![Master Gedung](assets/annotated_04_manajemen_master_gedung.png)

#### c. Data Master Toilet
Digunakan untuk mendata toilet di setiap gedung dan lantai:
* Klik **Tambah Toilet** (1) untuk menambah toilet baru (pilih gedung, lantai, jenis toilet, dan jumlah bilik).
* Gunakan **Filter Gedung** (2) untuk memilih gedung tertentu.
* **Tabel Toilet (3)** menampilkan rincian toilet dan status aktif/rusak.
* Tombol **Edit dan Hapus** (4) untuk mengubah data atau menonaktifkan toilet.

![Master Toilet](assets/annotated_05_manajemen_master_toilet.png)

#### d. Data Master Regu
Digunakan untuk mengatur pembagian regu piket per gedung:
* Klik **Tambah Regu** (1) untuk membuat regu baru dan memilih ketua regu.
* **Tabel Regu (2)** menampilkan nama regu, gedung binaan, dan ketua siswa.
* Tombol **Edit dan Hapus** (3) untuk mengubah data atau menghapus regu.

![Master Regu](assets/annotated_06_manajemen_master_regu.png)

#### e. Data Siswa & Manajemen Mutasi
Digunakan untuk mengelola data siswa yang ikut jadwal piket:
* Klik **Tambah Siswa / Import** (1) untuk input siswa manual atau via file Excel.
* Kolom **Cari Siswa** (2) untuk mencari nama atau NIS.
* **Filter Rombel** (3) untuk menyaring siswa per kelas.
* Tombol **Mutasi** (4) untuk mengarsipkan siswa yang pindah/lulus tanpa menghapus riwayat piket lamanya.

![Data Siswa](assets/annotated_07_manajemen_data_siswa.png)

#### f. Jadwal Piket & Absensi Perorangan (1 per 1 Siswa)
Digunakan untuk mengatur jadwal piket harian dan absensi siswa per orang:
* Pilih **Hari dan Minggu** (1) untuk melihat jadwal yang aktif.
* Klik **Tambah Penugasan** (2) untuk memasukkan jadwal baru.
* **Daftar Siswa (3)** menampilkan siswa per baris terpisah agar penilaian adil.
* **Dropdown Presensi & Simpan (4)** untuk menandai kehadiran siswa (Hadir, Izin, Sakit, Alpa) perorangan.

![Jadwal Piket](assets/annotated_08_jadwal_piket_dan_absensi.png)

#### g. Rekap Riwayat Laporan & Koreksi
Digunakan guru untuk memeriksa dan mengoreksi laporan kebersihan siswa:
* Pilih **Filter Tanggal** (1) untuk melihat riwayat hari tertentu.
* **Tabel Riwayat (2)** memuat nama toilet, tanggal, dan status dari siswa.
* Klik tombol **Koreksi** (3) jika kondisi asli di toilet berbeda dengan yang dilaporkan siswa, lalu tulis alasan koreksinya.

![Riwayat Laporan](assets/annotated_09_rekap_riwayat_dan_koreksi.png)

#### h. Profil Pengguna & Keamanan Akun
Digunakan untuk mengubah data akun staf:
* Klik **Unggah Foto** (1) untuk mengganti foto profil/avatar.
* Form **Identitas Akun** (2) untuk mengubah nama lengkap dan username.
* Form **Ganti Password** (3) untuk mengganti kata sandi login.

![Profil Pengguna](assets/annotated_10_profil_dan_keamanan_akun.png)

---

### 4. User Siswa Petugas (Piket)

#### a. Dashboard Tugas Regu Hari Ini
Setelah masuk pakai token, siswa melihat tugas piketnya hari ini:
* **Status Token & Regu (1):** Menampilkan token aktif dan nomor regu.
* **Daftar Toilet (2):** Toilet yang harus dibersihkan hari ini.
* Klik tombol **Periksa Toilet** (3) untuk mengisi laporan kebersihan.

![Dashboard Siswa](assets/annotated_11_portal_petugas_hari_ini.png)

#### b. Formulir Inspeksi Toilet & Presensi Siswa
Digunakan siswa untuk mengirim laporan kondisi toilet dan absensi:
1. Pilih nama kamu di **Nama Siswa** (1).
2. Pilih **Kehadiran** (2) (Hadir / Tidak Hadir).
3. Pilih **Kondisi Toilet** (3) (Bersih, Perlu Tindakan, atau Rusak).
4. Isi **Catatan** (4) jika ada bagian toilet yang rusak.
5. Klik **Simpan Laporan Kebersihan** (5). Laporan akan otomatis tersimpan dan terkunci.

![Formulir Inspeksi](assets/annotated_12_formulir_inspeksi_toilet.png)

---

### 5. User Publik (Warga Sekolah)

#### Monitoring Toilet Publik (/pantau) & Ekspor Data
Halaman ini bisa dibuka siapa saja tanpa login di `http://localhost:8000/pantau`:
* **Judul Monitoring (1):** Status pemantauan toilet sekolah.
* **Grafik Kebersihan (2):** Perbandingan toilet bersih vs kotor hari ini.
* **Daftar Toilet (3):** Status realtime seluruh toilet di tiap gedung.
* Klik **Ekspor Data** (4) untuk mendownload rekap laporan ke Excel/CSV.

![Monitoring Publik](assets/annotated_13_monitoring_toilet_publik.png)

---

## Troubleshooting (Tanya Jawab Kendala)

| Kendala | Penyebab | Solusi |
| :--- | :--- | :--- |
| **Token tidak bisa dipakai** | Salah ketik huruf atau jam token sudah lewat. | Pastikan huruf kapital sesuai (contoh: `PKT-SENIN`) atau minta token baru ke guru. |
| **Laporan tidak bisa disimpan** | Belum pilih status kehadiran atau internet putus. | Pilih radio Hadir/Tidak Hadir, cek koneksi, lalu klik simpan lagi. |
| **Gedung tidak bisa dihapus** | Masih ada data toilet di dalam gedung tersebut. | Hapus dulu toilet yang ada di gedung itu, baru hapus gedungnya. |
| **File Excel gagal di-import** | Format kolom tidak sesuai template. | Klik tombol "Unduh Template", isi datanya sesuai contoh, lalu upload ulang. |
| **Lupa password staf** | Lupa kata sandi akun login. | Minta Super Admin sekolah untuk mereset password akun kamu. |

---

## Penutup

Buku panduan ini dibuat agar mempermudah penggunaan aplikasi **ResikKita** di SMK Wikrama Bogor. Semoga aplikasi ini bisa membantu menjaga fasilitas toilet sekolah tetap bersih, nyaman, dan jadwal piket berjalan dengan tertib.

*SMK Wikrama Bogor &bull; 2026*
