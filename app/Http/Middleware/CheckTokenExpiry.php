<?php

namespace App\Http\Middleware;


use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CheckTokenExpiry
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if ($user && $user->currentAccessToken()) {
            $tokenId = $user->currentAccessToken()->id;
            $expiresAt = Cache::get('token_expiry_' . $tokenId);

            if ($expiresAt && now()->greaterThan($expiresAt)) {
                $user->currentAccessToken()->delete(); // revoke token
                return response()->json(['message' => 'Token expired'], 401);
            }
        }

        return $next($request);
    }
}
