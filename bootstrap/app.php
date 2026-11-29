<?php

use App\Http\Middleware\CekRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Auth;

// File konfigurasi utama aplikasi Laravel
// Di sini didaftarkan routing, middleware, dan penanganan exception

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',    // File route utama aplikasi
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Daftarkan middleware 'role' yang digunakan untuk membatasi akses berdasarkan role user
        $middleware->alias([
            'role' => CekRole::class,
        ]);

        // Jika user belum login dan mencoba akses halaman terproteksi, arahkan ke /login
        $middleware->redirectGuestsTo('/login');

        // Setelah login, arahkan user ke halaman yang sesuai berdasarkan rolenya
        $middleware->redirectUsersTo(function () {
            return Auth::user()->role === 'admin' ? '/admin' : '/kuesioner';
        });
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
