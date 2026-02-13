<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // ពិនិត្យថា តើ User ជា Admin ឬអត់?
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request);
        }

        // បើមិនមែនទេ បញ្ជូនទៅទំព័រដើម
        return redirect('/')->with('error', 'You do not have admin access.');
    }
}