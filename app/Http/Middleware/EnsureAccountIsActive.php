<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountIsActive
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
// app/Http/Middleware/EnsureAccountIsActive.php
public function handle(Request $request, Closure $next)
{
    if (auth()->check() && auth()->user()->status !== 'active') {
        auth()->logout();
        return redirect('/login')->withErrors([
            'email' => 'Your account has been disabled by the administrator.'
        ]);
    }
    return $next($request);
}
}
