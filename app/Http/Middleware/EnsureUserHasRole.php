<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pemakaian di route: ->middleware('role:admin') atau ->middleware('role:admin,operator')
 * Belum login -> diarahkan ke login. Role tidak cocok -> 403.
 */
class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->guest(route('login'));
        }

        abort_unless($user->hasRole(...$roles), 403, 'Anda tidak memiliki hak akses untuk halaman/aksi ini.');

        return $next($request);
    }
}
