<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Manajemen akun staf (khusus Admin): tambah akun dan hapus akun (dicegah jika akun sendiri atau punya histori).
 */
class UserController extends Controller
{
    public function index(): View
    {
        $users = User::orderBy('nama_lengkap')->get()
            ->map(function (User $u) {
                return [
                    'id' => $u->id,
                    'name' => $u->nama_lengkap,
                    'username' => $u->username,
                    'role' => $u->role,
                    'hari_piket' => $u->hari_piket,
                    'rombel' => $u->rombel,
                ];
            })->all();

        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
        $rombels = Siswa::where('status_siswa', 'Aktif')->distinct()->orderBy('rombel')->pluck('rombel');

        return view('admin.users', compact('users', 'days', 'rombels'));
    }

    public function store(Request $request): RedirectResponse
    {
        $input = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:40', 'unique:users,username'],
            'password' => ['required', 'string', 'min:8', 'max:100'],
            'role' => ['required', 'in:Admin,Guru,Kesiswaan'],
            'hari_piket' => ['nullable', 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu'],
            'rombel' => ['nullable', 'string', 'max:40'],
        ]);

        User::create([
            'nama_lengkap' => $input['name'],
            'username' => $input['username'],
            'password' => $input['password'],
            'role' => $input['role'],
            'hari_piket' => $input['role'] === 'Guru' ? ($input['hari_piket'] ?? null) : null,
            'rombel' => $input['role'] === 'Guru' ? ($input['rombel'] ?? null) : null,
        ]);

        return back()->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function updateScheduleDay(Request $request, int $id): RedirectResponse
    {
        $input = $request->validate([
            'hari_piket' => ['nullable', 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu'],
            'rombel' => ['nullable', 'string', 'max:40'],
        ]);

        $user = User::findOrFail($id);
        $user->update([
            'hari_piket' => $input['hari_piket'] ?? null,
            'rombel' => $input['rombel'] ?? null,
        ]);

        return back()->with('success', "Jadwal & rombel {$user->nama_lengkap} berhasil diperbarui.");
    }

    public function destroy(int $id): RedirectResponse
    {
        $user = User::findOrFail($id);
        if ($user->is(Auth::user())) {
            return back()->with('error', 'Akun yang sedang digunakan tidak bisa dihapus.');
        }
        if ($user->tokens()->exists() || $user->koreksiLaporan()->exists()) {
            return back()->with('error', 'Akun memiliki riwayat token atau koreksi; ubah statusnya melalui pengelolaan akun.');
        }

        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }
}
