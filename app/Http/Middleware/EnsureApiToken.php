<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureApiToken
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $configuredToken = config('services.certapi.token');
        $providedToken = $request->bearerToken() ?: $request->header('X-API-Token');

        if (! is_string($configuredToken) || $configuredToken === '' || ! hash_equals($configuredToken, (string) $providedToken)) {
            return response()->json([
                'HTTP 403' => 'You do not have permission to access this resource.',
            ], Response::HTTP_UNAUTHORIZED);
        }

        return $next($request);
    }
}
