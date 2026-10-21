<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::user()->role !== 'admin') {
            return redirect()->route('santri.portal')
                ->with('info', 'Anda masuk sebagai akun santri. Anda dialihkan ke Portal Nilai & Kehadiran Santri.');
        }

        return $next($request);
    }
}
