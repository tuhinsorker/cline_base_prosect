<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * API clients always get JSON back, even when they forget the Accept header:
 * validation errors become 422 JSON, not a redirect, and unauthenticated becomes 401, not the login page.
 */
class ForceJsonResponse
{
    public function handle(Request $request, Closure $next)
    {
        $request->headers->set('Accept', 'application/json');

        return $next($request);
    }
}
