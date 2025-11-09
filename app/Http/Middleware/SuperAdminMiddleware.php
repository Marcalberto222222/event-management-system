<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuperAdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * Ensure only users with the 'superadmin' role can access
     * any route protected by this middleware.
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if user is logged in
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please log in first.');
        }

        // Check user role (adjust field if your column name is different)
        if (Auth::user()->role !== 'superadmin') {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}
