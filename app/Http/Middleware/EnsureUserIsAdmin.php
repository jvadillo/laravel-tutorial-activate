<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Portero de la zona /admin: solo deja pasar a la administración.
 * Se registra con el alias "admin" en bootstrap/app.php.
 */
class EnsureUserIsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // ?->: si no hay sesión, user() es null y no da error
        if (! $request->user()?->is_admin) {
            abort(403, 'Acceso reservado a la administración.');
        }

        return $next($request);   // ✅ la deja pasar a la siguiente capa
    }
}
