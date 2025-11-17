<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();   // PAKAI Auth::user(), bukan auth()->user()

        if (!$user || $user->role !== 'admin') {
            return redirect('/403');
        }

        return $next($request);
    }
}
