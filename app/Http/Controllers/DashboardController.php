<?php

namespace App\Http\Controllers;

use App\Models\HistoriPengerjaan;
use App\Models\JadwalPiket;
use App\Models\MasterGedung;
use App\Models\MasterToilet;
use App\Models\Siswa;
use App\Models\TokenAkses;
use App\Services\ResikKitaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected ResikKitaService $service,
    ) {}

    public function index(): View
    {
        $token = $this->service->todayToken();
        $day = $this->service->indonesianDay(today()->dayOfWeekIso);
        $week = $token?->minggu_ke ?? $this->service->currentRotationWeek();

        $assignments = JadwalPiket::query()
            ->where('status_jadwal', 'Aktif')
            ->where('hari', $day)
            ->where('minggu_ke', $week)
            ->with(['toilet.building', 'students', 'details', 'report', 'team'])
            ->orderBy('regu_id')
            ->get()
            ->map(function (JadwalPiket $s) {
                return $this->service->formatSchedule($s);
            })
            ->all();

        $toilets = MasterToilet::with('building')->orderBy('gedung_id')->orderBy('nama_toilet')->get()
            ->map(function (MasterToilet $t) {
                return $this->service->formatToilet($t);
            })->all();

        $buildings = MasterGedung::withCount('toilets')->orderBy('nama_gedung')->get()
            ->map(function (MasterGedung $b) {
                return [
                    'id' => $b->id,
                    'name' => $b->nama_gedung,
                    'description' => $b->deskripsi,
                    'toilet_count' => $b->toilets_count,
                ];
            })->all();

        $reports = HistoriPengerjaan::with(['schedule.toilet.building', 'schedule.team', 'reporter'])
            ->whereDate('tanggal', today())
            ->latest('created_at')
            ->get()
            ->map(function (HistoriPengerjaan $r) {
                return $this->service->formatReport($r);
            })
            ->all();

        $rombels = Siswa::where('status_siswa', 'Aktif')->distinct()->orderBy('rombel')->pluck('rombel');

        return view('admin.dashboard', [
            'assignments' => $assignments,
            'buildings' => $buildings,
            'toilets' => $toilets,
            'reports' => $reports,
            'rombels' => $rombels,
            'token' => $token?->kode_token,
            'tokenWeek' => $week,
            'tokenRombel' => $token?->rombel,
            'finished' => collect($assignments)->where('status', 'Selesai')->count(),
            'activeToilets' => MasterToilet::where('status_toilet', 'Aktif')->count(),
        ]);
    }

    /**
     * Generator Token Akses Harian (format PKT-XXXX) untuk siklus Minggu 1-4.
     * Token Guru otomatis terkunci ke rombelnya; Admin dapat membuat token semua/1 rombel.
     */
    public function generateToken(Request $request): RedirectResponse
    {
        $input = $request->validate([
            'week' => ['required', 'integer', 'between:1,4'],
            'rombel' => ['nullable', 'string', 'max:40'],
        ]);
        $week = (int) $input['week'];
        $day = $this->service->indonesianDay(today()->dayOfWeekIso);
        $user = Auth::user();

        if ($user && $user->role === 'Guru') {
            if (empty($user->rombel)) {
                return back()->withErrors(['rombel' => 'Akun Guru Anda belum memiliki Rombel. Hubungi Admin.']);
            }
            $rombel = $user->rombel;
        } else {
            $rombel = ! empty($input['rombel']) ? $input['rombel'] : null;
        }

        if (! JadwalPiket::where('status_jadwal', 'Aktif')->where('hari', $day)->where('minggu_ke', $week)->exists()) {
            return back()->withErrors(['week' => 'Belum ada jadwal aktif untuk minggu ini.']);
        }

        TokenAkses::whereDate('tanggal', today())
            ->where('status', 'Aktif')
            ->when($rombel, function ($q) use ($rombel) {
                $q->where('rombel', $rombel);
            }, function ($q) {
                $q->whereNull('rombel');
            })
            ->update(['status' => 'Dicabut']);

        $token = TokenAkses::create([
            'kode_token' => 'PKT-'.random_int(1000, 9999),
            'tanggal' => today(),
            'minggu_ke' => $week,
            'rombel' => $rombel,
            'berlaku_mulai' => now()->format('H:i:s'),
            'berlaku_sampai' => '23:59:59',
            'dibuat_oleh' => Auth::id(),
            'status' => 'Aktif',
        ]);

        $scopeLabel = $rombel ? "khusus rombel {$rombel}" : 'untuk semua rombel';

        return back()->with('success', "Token {$token->kode_token} aktif {$scopeLabel} (Minggu {$week}) sampai akhir hari ini.");
    }
}
