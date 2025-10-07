<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleCheck
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        foreach ($roles as $role) {
            // Memeriksa apakah pengguna sudah login dan memiliki peran yang sesuai [cite: 582]
            if (Auth::check() && Auth::user()->role == $role) {
                return $next($request);
            }
        }

        // Jika tidak, logout dan arahkan ke halaman login dengan pesan error [cite: 589, 591]
        Auth::logout();
        return redirect()->route('login')->with('status', 'You are not authorized to access this page.');
    }
}
