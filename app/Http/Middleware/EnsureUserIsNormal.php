<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUserIsNormal
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && auth()->user()->isAdmin()) {
            return redirect()->route('admin.orders.index')->with('error', 'Admins cannot access this page.');
        }

        if (auth()->check() && auth()->user()->isVendor()) {
            return redirect()->route('vendor.products.index')->with('error', 'Vendors cannot access this page.');
        }

        return $next($request);
    }
}
