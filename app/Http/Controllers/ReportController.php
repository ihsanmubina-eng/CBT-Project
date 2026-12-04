<?php

namespace App\Http\Controllers;

use App\Models\HistoriPengerjaan;
use App\Models\JadwalPiket;
use App\Models\MasterGedung;
use App\Models\Siswa;
use App\Services\ResikKitaService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Mengelola Rekap Laporan Kebersihan, Laporan Pembimbing Siswa (PS) berbasis Rayon,
 * serta ekspor PDF Jadwal Piket per Rombel.
 */
class ReportController extends Controller
{
    public const MONTHS = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    public function __construct(
        protected ResikKitaService $service,
    ) {}

    public function index(Request $request): View
    {
        $selectedMonth = $request->has('bulan') ? $request->input('bulan') : (string) today()->month;
        $selectedWeek = $request->input('minggu_ke');
        $selectedRayon = $request->input('rayon');
        $selectedRombel = $request->input('rombel');
        $selectedBuilding = $request->input('gedung_id');

        $query = HistoriPengerjaan::with(['schedule.toilet.building', 'schedule.team', 'reporter'])
            ->whereYear('tanggal', today()->year)
            ->orderByDesc('tanggal')
            ->orderByDesc('created_at');

        if ($selectedMonth !== null && $selectedMonth !== '') {
            $query->whereMonth('tanggal', (int) $selectedMonth);
        }

        if ($selectedRayon) {
            $query->whereHas('reporter', function ($q) use ($selectedRayon) {
                $q->where('rayon', $selectedRayon);
            });
        }

        if ($selectedRombel) {
            $query->whereHas('reporter', function ($q) use ($selectedRombel) {
                $q->where('rombel', $selectedRombel);
            });
        }

        if ($selectedBuilding) {
            $query->whereHas('schedule.toilet', function ($q) use ($selectedBuilding) {
                $q->where('gedung_id', $selectedBuilding);
            });
        }

        if ($selectedWeek) {
            $query->whereHas('schedule', function ($q) use ($selectedWeek) {
                $q->where('minggu_ke', (int) $selectedWeek);
            });
        }

        $reports = $query->get()->map(function (HistoriPengerjaan $r) {
            $row = $this->service->formatReport($r);
            $row['tanggal'] = $r->tanggal?->format('d M Y') ?? '-';
            $row['minggu_ke'] = $r->schedule?->minggu_ke ?? '-';

            return $row;
        })->all();

        $months = self::MONTHS;
        $rayons = Siswa::RAYONS;
        $rombels = Siswa::where('status_siswa', 'Aktif')->distinct()->orderBy('rombel')->pluck('rombel');
        $buildings = MasterGedung::orderBy('nama_gedung')->get();

        $summary = [
            'total' => count($reports),
            'hadir' => collect($reports)->where('status_kehadiran', 'Hadir')->count(),
            'tidak_hadir' => collect($reports)->where('status_kehadiran', '!=', 'Hadir')->count(),
            'bersih' => collect($reports)->where('status_kebersihan', 'Bersih')->count(),
            'perlu_bersih' => collect($reports)->where('status_kebersihan', 'Perlu dibersihkan')->count(),
            'rusak' => collect($reports)->where('status_kebersihan', 'Rusak')->count(),
        ];

        $periodLabel = ($selectedMonth ? (self::MONTHS[(int) $selectedMonth] ?? '') . ' ' . today()->year : 'Semua Bulan')
            . ($selectedWeek ? " · Minggu {$selectedWeek}" : '');

        return view('admin.reports', compact(
            'reports', 'months', 'rayons', 'rombels', 'buildings', 'summary', 'periodLabel',
            'selectedMonth', 'selectedRayon', 'selectedRombel', 'selectedBuilding', 'selectedWeek'
        ));
    }

    public function exportPsPdf(Request $request)
    {
        $selectedMonth = $request->has('bulan') ? $request->input('bulan') : (string) today()->month;
        $selectedWeek = $request->input('minggu_ke');
        $selectedRayon = $request->input('rayon');

        $query = HistoriPengerjaan::with(['schedule.toilet.building', 'schedule.team', 'reporter'])
            ->whereYear('tanggal', today()->year)
            ->orderBy('tanggal')
            ->orderBy('id');

        if ($selectedMonth !== null && $selectedMonth !== '') {
            $query->whereMonth('tanggal', (int) $selectedMonth);
        }

        if ($selectedWeek) {
            $query->whereHas('schedule', function ($q) use ($selectedWeek) {
                $q->where('minggu_ke', (int) $selectedWeek);
            });
        }

        if ($selectedRayon) {
            $query->whereHas('reporter', function ($q) use ($selectedRayon) {
                $q->where('rayon', $selectedRayon);
            });
        }

        $reports = $query->get()->map(function (HistoriPengerjaan $r) {
            $row = $this->service->formatReport($r);
            $row['tanggal'] = $r->tanggal?->format('d/m/Y') ?? '-';

            return $row;
        })->all();

        $periodLabel = ($selectedMonth ? (self::MONTHS[(int) $selectedMonth] ?? '') . ' ' . today()->year : 'Semua Bulan')
            . ($selectedWeek ? " · Minggu {$selectedWeek}" : '');

        $pdf = Pdf::loadView('pdf.laporan-ps', [
            'reports' => $reports,
            'periodLabel' => $periodLabel,
            'rayon' => $selectedRayon ?: 'Semua Rayon',
        ])->setPaper('a4', 'landscape');

        $slug = $selectedRayon ? str_replace(' ', '-', strtolower($selectedRayon)) : 'semua-rayon';

        return $pdf->download("laporan-ps-{$slug}.pdf");
    }

    public function exportRombelPdf(Request $request)
    {
        $rombel = $request->input('rombel');

        $query = JadwalPiket::where('status_jadwal', 'Aktif')
            ->with(['toilet.building', 'students', 'team'])
            ->orderBy('minggu_ke')
            ->orderByRaw("CASE hari WHEN 'Senin' THEN 1 WHEN 'Selasa' THEN 2 WHEN 'Rabu' THEN 3 WHEN 'Kamis' THEN 4 WHEN 'Jumat' THEN 5 WHEN 'Sabtu' THEN 6 WHEN 'Minggu' THEN 7 ELSE 8 END")
            ->orderBy('regu_id');

        if ($rombel) {
            $query->whereHas('students', function ($q) use ($rombel) {
                $q->where('rombel', $rombel);
            });
        }

        $schedules = $this->service->formatScheduleItems($query->get());
        if ($rombel) {
            $schedules = array_values(array_filter($schedules, function ($item) use ($rombel) {
                return $item['class'] === $rombel;
            }));
        }

        $pdf = Pdf::loadView('pdf.jadwal-rombel', [
            'schedules' => $schedules,
            'rombel' => $rombel ?: 'Semua Rombel',
        ])->setPaper('a4', 'portrait');

        $slug = $rombel ? str_replace(' ', '-', strtolower($rombel)) : 'semua-rombel';

        return $pdf->download("jadwal-piket-{$slug}.pdf");
    }
}
