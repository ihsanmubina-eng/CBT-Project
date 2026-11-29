# PANDUAN PENGGUNA (USER MANUAL)
## SISTEM MONITORING KEBERSIHAN TOILET & MANAJEMEN JADWAL PIKET SEKOLAH (RESIKKITA)

**Penilaian Sumatif Akhir Semester (PSAS) Tahun Ajaran 2026/2027**  
**Program Keahlian:** Pengembangan Perangkat Lunak dan Gim (PPLG)  
**Mata Pelajaran:** Rekayasa Perangkat Lunak  

* **Nama Pengembang:** Ihsan Mubina  
* **NIS:** 12510985  
* **Kelas / Rombel:** XI PPLG 3  
* **Instansi:** SMK Wikrama Bogor  
* **Tahun:** 2026  

---

## DAFTAR ISI

1. **BAB I: PENDAHULUAN**
   - 1.1 Latar Belakang & Gambaran Sistem
   - 1.2 Tujuan & Manfaat Aplikasi
   - 1.3 Tingkatan Pengguna (Role & Hak Akses)
   - 1.4 Kebutuhan Perangkat Lunak & Spesifikasi Sistem
2. **BAB II: AKSES DAN AUTENTIKASI SISTEM**
   - 2.1 Halaman Masuk Utama (Login Guru & Staf)
   - 2.2 Halaman Masuk Petugas Piket (Token Akses Harian)
3. **BAB III: PANDUAN PENGGUNAAN PORTAL PETUGAS (SISWA PIKET)**
   - 3.1 Dasbor Tugas Piket Hari Ini
   - 3.2 Formulir Evaluasi Kondisi Toilet
   - 3.3 Alur Khusus: Siswa Tidak Hadir (Sakit / Izin / Alpa)
4. **BAB IV: PANDUAN PENGGUNAAN PANEL KELOLA ADMIN & GURU**
   - 4.1 Dasbor Statistik Kebersihan Realtime
   - 4.2 Manajemen Master Data Gedung & Toilet
   - 4.3 Manajemen Data Siswa & Catatan Mutasi
   - 4.4 Manajemen Master Regu Kebersihan
   - 4.5 Penjadwalan Piket & Absensi Perorangan (1 per 1 Siswa)
   - 4.6 Pembuatan & Pengelolaan Token Akses Harian
   - 4.7 Rekap Riwayat Laporan & Fitur Koreksi Data
   - 4.8 Ekspor & Impor Massal Data (Excel & CSV)
   - 4.9 Pengaturan Profil Akun & Keamanan
5. **BAB V: PANDUAN PORTAL MONITORING PUBLIK**
   - 5.1 Akses Halaman Monitoring Publik Tanpa Login
   - 5.2 Pemfilteran Gedung, Lantai, dan Status Kebersihan
6. **BAB VI: PANDUAN PENYELESAIAN MASALAH (TROUBLESHOOTING)**
7. **BAB VII: PENUTUP**

---

# BAB I: PENDAHULUAN

### 1.1 Latar Belakang & Gambaran Sistem
**ResikKita** adalah sistem informasi berbasis web yang dirancang khusus untuk memodernisasi tata kelola kebersihan lingkungan sekolah di SMK Wikrama Bogor, dengan fokus utama pada pemantauan kondisi toilet dan transparansi jadwal piket harian siswa. Sebelum adanya sistem ini, pencatatan jadwal dan evaluasi kebersihan dilakukan secara manual menggunakan papan tulis atau lembaran kertas yang rentan hilang, sulit diaudit, dan tidak memberikan informasi kondisi toilet terkini kepada warga sekolah.

### 1.2 Tujuan & Manfaat Aplikasi
* **Bagi Siswa Petugas Piket:** Mempermudah pelaporan hasil kerja kebersihan secara mobile dan mandiri tanpa perlu repot mencari lembar kertas absensi.
* **Bagi Guru Pembimbing & Admin:** Memberikan alat kontrol terpusat untuk memantau kehadiran siswa perorangan secara adil, mendeteksi toilet yang membutuhkan tindakan perbaikan, dan mengekspor laporan berkala ke format spreadsheet.
* **Bagi Warga Sekolah (Siswa & Guru):** Menyediakan portal monitoring publik yang dapat diakses secara terbuka untuk mengetahui toilet mana saja yang sedang bersih, sedang dibersihkan, atau sedang dalam masa perbaikan.

### 1.3 Tingkatan Pengguna (Role & Hak Akses)
1. **Administrator / Guru:** Memiliki akses penuh terhadap seluruh fitur sistem, termasuk pengelolaan master data (gedung, toilet, siswa, regu), penjadwalan piket, koreksi laporan, penerbitan token, dan ekspor laporan.
2. **Siswa Petugas Piket:** Mengakses portal inspeksi khusus menggunakan kode token harian dan nomor regu tanpa memerlukan akun username/password permanen.
3. **Pengguna Publik (Warga Sekolah):** Mengakses halaman pemantauan status toilet umum secara *read-only* tanpa perlu melakukan login.

### 1.4 Kebutuhan Perangkat Lunak & Spesifikasi Sistem
* **Peramban Web (Browser):** Google Chrome, Mozilla Firefox, Microsoft Edge, atau Safari versi terbaru.
* **Koneksi Jaringan:** Terhubung ke jaringan intranet sekolah atau internet publik.
* **Perangkat:** Komputer Desktop, Laptop, Tablet, maupun Smartphone (Antarmuka *Responsive*).

---

# BAB II: AKSES DAN AUTENTIKASI SISTEM

### 2.1 Halaman Masuk Utama (Login Guru & Staf)
Halaman autentikasi utama digunakan oleh staf pendidik dan admin sekolah untuk mengelola sistem.

![Halaman Login Sistem ResikKita](assets/01_halaman_login_dan_token.jpg)

**Langkah-langkah Masuk Guru/Staf:**
1. Buka peramban web dan ketikkan alamat: `http://localhost:8000/login` (atau alamat domain resmi sekolah).
2. Pastikan tab **Login Staf / Guru** dalam keadaan aktif.
3. Masukkan **Username** akun Anda (contoh: `admin`).
4. Masukkan **Kata Sandi** akun Anda.
5. Klik tombol **Masuk ke Panel**.
6. Sistem akan memverifikasi kredensial dan mengarahkan Anda ke Dasbor Utama Admin.

### 2.2 Halaman Masuk Petugas Piket (Token Akses Harian)
Siswa yang bertugas pada hari tersebut tidak memerlukan akun login permanen, melainkan menggunakan token harian yang diterbitkan oleh guru.

**Langkah-langkah Masuk Petugas Piket:**
1. Pada halaman login yang sama, klik tab **Login Petugas (Siswa Piket)**.
2. Masukkan **Kode Token Harian** yang diberikan oleh guru pembimbing (contoh: `PKT-1234`).
3. Pilih **Nomor Regu** yang sesuai dengan jadwal piket Anda (contoh: `Regu 1`).
4. Klik tombol **Buka Tugas Regu**.
5. Sistem memvalidasi keaktifan token pada tanggal hari ini serta jam berlakunya. Jika valid, Anda akan langsung diarahkan ke halaman pengerjaan tugas piket.

---

# BAB III: PANDUAN PENGGUNAAN PORTAL PETUGAS (SISWA PIKET)

### 3.1 Dasbor Tugas Piket Hari Ini
Setelah berhasil login menggunakan token, petugas piket akan melihat daftar toilet yang ditugaskan kepada regunya pada hari tersebut.

![Dasbor Portal Petugas Piket](assets/06_portal_inspeksi_petugas.jpg)

Pada dasbor ini ditampilkan:
* Hari piket dan minggu rotasi yang sedang aktif.
* Lokasi gedung dan nama toilet yang menjadi tanggung jawab regu.
* Daftar nama siswa anggota regu yang bertugas.
* Status pengerjaan saat ini (`Belum diperiksa` atau `Selesai`).

### 3.2 Formulir Evaluasi Kondisi Toilet
Untuk mengisi laporan kebersihan, petugas menekan tombol **Periksa Toilet**.

![Formulir Inspeksi Kebersihan Toilet](assets/07_verifikasi_presensi_siswa.jpg)

**Langkah-langkah Pengisian Laporan:**
1. **Identitas Siswa:** Pilih nama siswa yang sedang mengisi evaluasi dari daftar anggota regu.
2. **Status Kehadiran:**
   * Pilih radio button **Hadir** jika siswa masuk dan menjalankan tugas piket.
   * Pilih radio button **Tidak Hadir** jika siswa berhalangan hadir.
3. **Kondisi Kebersihan Toilet:**
   * Jika Hadir, pilih salah satu kondisi:
     - `Bersih`: Lantai kering, kloset bersih, air tersedia, dan tidak berbau.
     - `Perlu dibersihkan`: Masih kotor atau perlu penanganan tambahan.
     - `Rusak`: Terdapat fasilitas kran bocor, pintu rusak, atau kloset tersumbat.
4. **Catatan Tambahan:** Tuliskan keterangan singkat kondisi fisik toilet (misalnya: *Kran bilik 2 bocor halus*).
5. **Kirim Laporan:** Klik tombol **Simpan Laporan Kebersihan**. Laporan akan otomatis terkunci demi keamanan data dan tidak dapat dimanipulasi kembali oleh siswa.

### 3.3 Alur Khusus: Siswa Tidak Hadir (Sakit / Izin / Alpa)
Sistem ResikKita telah dilengkapi logika cerdas untuk menangani ketidakhadiran siswa:
* Ketika opsi **Tidak Hadir** dipilih, pilihan kondisi toilet otomatis dinonaktifkan dan diset menjadi **Tidak Bertugas**.
* Siswa tidak akan dinilai kebersihannya secara ambigu, melainkan statusnya tercatat sebagai `Tidak Bertugas (Absen)`.
* Kolom catatan dialihkan untuk mencatat alasan ketidakhadiran siswa.

---

# BAB IV: PANDUAN PENGGUNAAN PANEL KELOLA ADMIN & GURU

### 4.1 Dasbor Statistik Kebersihan Realtime
Dasbor admin memberikan ikhtisar visual menyeluruh mengenai kondisi sanitasi sekolah pada hari ini.

![Dasbor Utama Admin ResikKita](assets/02_dashboard_utama_admin.png)

Fitur pada Dasbor Utama:
* **Kartu Metrik (Ringkasan KPI):** Menampilkan total toilet, jumlah toilet bersih, toilet yang perlu pembersihan, toilet rusak, dan persentase kepatuhan piket.
* **Tabel Riwayat Laporan Terkini:** Memantau laporan yang baru saja dikirimkan oleh siswa, lengkap dengan waktu submit dan nama petugas.
* **Filter Tanggal:** Memungkinkan admin melihat rekaman evaluasi pada hari-hari sebelumnya.

### 4.2 Manajemen Master Data Gedung & Toilet
Admin dapat mengelola lokasi fisik sekolah melalui menu **Master Gedung** dan **Master Toilet**.

![Manajemen Master Toilet](assets/04_manajemen_master_toilet.png)

* **Tambah Gedung:** Memasukkan nama gedung baru (misal: *Gedung Graha Widya*, *Gedung Garuda*) dan deskripsinya.
* **Tambah Toilet:** Menentukan nama toilet, lantai lokasi, jenis toilet (Putra, Putri, Guru), jumlah bilik, dan status toilet (`Aktif` / `Nonaktif`).

### 4.3 Manajemen Data Siswa & Catatan Mutasi
Menu **Data Siswa** digunakan untuk mendata seluruh siswa yang berpartisipasi dalam jadwal piket kebersihan.
* Dilengkapi pencarian cepat berdasarkan NIS, Nama Lengkap, dan Rombel (Kelas).
* Tersedia pencatatan riwayat mutasi (pindah kelas atau perubahan rombel) sehingga rekam jejak piket lama tetap terjaga.

### 4.4 Manajemen Master Regu Kebersihan
Menu **Master Regu** memungkinkan pembentukan tim piket tetap per gedung.

![Manajemen Master Regu](assets/05_manajemen_master_regu.png)

* Setiap regu memiliki identitas unik, keterikatan pada satu gedung utama, dan dapat ditunjuk seorang **Ketua Regu** dari unsur siswa.
* Mempermudah distribusi pembagian tugas rotasi piket mingguan.

### 4.5 Penjadwalan Piket & Absensi Perorangan (1 per 1 Siswa)
Fitur unggulan sistem ResikKita adalah fleksibilitas penilaian presensi individu di dalam tabel jadwal piket.

![Jadwal Piket dan Absensi Perorangan](assets/03_jadwal_piket_dan_absensi.png)

**Karakteristik Modul Jadwal Piket:**
* **Tampilan Perorangan:** Setiap siswa yang bertugas ditampilkan pada **baris terpisah**, meskipun mereka berada di dalam satu regu dan toilet yang sama.
* **Absensi Mandiri:** Setiap siswa memiliki dropdown status pengerjaan (`Selesai` / `Belum diperiksa`) dan status presensi (`Hadir`, `Izin`, `Sakit`, `Tidak hadir`) dengan tombol simpan masing-masing.
* **Pencegahan Ketidakadilan:** Guru dapat mencatat Siswa A *Hadir* dan Siswa B *Sakit* pada hari yang sama secara independen.

### 4.6 Pembuatan & Pengelolaan Token Akses Harian
Untuk menjaga keamanan data dan mencegah pengisian palsu di luar jam sekolah, guru membuat token akses harian.
* Guru menentukan kode token unik (misal: `PKT-SENIN`).
* Mengatur tanggal berlaku serta jam mulai dan berakhirnya akses.
* Token dapat dinonaktifkan sewaktu-waktu dengan menekan tombol ubah status menjadi `Nonaktif`.

### 4.7 Rekap Riwayat Laporan & Fitur Koreksi Data
Guru pembimbing memiliki wewenang untuk meninjau kembali laporan pengerjaan siswa.
* Jika ada siswa yang melaporkan kondisi toilet "Bersih" padahal saat diperiksa oleh guru masih kotor, guru dapat menekan tombol **Koreksi**.
* Guru dapat mengubah status kebersihan riil serta menambahkan **Alasan Koreksi**. Riwayat koreksi akan mencatat nama guru pemeriksa dan waktu koreksi dilakukan.

### 4.8 Ekspor & Impor Massal Data (Excel & CSV)
Sistem menyediakan fasilitas transfer data massal untuk menghemat waktu input data:
* **Impor Jadwal / Siswa:** Unggah berkas Excel (`.xlsx` atau `.csv`) sesuai format template untuk memasukkan ratusan jadwal sekaligus dalam hitungan detik.
* **Ekspor Laporan:** Mengunduh rekapitulasi data kebersihan dan absensi siswa ke format spreadsheet untuk keperluan arsip laporan sekolah.

### 4.9 Pengaturan Profil Akun & Keamanan
Staf dan admin dapat memperbarui data pribadi melalui menu **Profil**.

![Profil Pengguna dan Keamanan Akun](assets/09_profil_dan_keamanan_akun.png)

* Memperbarui Nama Lengkap dan Username.
* Mengunggah foto profil / avatar staf (tersimpan aman di disk publik).
* Mengganti kata sandi akun dengan memasukkan verifikasi kata sandi lama terlebih dahulu.

---

# BAB V: PANDUAN PORTAL MONITORING PUBLIK

### 5.1 Akses Halaman Monitoring Publik Tanpa Login
Warga sekolah, tamu, dan penguji dapat melihat kondisi riil sanitasi sekolah secara langsung tanpa memerlukan akun.

![Halaman Monitoring Toilet Publik](assets/08_monitoring_toilet_publik.jpg)

* Kunjungi alamat URL: `http://localhost:8000/pantau`
* Halaman ini menampilkan papan status seluruh toilet di sekolah, mencakup nama gedung, lantai, status kebersihan terkini, dan regu yang sedang bertugas.

### 5.2 Pemfilteran Gedung, Lantai, dan Status Kebersihan
Pengguna dapat memfilter tampilan berdasarkan:
* Gedung tertentu (misal: hanya melihat Gedung Graha Widya).
* Lantai tertentu (Lantai 1, Lantai 2, Lantai 3).
* Status tertentu (melihat toilet mana saja yang membutuhkan penanganan segera).

---

# BAB VI: PANDUAN PENYELESAIAN MASALAH (TROUBLESHOOTING)

| Masalah yang Sering Muncul | Kemungkinan Penyebab | Langkah Solusi |
| :--- | :--- | :--- |
| **Token Tidak Ditemukan / Kedaluwarsa** | Siswa salah mengetikkan kode token atau jam berlaku token telah lewat. | Pastikan penulisan huruf besar/kecil sesuai dan hubungi guru pembimbing untuk memastikan jam aktif token. |
| **Tidak Bisa Menyimpan Laporan Petugas** | Siswa belum memilih status kehadiran atau jaringan terputus. | Pastikan radio button Hadir/Tidak Hadir telah dipilih, periksa koneksi Wi-Fi/data, lalu tekan tombol simpan kembali. |
| **Data Excel Gagal Diimpor** | Format kolom Excel tidak sesuai atau terdapat nama gedung yang belum terdaftar di sistem. | Daftarkan master gedung dan master toilet terlebih dahulu di sistem sebelum mengimpor jadwal piket siswa. |
| **Lupa Kata Sandi Akun Staf** | Pengguna lupa password akun login guru. | Hubungi Super Administrator sekolah untuk melakukan reset password akun melalui menu manajemen pengguna. |

---

# BAB VII: PENUTUP

Aplikasi **ResikKita** dirancang untuk menciptakan budaya kebersihan sekolah yang transparan, akuntabel, dan berbasis teknologi digital. Dengan mengikuti panduan pengguna ini, diharapkan seluruh pemangku kepentingan—mulai dari siswa petugas piket, staf pendidik, hingga pihak manajemen sekolah—dapat mengoperasikan aplikasi dengan optimal guna mewujudkan lingkungan belajar yang sehat, nyaman, dan higienis.

*Dibuat dengan penuh dedikasi untuk SMK Wikrama Bogor — Tahun Ajaran 2026/2027.*
