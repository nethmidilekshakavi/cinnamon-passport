<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasBrand
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->brand) {
            return redirect()->route('seller.create');
        }

        if ($request->user()->brand->status !== 'approved' && ! $request->routeIs('seller.brand.*')) {
            return redirect()->route('seller.dashboard');
        }

        return $next($request);
    }
}