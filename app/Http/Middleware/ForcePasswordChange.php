<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForcePasswordChange
{
    /**
     * Bloque l'accès à l'application tant que l'utilisateur
     * n'a pas personnalisé son mot de passe.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || !$user->mustCustomizePassword()) {
            return $next($request);
        }

        // Routes autorisées pendant le forçage
        if ($request->routeIs([
            'password.force.show',
            'password.force.update',
            'logout',
        ])) {
            return $next($request);
        }

        return redirect()
            ->route('password.force.show')
            ->with('warning', 'Vous devez définir un nouveau mot de passe avant de continuer.');
    }
}
