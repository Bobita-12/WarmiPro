<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    /**
     * Verificar si el usuario es administrador
     */
    public function handle(Request $request, Closure $next)
    {
        // Verificar si hay ID de usuario en sesión
        $usuarioId = session('usuario_id');
        $usuarioRol = session('usuario_rol');
        
        if (!$usuarioId) {
            return redirect('/login')->with('error', 'Debes iniciar sesión primero.');
        }

        // Verificar si el usuario es admin (id_role = 3)
        if ((int)$usuarioRol !== 3) {
            return redirect('/')->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        return $next($request);
    }
}
