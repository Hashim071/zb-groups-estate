<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Request  $request
     * @param  \Closure  $next
     * @param  string  $role  (Yeh 'landlord', 'tenant', ya 'provider' hai)
     * @return mixed
     */
    public function handle(Request $request, Closure $next, string $role)
    {

        if (!Auth::check() || strtolower(Auth::user()->role) !== $role) {

            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
}
