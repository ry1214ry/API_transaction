<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class Authenticate extends Middleware
{

    // app/Http/Middleware/Authenticate.php
    protected function redirectTo($request)
    {
        if (!$request->expectsJson()) {
            return route('admin.login.form'); // your login route
        }
    }
}
