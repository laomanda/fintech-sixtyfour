<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * Contoh pakai:
     *  ->middleware('role:admin')
     *  ->middleware('role:kasir')
     *  ->middleware('role:admin,kasir')
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();

        // kalau belum login, lempar ke login
        if (! $user) {
            return redirect()
                ->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        // kalau role user nggak ada di daftar roles parameter
        if (! in_array($user->role, $roles, true)) {
            // bisa redirect / abort 403
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
