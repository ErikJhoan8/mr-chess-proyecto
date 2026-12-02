<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $route = $request->route();
        $action = $route ? $route->getActionMethod() : null;
        $writeActions = ['create', 'store', 'edit', 'update', 'destroy'];

        if (in_array($action, $writeActions)) {
            if (! $request->user() || ! $request->user()->isAdmin()) {
                return redirect()->route('dashboard')->with('error', 'Acceso denegado: Tu cuenta de estudiante solo tiene permisos de lectura. Solo el Docente/Administrador puede registrar, modificar o eliminar datos.');
            }
        }

        return $next($request);
    }
}
