<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $roles
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }

        $user = auth()->user();
        
        // Support multiple roles (admin,manager)
        $allowedRoles = is_array($roles) ? $roles : [$roles];
        
        // Flatten if roles passed as comma-separated string
        if (count($allowedRoles) === 1 && strpos($allowedRoles[0], ',') !== false) {
            $allowedRoles = explode(',', $allowedRoles[0]);
            $allowedRoles = array_map('trim', $allowedRoles);
        }

        if (!in_array($user->role, $allowedRoles)) {
            return redirect()->route('dashboard')->with('error', 'Anda tidak memiliki akses untuk halaman ini');
        }

        return $next($request);
    }
}

