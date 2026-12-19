<?php

use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\EnsureUserIsActive;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => EnsureUserHasRole::class,
            'active' => EnsureUserIsActive::class,
        ]);

        // Di Vercel, HTTPS diakhiri di proxy; percayai header X-Forwarded-* agar URL
        // dan cookie aman dibuat dengan skema https. Hanya di Vercel (variabel VERCEL
        // diisi otomatis oleh platform), supaya di tempat lain IP klien tidak bisa
        // dipalsukan lewat header untuk mengakali pembatasan percobaan login.
        if (getenv('VERCEL') || isset($_SERVER['VERCEL'])) {
            $middleware->trustProxies(at: '*');
        }

        // Tamu yang membuka halaman terproteksi diarahkan ke login (FR-AUTH-006).
        $middleware->redirectGuestsTo(fn () => route('login'));

        // Pengguna yang sudah login dan membuka /login diarahkan ke dashboard perannya.
        $middleware->redirectUsersTo(function (Request $request) {
            $user = $request->user();

            return $user?->isAdmin() ? route('admin.dashboard') : route('kader.dashboard');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
