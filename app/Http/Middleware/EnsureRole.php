<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware otorisasi berbasis Role (Admin, Guru, Kesiswaan).
 * Berbeda dari Mini Gramedia yang memakai middleware terpisah (IsAdmin),
 * EnsureRole menerima parameter role dinamis langsung dari route (mis. role:Admin,Guru).
 */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $userRole = $request->user()?->role;

        if (! $userRole || ! in_array($userRole, $roles, true)) {
            if ($request->expectsJson()) {
                abort(403, 'Anda tidak memiliki hak akses untuk tindakan ini.');
            }

            $message = 'Anda tidak memiliki hak akses untuk halaman atau tindakan ini.';
            $previous = url()->previous();

            if ($previous && $previous !== $request->fullUrl()) {
                return redirect()->back()->with('error', $message);
            }

            return redirect()->route('dashboard')->with('error', $message);
        }

        return $next($request);
    }
}
