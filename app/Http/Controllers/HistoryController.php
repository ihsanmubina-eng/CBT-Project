<?php

namespace App\Http\Controllers;

use App\Models\DetailJadwal;
use App\Models\HistoriPengerjaan;
use App\Models\KehadiranSiswa;
use App\Models\Siswa;
use App\Services\ResikKitaService;
use App\Services\SpreadsheetService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HistoryController extends Controller
{
    public function __construct(
        protected ResikKitaService $service,
        protected SpreadsheetService $spreadsheet,
    ) {}

    public function index(): View
    {
        $records = Siswa::whereIn('status_siswa', ['Mutasi', 'Lulus'])
            ->withCount('details')
            ->orderByDesc('tanggal_mutasi')
            ->get()
            ->map(function (Siswa $s) {
                return $this->service->formatHistory($s);
            })
            ->all();

        return view('admin.history', [
            'records' => $records,
            'totalRecords' => count($records),
        ]);
    }

    public function edit(int $id): View
    {
        $record = $this->service->formatHistory(Siswa::withCount('details')->findOrFail($id));

        return view('admin.history-edit', compact('record'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $input = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'nis' => ['required', 'string', 'max:30', Rule::unique('siswa', 'nis')->ignore($id)],
            'class' => ['required', 'string', 'max:40'],
            'date' => ['required', 'date'],
            'type' => ['required', 'in:Pindah Sekolah,Mutasi Kelas,Lulus'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        Siswa::findOrFail($id)->update([
            'nama_lengkap' => $input['name'],
            'nis' => $input['nis'],
            'rombel' => $input['class'],
            'tanggal_mutasi' => $input['date'],
            'jenis_mutasi' => $input['type'],
            'status_siswa' => $input['type'] === 'Lulus' ? 'Lulus' : 'Mutasi',
            'catatan_mutasi' => $input['note'] ?? null,
        ]);

        return redirect()->route('history.index')->with('success', 'Arsip siswa diperbarui.');
    }

    /**
     * Memulihkan siswa dari status arsip ('Mutasi'/'Lulus') kembali menjadi 'Aktif'
     * dan mengosongkan kolom catatan mutasinya (tidak menghapus baris dari database).
     */
    public function destroy(int $id): RedirectResponse
    {
        Siswa::findOrFail($id)->update([
            'status_siswa' => 'Aktif',
            'tanggal_mutasi' => null,
            'jenis_mutasi' => null,
            'catatan_mutasi' => null,
        ]);

        return back()->with('success', 'Siswa dikembalikan ke status aktif.');
    }

    /**
     * Menampilkan riwayat piket & presensi lampau (histori_pengerjaan + kehadiran_siswa).
     */
    public function piket(Request $request): View
    {
        $selectedMonth = $request->has('bulan') ? $request->input('bulan') : (string) today()->month;
        $selectedWeek = $request->input('minggu_ke');

        $query = HistoriPengerjaan::with(['schedule.toilet.building', 'schedule.team', 'reporter', 'correctedBy'])
            ->whereYear('tanggal', today()->year)
            ->orderByDesc('tanggal')
            ->orderByDesc('created_at');

        if ($selectedMonth !== null && $selectedMonth !== '') {
            $query->whereMonth('tanggal', (int) $selectedMonth);
        }

        if ($selectedWeek) {
            $query->whereHas('schedule', function ($q) use ($selectedWeek) {
                $q->where('minggu_ke', (int) $selectedWeek);
            });
        }

        $piketLogs = $query->get()
            ->map(function (HistoriPengerjaan $r) {
                $row = $this->service->formatReport($r);
                $row['tanggal'] = $r->tanggal?->toDateString() ?? '-';
                $row['tanggal_fmt'] = $r->tanggal?->format('d M Y') ?? '-';
                $row['dikoreksi_oleh'] = $r->correctedBy?->nama_lengkap;
                $row['alasan_koreksi'] = $r->alasan_koreksi;
                $row['waktu_koreksi'] = $r->waktu_koreksi?->format('d M Y H:i');

                return $row;
            })->all();

        $months = ReportController::MONTHS;

        return view('admin.history-piket', compact('piketLogs', 'months', 'selectedMonth', 'selectedWeek'));
    }

    /**
     * Koreksi absen lampau & status kebersihan (Khusus Admin, wajib alasan koreksi).
     */
    public function updatePiket(Request $request, int $id): RedirectResponse
    {
        $input = $request->validate([
            'status_kehadiran' => ['required', 'in:Hadir,Izin,Sakit,Tidak Hadir'],
            'status_kebersihan' => ['required', 'in:Bersih,Perlu dibersihkan,Rusak,Tidak Bertugas'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'alasan_koreksi' => ['required', 'string', 'max:255'],
        ]);

        if ($input['status_kehadiran'] !== 'Hadir') {
            $input['status_kebersihan'] = 'Tidak Bertugas';
        }

        $report = HistoriPengerjaan::findOrFail($id);

        DB::transaction(function () use ($report, $input): void {
            $report->update([
                'status_kebersihan' => $input['status_kebersihan'],
                'catatan' => $input['catatan'] ?? $report->catatan,
                'dikoreksi_oleh' => Auth::id(),
                'alasan_koreksi' => $input['alasan_koreksi'],
                'waktu_koreksi' => now(),
            ]);

            if ($report->jadwal_id && $report->pelapor_id) {
                $detail = DetailJadwal::where('jadwal_id', $report->jadwal_id)
                    ->where('siswa_id', $report->pelapor_id)
                    ->first();

                if ($detail) {
                    $detail->update([
                        'status_penugasan' => $input['status_kehadiran'] === 'Hadir' ? 'Selesai' : $input['status_kehadiran'],
                    ]);

                    KehadiranSiswa::updateOrCreate(
                        ['tanggal' => $report->tanggal, 'detail_jadwal_id' => $detail->id],
                        ['status_kehadiran' => $input['status_kehadiran']],
                    );
                }
            }
        });

        return back()->with('success', 'Riwayat piket dan absen lampau berhasil dikoreksi.');
    }
}
