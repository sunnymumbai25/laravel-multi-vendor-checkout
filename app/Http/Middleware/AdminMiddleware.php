<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        \Log::info('AdminMiddleware executed.', ['user_id' => auth()->id()]);

        if (auth()->check() && auth()->user()->is_admin) {
            \Log::info('User is admin.', ['user_id' => auth()->id()]);
            return $next($request);
        }

        \Log::warning('Unauthorized access attempt.', ['user_id' => auth()->id()]);
        return redirect('/')->withErrors(['error' => 'Unauthorized access.']);
    }
}
