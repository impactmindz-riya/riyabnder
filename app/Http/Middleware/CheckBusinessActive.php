<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckBusinessActive
{
   // app/Http/Middleware/CheckBusinessActive.php

public function handle(Request $request, Closure $next)
{
    // if not a logged-in business, skip
    if (! auth()->check() || auth()->user()->user_role !== '1') {
        return $next($request);
    }

    // loose compare will cast "0" == 0 as true
    if (auth()->user()->user_status == 0) {
        if ($request->routeIs('business.billing')) {
            return $next($request);
        }
        return redirect()->route('business.billing')->with('expired', true);
    }

    return $next($request);
}

}
