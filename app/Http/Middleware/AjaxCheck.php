<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AjaxCheck
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Agar request AJAX hai aur redirect ya successful response hai
        if ($request->ajax() || $request->wantsJson()) {
            // Aap yahan headers mein koi custom status ya message bhi bhej sakte hain
        }

        return $response;
    }
}
