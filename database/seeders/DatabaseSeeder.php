<?php

namespace Database\Seeders;

use App\Models\DetailJadwal;
use App\Models\JadwalPiket;
use App\Models\MasterGedung;
use App\Models\MasterRegu;
use App\Models\MasterToilet;
use App\Models\Siswa;
use App\Models\TokenAkses;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Default
        $admin = User::firstOrCreate(['username' => 'admin'], [
            'nama_lengkap' => 'Administrator ResikKita',
            'password' => 'admin123',
            'role' => 'Admin',
        ]);

        // 2. Master Gedung (Sesuai Data Lapangan SMK Wikrama Bogor)
        $g1 = MasterGedung::firstOrCreate(['nama_gedung' => 'Gedung Mewah'], [
            'deskripsi' => 'Gedung utama pembelajaran dan ruang kelas'
        ]);
        $g2 = MasterGedung::firstOrCreate(['nama_gedung' => 'Gedung Pajajaran 1'], [
            'deskripsi' => 'Gedung pembelajaran dan area praktik siswa'
        ]);
        $g3 = MasterGedung::firstOrCreate(['nama_gedung' => 'Gedung Pajajaran 2'], [
            'deskripsi' => 'Gedung pembelajaran lanjutan'
        ]);
        $g4 = MasterGedung::firstOrCreate(['nama_gedung' => 'Gedung Siliwangi'], [
            'deskripsi' => 'Gedung ruang kelas dan kegiatan siswa'
        ]);
        $g5 = MasterGedung::firstOrCreate(['nama_gedung' => 'Gedung Cinema'], [
            'deskripsi' => 'Area ruang multimedia dan cinema'
        ]);
        $g6 = MasterGedung::firstOrCreate(['nama_gedung' => 'Gedung RPS'], [
            'deskripsi' => 'Ruang Praktik Siswa (RPS)'
        ]);

        // 3. Master Toilet (Format: WC PUTRA/PUTRI <GEDUNG> LANTAI <X> PINTU <Y>)
        $toilets = [
            ['gedung_id' => $g1->id, 'nama_toilet' => 'WC PUTRI MEWAH LANTAI 1 PINTU 2', 'lantai' => 'Lantai 1', 'jenis_toilet' => 'Wanita', 'jumlah_bilik' => 2, 'status_toilet' => 'Aktif'],
            ['gedung_id' => $g1->id, 'nama_toilet' => 'WC PUTRA MEWAH LANTAI 2 PINTU 1', 'lantai' => 'Lantai 2', 'jenis_toilet' => 'Pria', 'jumlah_bilik' => 4, 'status_toilet' => 'Aktif'],
            ['gedung_id' => $g2->id, 'nama_toilet' => 'WC PUTRA PAJAJARAN 1 LANTAI 4 PINTU 1', 'lantai' => 'Lantai 4', 'jenis_toilet' => 'Pria', 'jumlah_bilik' => 2, 'status_toilet' => 'Aktif'],
            ['gedung_id' => $g3->id, 'nama_toilet' => 'WC PUTRI PAJAJARAN 2 LANTAI 1 PINTU 2', 'lantai' => 'Lantai 1', 'jenis_toilet' => 'Wanita', 'jumlah_bilik' => 2, 'status_toilet' => 'Aktif'],
            ['gedung_id' => $g4->id, 'nama_toilet' => 'WC PUTRI SILIWANGI LANTAI 1 PINTU 1', 'lantai' => 'Lantai 1', 'jenis_toilet' => 'Wanita', 'jumlah_bilik' => 3, 'status_toilet' => 'Aktif'],
            ['gedung_id' => $g5->id, 'nama_toilet' => 'WC PUTRA CINEMA PINTU 2', 'lantai' => 'Lantai 1', 'jenis_toilet' => 'Pria', 'jumlah_bilik' => 2, 'status_toilet' => 'Aktif'],
            ['gedung_id' => $g6->id, 'nama_toilet' => 'WC PUTRA RPS PINTU 4', 'lantai' => 'Lantai 1', 'jenis_toilet' => 'Pria', 'jumlah_bilik' => 4, 'status_toilet' => 'Aktif'],
        ];

        $toiletModels = [];
        foreach ($toilets as $t) {
            $toiletModels[] = MasterToilet::firstOrCreate([
                'gedung_id' => $t['gedung_id'],
                'nama_toilet' => $t['nama_toilet'],
                'lantai' => $t['lantai'],
            ], $t);
        }

        // 4. Data Siswa (Sesuai Jadwal Piket WC Putra & Putri)
        $studentsData = [
            ['nis' => '12510997', 'nama_lengkap' => 'Jasmine Gassania Hasiq', 'rombel' => 'DKV XI-1'],
            ['nis' => '12511236', 'nama_lengkap' => 'Nadzifa Irsyaliza', 'rombel' => 'DKV XI-3'],
            ['nis' => '12511116', 'nama_lengkap' => 'M Lutfi Rojabi', 'rombel' => 'HTL XI-1'],
            ['nis' => '12511034', 'nama_lengkap' => 'Lexa Rama Danifa', 'rombel' => 'HTL XI-1'],
            ['nis' => '12510919', 'nama_lengkap' => 'Dimas Yuda Andressa', 'rombel' => 'HTL XI-1'],
            ['nis' => '12510781', 'nama_lengkap' => 'Achmad Alfath', 'rombel' => 'HTL XI-1'],
            ['nis' => '12511423', 'nama_lengkap' => 'Zhabir Naufal Dewantara', 'rombel' => 'PPLG XI-2'],
            ['nis' => '12511097', 'nama_lengkap' => "M De'Ar Rabbani", 'rombel' => 'PPLG XI-2'],
        ];

        $studentModels = [];
        foreach ($studentsData as $s) {
            $studentModels[] = Siswa::firstOrCreate(['nis' => $s['nis']], $s);
        }

        // 5. Master Regu (1 Regu = 1 Gedung, 6 Regu = 1 Rombel)
        $regu1 = MasterRegu::firstOrCreate([
            'nama_regu' => 'Regu 1',
            'gedung_id' => $g1->id,
        ], [
            'ketua_siswa_id' => $studentModels[2]->id, // M Lutfi Rojabi (HTL XI-1)
            'keterangan' => 'Bertanggung jawab atas kebersihan seluruh WC di Gedung Mewah',
        ]);

        $regu2 = MasterRegu::firstOrCreate([
            'nama_regu' => 'Regu 2',
            'gedung_id' => $g2->id,
        ], [
            'ketua_siswa_id' => $studentModels[3]->id, // Lexa Rama Danifa (HTL XI-1)
            'keterangan' => 'Bertanggung jawab atas kebersihan seluruh WC di Gedung Pajajaran 1',
        ]);

        MasterRegu::firstOrCreate([
            'nama_regu' => 'Regu 3',
            'gedung_id' => $g3->id,
        ], [
            'ketua_siswa_id' => $studentModels[4]->id, // Dimas Yuda Andressa (HTL XI-1)
            'keterangan' => 'Bertanggung jawab atas kebersihan seluruh WC di Gedung Pajajaran 2',
        ]);

        MasterRegu::firstOrCreate([
            'nama_regu' => 'Regu 4',
            'gedung_id' => $g4->id,
        ], [
            'ketua_siswa_id' => $studentModels[5]->id, // Achmad Alfath (HTL XI-1)
            'keterangan' => 'Bertanggung jawab atas kebersihan seluruh WC di Gedung Siliwangi',
        ]);

        MasterRegu::firstOrCreate([
            'nama_regu' => 'Regu 5',
            'gedung_id' => $g5->id,
        ], [
            'ketua_siswa_id' => $studentModels[2]->id, // M Lutfi Rojabi (HTL XI-1)
            'keterangan' => 'Bertanggung jawab atas kebersihan seluruh WC di Gedung Cinema',
        ]);

        MasterRegu::firstOrCreate([
            'nama_regu' => 'Regu 6',
            'gedung_id' => $g6->id,
        ], [
            'ketua_siswa_id' => $studentModels[3]->id, // Lexa Rama Danifa (HTL XI-1)
            'keterangan' => 'Bertanggung jawab atas kebersihan seluruh WC di Gedung RPS',
        ]);

        // 6. Token Akses Hari Ini
        TokenAkses::firstOrCreate([
            'kode_token' => 'PKT-1234',
        ], [
            'tanggal' => today(),
            'minggu_ke' => 1,
            'berlaku_mulai' => '00:00:00',
            'berlaku_sampai' => '23:59:59',
            'dibuat_oleh' => $admin->id,
            'status' => 'Aktif',
        ]);

        // 7. Jadwal Piket (1 Siswa = 1 Hari dalam 1 Bulan)
        $j1 = JadwalPiket::firstOrCreate([
            'hari' => 'Senin',
            'minggu_ke' => 1,
            'regu_id' => $regu1->id,
            'toilet_id' => $toiletModels[0]->id,
        ], ['status_jadwal' => 'Aktif']);
        DetailJadwal::firstOrCreate(['jadwal_id' => $j1->id, 'siswa_id' => $studentModels[0]->id], ['status_penugasan' => 'Aktif']);
        DetailJadwal::firstOrCreate(['jadwal_id' => $j1->id, 'siswa_id' => $studentModels[1]->id], ['status_penugasan' => 'Aktif']);

        $j2 = JadwalPiket::firstOrCreate([
            'hari' => 'Selasa',
            'minggu_ke' => 1,
            'regu_id' => $regu1->id,
            'toilet_id' => $toiletModels[1]->id,
        ], ['status_jadwal' => 'Aktif']);
        DetailJadwal::firstOrCreate(['jadwal_id' => $j2->id, 'siswa_id' => $studentModels[2]->id], ['status_penugasan' => 'Aktif']);
        DetailJadwal::firstOrCreate(['jadwal_id' => $j2->id, 'siswa_id' => $studentModels[3]->id], ['status_penugasan' => 'Aktif']);

        $j3 = JadwalPiket::firstOrCreate([
            'hari' => 'Senin',
            'minggu_ke' => 1,
            'regu_id' => $regu2->id,
            'toilet_id' => $toiletModels[2]->id,
        ], ['status_jadwal' => 'Aktif']);
        DetailJadwal::firstOrCreate(['jadwal_id' => $j3->id, 'siswa_id' => $studentModels[4]->id], ['status_penugasan' => 'Aktif']);
        DetailJadwal::firstOrCreate(['jadwal_id' => $j3->id, 'siswa_id' => $studentModels[5]->id], ['status_penugasan' => 'Aktif']);

        $j4 = JadwalPiket::firstOrCreate([
            'hari' => 'Selasa',
            'minggu_ke' => 1,
            'regu_id' => $regu2->id,
            'toilet_id' => $toiletModels[3]->id,
        ], ['status_jadwal' => 'Aktif']);
        DetailJadwal::firstOrCreate(['jadwal_id' => $j4->id, 'siswa_id' => $studentModels[6]->id], ['status_penugasan' => 'Aktif']);
        DetailJadwal::firstOrCreate(['jadwal_id' => $j4->id, 'siswa_id' => $studentModels[7]->id], ['status_penugasan' => 'Aktif']);
    }
}
