<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsloggedIn
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // menentukan halaman yg hanya boleh di akses setelah login
        if (Auth::check()) {
            return $next($request);
        } else {
            return redirect()->route('login')->with('error', 'Silahkan login terlebih dahulu');
        }
    }
}
