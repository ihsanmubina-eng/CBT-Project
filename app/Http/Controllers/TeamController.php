<?php

namespace App\Http\Controllers;

use App\Models\MasterGedung;
use App\Models\MasterRegu;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeamController extends Controller
{
    public function index(): View
    {
        $teams = MasterRegu::with(['building', 'leader'])
            ->withCount('schedules')
            ->orderBy('id')
            ->get();

        $teamsByRombel = $teams->groupBy(function (MasterRegu $t) {
            return $t->leader?->rombel ?? 'Umum / Tanpa Ketua';
        });

        $buildings = MasterGedung::orderBy('nama_gedung')->get();
        $students = Siswa::where('status_siswa', 'Aktif')->orderBy('nama_lengkap')->get();
        $rombels = $students->pluck('rombel')->unique()->sort()->values();

        return view('admin.teams', [
            'teams' => $teams,
            'teamsByRombel' => $teamsByRombel,
            'buildings' => $buildings,
            'students' => $students,
            'rombels' => $rombels,
        ]);
    }

    /**
     * Menambahkan Regu Rombel ke gedung tertentu, atau memilih 'all' untuk otomatis
     * membuatkan MasterRegu di seluruh gedung yang terdaftar sekaligus.
     */
    public function store(Request $request): RedirectResponse
    {
        $isAllBuildings = $request->input('gedung_id') === 'all';

        $data = $request->validate([
            'nama_regu' => ['required', 'string', 'max:100'],
            'gedung_id' => $isAllBuildings ? ['required', 'in:all'] : ['required', 'exists:master_gedung,id'],
            'ketua_siswa_id' => ['nullable', 'exists:siswa,id'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        if ($isAllBuildings) {
            $buildings = MasterGedung::orderBy('id')->get();
            foreach ($buildings as $building) {
                MasterRegu::firstOrCreate([
                    'nama_regu' => $data['nama_regu'],
                    'gedung_id' => $building->id,
                ], [
                    'ketua_siswa_id' => $data['ketua_siswa_id'] ?? null,
                    'keterangan' => $data['keterangan'] ?? "Bertanggung jawab di {$building->nama_gedung}",
                ]);
            }

            return redirect()->route('teams.index')->with('success', "Regu Rombel {$data['nama_regu']} berhasil ditambahkan untuk {$buildings->count()} gedung.");
        }

        MasterRegu::create($data);

        return redirect()->route('teams.index')->with('success', "Regu Rombel {$data['nama_regu']} berhasil ditambahkan.");
    }

    public function edit(int $id): View
    {
        $team = MasterRegu::with(['building', 'leader'])->findOrFail($id);
        $buildings = MasterGedung::orderBy('nama_gedung')->get();
        $rombel = $team->leader?->rombel;
        $targetRombel = $rombel ?? $team->nama_regu;
        $filteredStudents = Siswa::where('status_siswa', 'Aktif')
            ->where('rombel', $targetRombel)
            ->orderBy('nama_lengkap')
            ->get();
        $students = $filteredStudents->isNotEmpty()
            ? $filteredStudents
            : Siswa::where('status_siswa', 'Aktif')->orderBy('nama_lengkap')->get();
        $buildingTeams = MasterRegu::with(['leader', 'building'])
            ->when($rombel, function ($q) use ($rombel) {
                return $q->whereHas('leader', function ($sq) use ($rombel) {
                    return $sq->where('rombel', $rombel);
                });
            }, function ($q) use ($team) {
                return $q->where('nama_regu', $team->nama_regu);
            })
            ->orderBy('gedung_id')
            ->orderBy('id')
            ->get();

        return view('admin.team-edit', [
            'team' => $team,
            'buildings' => $buildings,
            'students' => $students,
            'buildingTeams' => $buildingTeams,
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $team = MasterRegu::findOrFail($id);

        $data = $request->validate([
            'nama_regu' => ['required', 'string', 'max:100'],
            'gedung_id' => ['required', 'exists:master_gedung,id'],
            'ketua_siswa_id' => ['nullable', 'exists:siswa,id'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $team->update($data);

        return redirect()->route('teams.index')->with('success', "Data {$team->nama_regu} berhasil diperbarui.");
    }

    public function destroy(int $id): RedirectResponse
    {
        $team = MasterRegu::withCount('schedules')->findOrFail($id);

        if ($team->schedules_count > 0) {
            return back()->with('error', "Regu {$team->nama_regu} tidak dapat dihapus karena masih terikat dengan {$team->schedules_count} jadwal piket.");
        }

        $name = $team->nama_regu;
        $team->delete();

        return redirect()->route('teams.index')->with('success', "Regu {$name} berhasil dihapus.");
    }
}
