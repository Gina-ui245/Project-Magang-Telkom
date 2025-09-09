<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CekLogin
{
    public function handle(Request $request, Closure $next)
    {
        // Logika cek login
        if (!$request->session()->has('id_login')) {
            return redirect('/login');
        }

        return $next($request);
    }
}
