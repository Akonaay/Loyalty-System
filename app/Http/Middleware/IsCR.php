<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsCR
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // if (Auth::check() && Auth::user()->role === 'cr') {
        //     return $next($request);
        // }

        // return redirect()->route('dashboard')->with('error', 'Access Denied: CRs only.');

        if (Auth::check() && Auth::user()->role === 'cr') {
            return redirect()->route('dashboard')->with('error', 'Access Denied: CRs only.');
        }

        return $next($request);
    }
}
