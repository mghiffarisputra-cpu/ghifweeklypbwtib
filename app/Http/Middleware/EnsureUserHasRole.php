<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Batasi akses hanya untuk user dengan role tertentu.
     *
     * Contoh pemakaian di route: middleware('role:admin')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // Belum login -> arahkan ke halaman login sesuai area (frontend/backend).
        if (! $user) {
            $loginRoute = $request->is('admin', 'admin/*')
                ? route('admin.login')
                : route('login');

            return redirect()->guest($loginRoute);
        }

        // Sudah login tetapi role tidak sesuai -> tolak akses.
        if (! in_array($user->role, $roles, true)) {
            abort(403, 'Anda tidak memiliki akses ke halaman backend.');
        }

        return $next($request);
    }
}
