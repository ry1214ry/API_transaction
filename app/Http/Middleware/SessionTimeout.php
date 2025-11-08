<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SessionTimeout
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
        $timeout = 30 * 60; // 30 minutes in seconds

        if (Auth::check()) {
            $lastActivity = session('last_activity_time');

            if ($lastActivity && (time() - strtotime($lastActivity)) > $timeout) {
                Auth::logout();
                session()->flush();
                return redirect('/admin/login')->withErrors(['session' => 'Your session expired. Please login again.']);
            }

            session(['last_activity_time' => now()]);
        }

        return $next($request);
    }
}
