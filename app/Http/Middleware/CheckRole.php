<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // $request->user()->rol  <-- Busca en tu base de datos (SIN 'e')
        // $role                  <-- Lo que mandas desde web.php (CON 'e')
        
        if ($request->user() && $request->user()->rol !== $role) {
            return redirect('/dashboard')->with('error', 'No tienes permiso.');
        }

        return $next($request);
    }
}
