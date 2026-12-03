<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware autentikasi khusus panel Staf (Admin, Guru, Kesiswaan).
 * Memastikan hanya pengguna yang login via tabel `users` yang bisa masuk ke panel manajemen.
 */
class StaffAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return redirect()->route('login')->with('error', 'Masuk dengan akun staf untuk membuka panel.');
        }

        return $next($request);
    }
}