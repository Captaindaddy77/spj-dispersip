<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = $request->user();

        if (empty($roles)) {
            return $next($request);
        }

        $cleanedRoles = array_map('trim', $roles);

        // Periksa apakah role user ada dalam daftar roles
        if (in_array($user->role, $cleanedRoles)) {
            return $next($request);
        }

        // Dukungan alias 'bidang' atau 'user_bidang'
        if ((in_array('bidang', $cleanedRoles) || in_array('user_bidang', $cleanedRoles)) && $user->isBidang()) {
            return $next($request);
        }

        abort(403, 'Akses ditolak. Anda tidak memiliki izin untuk mengakses halaman ini.');
    }
}
