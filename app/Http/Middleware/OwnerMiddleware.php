<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class OwnerMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check()) {
            return redirect('login');
        }

        if (auth()->user()->role !== 'owner') {
            return abort(403, 'Unauthorized access');
        }

        return $next($request);
    }
}
