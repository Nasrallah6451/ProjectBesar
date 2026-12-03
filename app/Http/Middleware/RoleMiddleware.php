<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $userRole = Auth::user()->role ?? 'pengunjung';

        if (!empty($roles) && !in_array($userRole, $roles, true)) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Akun dengan peran "' . $userRole . '" tidak memiliki akses ke tindakan tersebut.');
        }

        return $next($request);
    }
}