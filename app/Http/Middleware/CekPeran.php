<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekPeran
{
    /**
     * Memeriksa apakah peran (role) pengguna yang sedang login
     * sesuai dengan peran yang diizinkan pada route.
     *
     * Contoh penggunaan: middleware(['auth', 'cek.peran:admin'])
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! $request->user()) {
            return redirect()->route('login');
        }

        if (! in_array($request->user()->role, $roles, true)) {
            abort(403, 'Akses ditolak. Halaman ini khusus untuk peran: ' . implode(', ', $roles) . '.');
        }

        return $next($request);
    }
}
