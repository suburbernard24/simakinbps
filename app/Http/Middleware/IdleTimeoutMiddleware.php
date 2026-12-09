<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IdleTimeoutMiddleware
{
    public const IDLE_TIMEOUT_SECONDS = 2700; // 45 menit

    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return $next($request);
        }

        // Jangan perpanjang sesi untuk request polling latar belakang
        $isBackgroundPoll = $request->header('X-Background-Poll') === '1';
        $lastActivity = $request->session()->get('last_user_activity_at');
        $now = time();

        if ($lastActivity !== null && ($now - (int) $lastActivity) >= self::IDLE_TIMEOUT_SECONDS) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $message = 'Sesi login Anda telah berakhir karena tidak ada aktivitas selama 45 menit. Silakan login kembali.';

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'message'  => $message,
                    'redirect' => route('home', ['session_expired' => 1]),
                ], 401);
            }

            return redirect()->route('home', ['session_expired' => 1])->with('session_expired', $message);
        }

        if (!$isBackgroundPoll) {
            $request->session()->put('last_user_activity_at', $now);
        }

        return $next($request);
    }
}
