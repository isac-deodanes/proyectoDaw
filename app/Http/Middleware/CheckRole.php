<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <-- Importante: Añade esta línea
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string $role  // <-- Este parámetro recibirá 'docente' o 'alumno' desde la ruta
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
       
        if (!Auth::check() || Auth::user()->role !== $role) {
            // Si alguna de las dos condiciones es verdadera, se niega el acceso.
            abort(403, 'ACCESO NO AUTORIZADO.');
        }

        return $next($request);
    }
}
