<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Jika user yang login punya role 'admin', silakan lanjut
        if (auth()->check() && auth()->user()->role == 'admin') {
            return $next($request);
        }

        // Jika bukan admin, balikkan ke dashboard dengan pesan error
        return redirect()->route('dashboard')->with('error', 'Maaf, halaman ini hanya untuk Admin!');
    }
}