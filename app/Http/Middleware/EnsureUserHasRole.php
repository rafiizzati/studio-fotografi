<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Pemakaian: role:admin  atau  role:admin,super_admin
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if ($user === null || $user->status !== 'active' || ! in_array($user->role, $roles, true)) {
            abort(403, 'Akses ditolak.');
        }

        // Admin dan fotografer terikat ke studio yang harus aktif
        if (in_array($user->role, ['admin', 'photographer'], true) && $user->studio?->status !== 'active') {
            abort(403, 'Studio Anda sedang dinonaktifkan.');
        }

        return $next($request);
    }
}