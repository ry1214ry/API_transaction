<?php
namespace App\Http\Middleware;

use Illuminate\Support\Facades\Cache;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckTokenExpiration
{

        public function handle($request, Closure $next)
        {
            $user = $request->user();

            if ($user && $user->currentAccessToken()) {
                $tokenId = $user->currentAccessToken()->id;
                $expiresAt = Cache::get('token_expiry_' . $tokenId);

                if ($expiresAt && now()->greaterThan($expiresAt)) {
                    $user->currentAccessToken()->delete(); // Revoke token
                    return response()->json(['message' => 'Token expired'], 401);
                }
            }

            return $next($request);
        }

}

 
