<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Pastikan Auth di-import
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles  // Kita akan terima parameter role di sini
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect('login');
        }

        // Loop semua role yang diizinkan untuk rute ini
        foreach ($roles as $role) {
            // Jika user memiliki role yang diizinkan, lanjutkan
            if ($request->user()->role == $role) {
                return $next($request);
            }
        }

        // Jika user tidak punya role yang diizinkan,
        // lempar mereka ke halaman yang tidak diizinkan (Error 403 Forbidden)
        abort(403, 'Akses Ditolak. Anda tidak punya hak akses.');
    }
}