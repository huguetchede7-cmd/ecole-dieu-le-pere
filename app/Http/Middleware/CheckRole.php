<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    // Utilisation : auth.role:admin  ou  auth.role:admin,comptable,directeur
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        if (!session('utilisateur_id')) {
            return redirect('/login');
        }

                // Tant que les conditions d'utilisation ne sont pas acceptées, on renvoie vers la page des conditions
        if (!session('conditions_acceptees')) {
            return redirect('/conditions');
        }

        if (!in_array(session('utilisateur_role'), $roles, true)) {
            return abort(403, 'Accès non autorisé.');
        }

        // Le directeur est en lecture seule : il consulte, mais ne crée, ne modifie et ne supprime rien
        if (session('utilisateur_role') === 'directeur') {
            $nomRoute = (string) $request->route()?->getName();
            $ecriture = !in_array($request->method(), ['GET', 'HEAD'], true);
            $formulaire = str_ends_with($nomRoute, '.create') || str_ends_with($nomRoute, '.edit');
            $autorise = in_array($nomRoute, ['admin.notes.corrections.vu', 'admin.notes.corrections.vu-toutes', 'admin.mot-de-passe.modifier'], true);
            if (($ecriture || $formulaire) && !$autorise) {
                return abort(403, 'Le directeur est en lecture seule.');
            }
        }

        return $next($request);
    }
}