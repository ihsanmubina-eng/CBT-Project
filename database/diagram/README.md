# 🗄️ Database Schema & ERD (Ternormalisasi) - ResikKita CBT Project

Dokumen dan kode diagram Entity Relationship Diagram (ERD) untuk sistem **ResikKita**, disesuaikan dengan prinsip normalisasi database (2NF/3NF) berdasarkan arahan Pak Atjep Rahmat.

---

## 📌 Catatan Normalisasi (Saran Pak Atjep Rahmat)

1. **Tabel `jadwal_piket`:**
   - Kolom `nama_regu` telah dihapus karena redundan; nama regu diambil secara dinamis melalui foreign key `regu_id` ke tabel `master_regu`.
2. **Tabel `histori_pengerjaan`:**
   - Kolom `toilet_id` telah dihapus karena ketergantungan transitif (*transitive dependency*); lokasi toilet sudah tercatat di `jadwal_piket` (`jadwal_id -> toilet_id`).
3. **Pemisahan Presensi & Evaluasi Kebersihan:**
   - Kolom `status_kehadiran` pada `histori_pengerjaan` dihapus agar data evaluasi toilet murni dan tidak bentrok.
   - Presensi siswa dicatat secara terpisah pada tabel `kehadiran_siswa`, terhubung langsung melalui `detail_jadwal_id` (mengikat jadwal dan siswa yang bertugas).

---

## 📁 Berkas Diagram yang Tersedia

1. **`database_schema.dbml` (Database Markup Language)**
   - Format standar industri untuk visualisasi skema database.
   - **Cara Pakai:** Buka [dbdiagram.io](https://dbdiagram.io), tempelkan isi berkas ini untuk merender ERD visual secara interaktif dan dapat diekspor menjadi format PNG / PDF.

2. **`database_schema.mmd` (Mermaid.js Diagram)**
   - Format diagram markdown interaktif.
   - **Cara Pakai:** Dapat disisipkan langsung ke halaman **Notion** (blok `/code` dengan bahasa `Mermaid`) atau GitHub Markdown untuk merender ERD langsung di dalam dokumen.

---

## 📊 Rangkuman Tabel & Entitas Database

| No | Nama Tabel | Keterangan Entitas | Relasi Utama |
| :---: | :--- | :--- | :--- |
| 1 | `users` | Akun staf, guru, dan admin sistem. | `token_akses`, `histori_pengerjaan` |
| 2 | `siswa` | Data master siswa sekolah & catatan mutasi. | `master_regu`, `detail_jadwal` |
| 3 | `master_gedung` | Data master gedung sekolah. | `master_toilet`, `master_regu` |
| 4 | `master_toilet` | Data master bilik/toilet per gedung & lantai. | `master_gedung`, `jadwal_piket` |
| 5 | `master_regu` | Manajemen regu kebersihan dan ketua siswa. | `master_gedung`, `siswa`, `jadwal_piket` |
| 6 | `token_akses` | Token verifikasi harian petugas piket. | `users`, `histori_pengerjaan` |
| 7 | `jadwal_piket` | Penjadwalan piket regu per hari dan toilet (tanpa redundansi nama_regu). | `master_toilet`, `master_regu`, `detail_jadwal` |
| 8 | `detail_jadwal` | Pemetaan anggota siswa ke jadwal piket. | `jadwal_piket`, `siswa`, `kehadiran_siswa` |
| 9 | `kehadiran_siswa` | Log presensi kehadiran siswa piket per penugasan (`detail_jadwal_id`). | `detail_jadwal` |
| 10 | `histori_pengerjaan` | Laporan evaluasi kebersihan per jadwal (tanpa redundansi toilet_id & presensi). | `jadwal_piket`, `token_akses`, `siswa`, `users` |
