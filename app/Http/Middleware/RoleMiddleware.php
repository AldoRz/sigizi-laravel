<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (!in_array(Auth::user()->role, $roles)) {
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            if (Auth::user()->role === 'bidan') {
                return redirect()->route('bidan.dashboard');
            }

            if (Auth::user()->role === 'orang_tua') {
                return redirect()->route('orangtua.dashboard');
            }

            return redirect()->route('login');
        }

        return $next($request);
    }
}