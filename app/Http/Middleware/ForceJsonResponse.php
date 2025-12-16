<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForceJsonResponse
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // MAGIC LINE:
        // Kita paksa header 'Accept' menjadi 'application/json' HANYA untuk route API
        // Jadi Laravel TIDAK AKAN PERNAH mencoba redirect ke route 'login' lagi untuk API.
        if ($request->is('api/*')) {
            $request->headers->set('Accept', 'application/json');
        }

        return $next($request);
    }
}
