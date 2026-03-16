<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * Middleware ini memastikan hanya user dengan role tertentu yang boleh akses.
     * Contoh penggunaan di route:
     * Route::middleware('role:admin')->get('/admin', ...);
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Pastikan user sudah login
        if (! $request->user()) {
            abort(403, 'Akses ditolak: Anda belum login.');
        }

        // Jika role user tidak ada dalam daftar role yang diizinkan
        if (! in_array($request->user()->role, $roles)) {
            abort(403, 'Akses ditolak: Anda tidak memiliki izin untuk membuka halaman ini.');
        }

        return $next($request);
    }
}
