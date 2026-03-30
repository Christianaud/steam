<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if ($request->is('login') || $request->is('jeux') || $request->is('jeux/*')) {
            return $next($request);
        }
        
        // Vérifier si l'utilisateur est authentifié
        if (!Auth::check()) {
            return redirect()->route('usagers.showLoginForm'); // Rediriger vers la page de connexion
        }

	// Vérifier si l'utilisateur a le rôle spécifié
        $usager = Auth::user();
        if (!in_array($usager->role, $roles)) {
            abort(403, 'Accès interdit.'); 
        }
        return $next($request);
    }
}
