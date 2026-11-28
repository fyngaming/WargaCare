<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPasswordChange
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Jika akun ditandai wajib ganti password awal dan belum berada di rute ganti password / logout
        if ($user && $user->must_change_password) {
            if (! $request->routeIs('password.change', 'password.update', 'logout')) {
                return redirect()->route('password.change')
                    ->with('warning', 'Demi keamanan akun Anda, silakan ubah password bawaan terlebih dahulu sebelum melanjutkan ke dashboard.');
            }
        }

        return $next($request);
    }
}
