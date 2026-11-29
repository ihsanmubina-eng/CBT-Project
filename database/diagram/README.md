# 🗄️ Database Schema & ERD - ResikKita CBT Project

Dokumen dan kode diagram Entity Relationship Diagram (ERD) untuk sistem **ResikKita**.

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
| 2 | `siswa` | Data master siswa sekolah & catatan mutasi. | `master_regu`, `detail_jadwal`, `kehadiran_siswa` |
| 3 | `master_gedung` | Data master gedung sekolah. | `master_toilet`, `master_regu` |
| 4 | `master_toilet` | Data master bilik/toilet per gedung & lantai. | `master_gedung`, `jadwal_piket` |
| 5 | `master_regu` | Manajemen regu kebersihan dan ketua siswa. | `master_gedung`, `siswa`, `jadwal_piket` |
| 6 | `token_akses` | Token verifikasi harian petugas piket. | `users`, `histori_pengerjaan` |
| 7 | `jadwal_piket` | Penjadwalan piket regu per hari dan toilet. | `master_toilet`, `master_regu`, `detail_jadwal` |
| 8 | `detail_jadwal` | Pemetaan anggota siswa ke jadwal piket. | `jadwal_piket`, `siswa` |
| 9 | `kehadiran_siswa` | Log presensi harian siswa sekolah. | `siswa` |
| 10 | `histori_pengerjaan` | Laporan evaluasi kebersihan per siswa & toilet. | `jadwal_piket`, `token_akses`, `siswa`, `users` |
