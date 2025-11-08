<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerSessionTimeout
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::guard('customer')->check()) {
            $timeout = 60;

            $lastActivity = session('last_activity_time');

            if ($lastActivity && time() - $lastActivity > $timeout) {
                Auth::guard('customer')->logout();
                session()->flush();
                return redirect('/login')->withErrors(['email' => 'Session expired. Please log in again.']);
            }
            session(['last_activity_time' => time()]);
        }
        return $next($request);
    }
}
