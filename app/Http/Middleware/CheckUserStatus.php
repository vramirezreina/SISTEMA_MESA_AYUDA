<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUserStatus
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->estado === 'inactivo') {
            Auth::logout();
            return redirect()->route('login')->withErrors(['error' => 'Tu cuenta ha sido desactivada.']);
        }

        return $next($request);
    }
}
