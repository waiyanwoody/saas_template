<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminSwaggerAccess
{
    public function handle(Request $request, Closure $next)
    {
        // Allow in local/dev environments for easy testing
        if (app()->environment('local')) {
            return $next($request);
        }

        // In production/staging — require authenticated admin
        $user = Auth::user();

        if ($user && $user->role === 'admin') {
            return $next($request);
        }

        // Optional: Allow Sanctum token-based admin access
        if ($request->user('sanctum') && $request->user('sanctum')->role === 'admin') {
            return $next($request);
        }

        abort(403, 'Access to API documentation is restricted.');
    }
}
