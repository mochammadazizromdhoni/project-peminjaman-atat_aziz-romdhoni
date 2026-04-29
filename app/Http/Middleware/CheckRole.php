<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
public function handle(Request $request, Closure $next, ...$roles): Response
{
    // Mengecek apakah role user ada di dalam daftar role yang diperbolehkan
    if (in_array($request->user()->role, $roles)) {
        return $next($request);
    }

    // Jika tidak sesuai, kembalikan ke halaman utama
    return redirect('/');
}
}
