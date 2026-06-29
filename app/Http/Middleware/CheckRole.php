<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    /**
     * Vérifier que l'utilisateur a le rôle requis.
     * Usage dans routes : middleware('role:Admin') ou middleware('role:Admin,Modification')
     */
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $userRole = auth()->user()->role;

        if (!in_array($userRole, $roles)) {
            abort(403, 'Accès refusé : habilitation insuffisante.');
        }

        return $next($request);
    }
}
