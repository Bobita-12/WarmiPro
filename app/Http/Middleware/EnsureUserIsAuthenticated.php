<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUserIsAuthenticated
{
    /**
     * Verificar si el usuario está autenticado
     */
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('usuario_id') || !session()->has('usuario')) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión primero.');
        }

        return $next($request);
    }
}
