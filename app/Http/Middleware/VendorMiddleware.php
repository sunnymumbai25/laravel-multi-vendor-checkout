<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VendorMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && auth()->user()->is_vendor) {
            return $next($request);
        }

        return redirect('/')->withErrors(['error' => 'Unauthorized access.']);
    }
}
