<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * The admin dashboard: office accounts (user types 1 and 2) with read_dashboard.
 * Others go to their profile; guests to the login page.
 */
class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        if (in_array((int) $user->user_type_id, [1, 2], true) && $user->can('read_dashboard')) {
            return $next($request);
        }

        return redirect()->route('staffHome');
    }
}
