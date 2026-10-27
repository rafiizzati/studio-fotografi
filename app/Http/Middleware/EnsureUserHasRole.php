<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        // Tolak jika: belum login, akun nonaktif, atau role tidak cocok
        if ($user === null || $user->status !== 'active' || $user->role !== $role) {
            abort(403, 'Akses ditolak.');
        }

        return $next($request);
    }
}