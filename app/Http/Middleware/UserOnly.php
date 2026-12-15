<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UserOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check() || strtolower(Auth::user()->ROLE) !== 'user') {
            abort(403, 'Halaman ini hanya dapat diakses oleh User.');
        }

        return $next($request);
    }
}
