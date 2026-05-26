<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
if (auth()->check() && strtolower(trim(auth()->user()->role)) === 'admin') {
        return $next($request);
    }
    
    return redirect('/login')->with('error', 'Unauthorized.');
}
}