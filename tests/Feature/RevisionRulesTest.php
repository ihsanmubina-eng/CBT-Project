<?php

namespace Tests\Feature;

use App\Models\HistoriPengerjaan;
use App\Models\JadwalPiket;
use App\Models\MasterGedung;
use App\Models\MasterRegu;
use App\Models\MasterToilet;
use App\Models\Siswa;
use App\Models\TokenAkses;
use App\Models\User;
use App\Services\ResikKitaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RevisionRulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guru_can_only_login_on_scheduled_day(): void
    {
        $service = app(ResikKitaService::class);
        $todayName = $service->indonesianDay(today()->dayOfWeekIso);
        $wrongDay = $todayName === 'Senin' ? 'Selasa' : 'Senin';

        $guruBlocked = User::create([
            'nama_lengkap' => 'Guru Salah Hari',
            'username' => 'guru.blocked',
            'password' => 'password123',
            'role' => 'Guru',
            'hari_piket' => $wrongDay,
            'rombel' => 'XII PPLG 1',
        ]);

        $this->post('/login', ['username' => $guruBlocked->username, 'password' => 'password123'])
            ->assertSessionHasErrors('username');
        $this->assertGuest();

        $guruOk = User::create([
            'nama_lengkap' => 'Guru Terjadwal',
            'username' => 'guru.ok',
            'password' => 'password123',
            'role' => 'Guru',
            'hari_piket' => $todayName,
            'rombel' => 'XII PPLG 1',
        ]);

        $this->post('/login', ['username' => $guruOk->username, 'password' => 'password123'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($guruOk);
    }

    public function test_non_admin_cannot_access_admin_routes_but_can_view_reports_and_history_piket(): void
    {
        $kesiswaan = User::create([
            'nama_lengkap' => 'Staf Kesiswaan',
            'username' => 'kesiswaan.test',
            'password' => 'password123',
            'role' => 'Kesiswaan',
        ]);

        $this->actingAs($kesiswaan)->get('/siswa')->assertRedirect();
        $this->actingAs($kesiswaan)->get('/jadwal-piket')->assertRedirect();
        $this->actingAs($kesiswaan)->get('/rekap-laporan')->assertOk();
        $this->actingAs($kesiswaan)->get('/histori-piket')->assertOk();
    }

    public function test_token_bound_to_rombel_blocks_other_rombel_and_allows_matching_rombel(): void
    {
        $service = app(ResikKitaService::class);
        $todayName = $service->indonesianDay(today()->dayOfWeekIso);
        $week = $service->currentRotationWeek();

        $guru = User::create([
            'nama_lengkap' => 'Guru PPLG',
            'username' => 'guru.pplg',
            'password' => 'password123',
            'role' => 'Guru',
            'hari_piket' => $todayName,
            'rombel' => 'XII PPLG 1',
        ]);

        $gedung = MasterGedung::create(['nama_gedung' => 'Gedung Mewah']);
        $toilet = MasterToilet::create([
            'gedung_id' => $gedung->id,
            'nama_toilet' => 'WC LT 1',
            'lantai' => 'Lantai 1',
            'jenis_toilet' => 'Pria',
            'jumlah_bilik' => 2,
            'status_toilet' => 'Aktif',
        ]);

        $s1 = Siswa::create(['nis' => '1001', 'nama_lengkap' => 'Siswa PPLG', 'rombel' => 'XII PPLG 1', 'rayon' => 'Cia 1']);
        $s2 = Siswa::create(['nis' => '1002', 'nama_lengkap' => 'Siswa DKV', 'rombel' => 'XII DKV 1', 'rayon' => 'Wik 2']);

        $regu1 = MasterRegu::create(['nama_regu' => 'Regu 1', 'gedung_id' => $gedung->id, 'ketua_siswa_id' => $s1->id]);
        $regu2 = MasterRegu::create(['nama_regu' => 'Regu 2', 'gedung_id' => $gedung->id, 'ketua_siswa_id' => $s2->id]);

        $j1 = JadwalPiket::create(['hari' => $todayName, 'minggu_ke' => $week, 'regu_id' => $regu1->id, 'toilet_id' => $toilet->id, 'status_jadwal' => 'Aktif']);
        $j1->details()->create(['siswa_id' => $s1->id, 'status_penugasan' => 'Aktif']);

        $j2 = JadwalPiket::create(['hari' => $todayName, 'minggu_ke' => $week, 'regu_id' => $regu2->id, 'toilet_id' => $toilet->id, 'status_jadwal' => 'Aktif']);
        $j2->details()->create(['siswa_id' => $s2->id, 'status_penugasan' => 'Aktif']);

        TokenAkses::create([
            'kode_token' => 'PKT-9999',
            'tanggal' => today(),
            'minggu_ke' => $week,
            'rombel' => 'XII PPLG 1',
            'berlaku_mulai' => '00:00:00',
            'berlaku_sampai' => '23:59:59',
            'dibuat_oleh' => $guru->id,
            'status' => 'Aktif',
        ]);

        // Rombel berbeda ditolak
        $this->post('/login/siswa', ['token' => 'PKT-9999', 'team' => $regu2->id])
            ->assertSessionHasErrors('team');

        // Rombel cocok diterima
        $this->post('/login/siswa', ['token' => 'PKT-9999', 'team' => $regu1->id])
            ->assertRedirect(route('petugas.dashboard'));
    }

    public function test_admin_can_correct_past_attendance_and_download_pdfs(): void
    {
        $admin = User::create([
            'nama_lengkap' => 'Admin Utama',
            'username' => 'admin.test',
            'password' => 'password123',
            'role' => 'Admin',
        ]);

        $gedung = MasterGedung::create(['nama_gedung' => 'Gedung Mewah']);
        $toilet = MasterToilet::create([
            'gedung_id' => $gedung->id,
            'nama_toilet' => 'WC LT 1',
            'lantai' => 'Lantai 1',
            'jenis_toilet' => 'Wanita',
            'jumlah_bilik' => 2,
            'status_toilet' => 'Aktif',
        ]);
        $siswa = Siswa::create(['nis' => '2001', 'nama_lengkap' => 'Budi Santoso', 'rombel' => 'XI PPLG 1', 'rayon' => 'Cic 3']);
        $regu = MasterRegu::create(['nama_regu' => 'Regu 1', 'gedung_id' => $gedung->id, 'ketua_siswa_id' => $siswa->id]);
        $jadwal = JadwalPiket::create(['hari' => 'Senin', 'minggu_ke' => 1, 'regu_id' => $regu->id, 'toilet_id' => $toilet->id, 'status_jadwal' => 'Aktif']);
        $jadwal->details()->create(['siswa_id' => $siswa->id, 'status_penugasan' => 'Aktif']);

        $token = TokenAkses::create([
            'kode_token' => 'PKT-1111',
            'tanggal' => today()->subDays(2),
            'minggu_ke' => 1,
            'berlaku_mulai' => '00:00:00',
            'berlaku_sampai' => '23:59:59',
            'dibuat_oleh' => $admin->id,
            'status' => 'Aktif',
        ]);

        $report = HistoriPengerjaan::create([
            'tanggal' => today()->subDays(2),
            'jadwal_id' => $jadwal->id,
            'token_id' => $token->id,
            'pelapor_id' => $siswa->id,
            'status_kebersihan' => 'Bersih',
            'status_kunci' => 'Terkunci',
        ]);

        $this->actingAs($admin)->patch(route('history.piket.update', $report->id), [
            'status_kehadiran' => 'Izin',
            'status_kebersihan' => 'Bersih',
            'alasan_koreksi' => 'Siswa izin pulang sakit',
        ])->assertRedirect();

        $report->refresh();
        $this->assertSame($admin->id, $report->dikoreksi_oleh);
        $this->assertSame('Tidak Bertugas', $report->status_kebersihan);

        $this->actingAs($admin)->get(route('reports.ps-pdf', ['rayon' => 'Cic 3']))->assertOk();
        $this->actingAs($admin)->get(route('reports.rombel-pdf', ['rombel' => 'XI PPLG 1']))->assertOk();
    }
}
