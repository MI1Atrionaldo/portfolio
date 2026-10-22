<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckSessionIdleTimeout
{
    /**
     * Otomatis logout pengguna jika tidak ada aktivitas selama 30 menit.
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $now = time();
            $timeoutSeconds = 30 * 60; // 30 Menit = 1800 detik
            $lastActivity = session('last_user_activity');

            if ($lastActivity && ($now - $lastActivity) > $timeoutSeconds) {
                $userName = Auth::user()->name ?? 'Pengguna';
                
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'timeout' => true,
                        'message' => 'Sesi login telah berakhir karena tidak ada aktivitas selama 30 menit.',
                        'redirect' => route('login', ['timeout' => 1]),
                    ], 401);
                }

                return redirect()->route('login', ['timeout' => 1])
                    ->with('timeout', 'Sesi login Anda (' . $userName . ') telah berakhir otomatis karena tidak ada aktivitas selama 30 menit demi keamanan sistem. Silakan login kembali.');
            }

            // Simpan timestamp aktivitas terkini
            session(['last_user_activity' => $now]);
        }

        return $next($request);
    }
}
