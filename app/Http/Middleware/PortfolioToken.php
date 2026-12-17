<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PortfolioToken
{
    public function handle(Request $request, Closure $next)
    {
        $token = config('services.portfolio.token');

        if (! $token || ! hash_equals($token, (string) $request->bearerToken())) {
            abort(401);
        }

        return $next($request);
    }
}