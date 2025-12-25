<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectByRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role)
    {
        // Jangan redirect jika sedang mencoba logout
        if ($request->is('admin/logout')) {
            return $next($request);
        }

        if (!auth()->check()) {
            return redirect('/admin/login');
        }

        if (auth()->user()->role !== $role) {
            // Jika bukan role yang diminta, arahkan ke dashboard masing-masing
            if (auth()->user()->role === 'guru') {
                return redirect('/admin');
            } elseif (auth()->user()->role === 'siswa') {
                return redirect('/siswa');
            }
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
