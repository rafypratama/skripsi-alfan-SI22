<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    // Memeriksa apakah user sudah login dan memiliki role yang sesuai dengan halaman yang dibuka
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Jika belum login, arahkan ke halaman login
        if (!Auth::check()) {
            return redirect('/login');
        }

        // Jika role tidak sesuai (misal mahasiswa membuka halaman admin), tolak akses (403)
        if (Auth::user()->role !== $role) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        // Jika sesuai, lanjutkan ke proses berikutnya
        return $next($request);
    }
}
