<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // ✅ Cek kolom `is_admin` (boolean)
        if (!$user || !$user->is_admin) {
            abort(403, 'Akses khusus admin.');
        }

        return $next($request);
    }
}