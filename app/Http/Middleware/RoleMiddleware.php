<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle($request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $userRole = strtolower(trim(Auth::user()->role)); 

        $allowedRoles = array_map(function($r) {
            return strtolower(trim($r));
        }, $roles);

        if (in_array($userRole, $allowedRoles)) {
            return $next($request);
        }

        abort(403, 'Akses ditolak: Role akun kamu (' . Auth::user()->role . ') tidak memiliki izin.');
    }
}