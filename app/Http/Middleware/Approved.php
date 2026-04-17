<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Approved
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->status !== 'approved') {
            auth()->logout();

            return redirect()->route('login')
                ->withErrors(['email' => 'Your registration is not approved by the Admin yet.']);
        }

        return $next($request);
    }
}