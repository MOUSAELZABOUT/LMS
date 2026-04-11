<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class Admin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::id()) {
            if (Auth::user()->usertype == 'admin') {
                return $next($request);
            } else {
                return redirect('/')->with('error', 'Access Denied. Admins Only.');
            }
        }

        return redirect('/login');
    }
}
